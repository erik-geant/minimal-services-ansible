# brian_processor

Runs Kapacitor with the BRIAN poller UDFs in Docker on the hosts in the `brian_processor` group of `inventory/surf.yml`. It turns the counters in InfluxDB into rates. The host must be in the `docker` group, so that it gets Docker first.

A UDF is a user-defined function: a small Python program that Kapacitor starts and sends points to. The image `poller-udf` holds Kapacitor and the two UDFs.

## How the data flows

1. Churn writes counters to InfluxDB.
2. InfluxDB pushes them to Kapacitor on port 9092.
3. Kapacitor makes the rates and writes them back to InfluxDB.

| Task | Reads | Writes |
|---|---|---|
| `interface_rates`, `gwsd_rates`, `dscp32_rates` | `counters`, `gwsd_counters`, `dscp32_counters` in `brian_counters` | `<task>_raw` in `brian_counters` |
| `remove_spikes_<name>` | `<name>_raw` in `brian_counters` | `<name>` in `brian`, without rates above the interface speed |
| `service_enrichment` | `interface_rates` in `brian` | `scid_rates` in `brian` |
| `service_enrichment_lambda` | `lambda_rates` in `brian` | `scid_rates` in `brian` |
| `copy_packet_counters` | `counters` in `brian_counters` | `packet_counters` in `brian` |

`vars/main.yml` lists the fields. The database names are in the TICK scripts and in `files/kapacitor.conf`. There is no task for multicast rates, because churn does not write those counters.

## What it does

- Checks the settings, and checks that the inventory provider and the reporting provider answer. It stops before it changes the VM when something is wrong.
- Writes `/var/opt/kapacitor`: the compose file, `config/kapacitor.conf`, the logging config of the UDFs and one TICK script per task. Only root can read the compose file, because it holds the InfluxDB password.
- Starts the container and waits until it is healthy. Kapacitor restarts when a config file or TICK script changes.
- Checks that every task runs.

## What it does not do

- It does not make rates for the time that Kapacitor was down. InfluxDB does not send old points again.
- It does not remove a TICK script that is no longer listed. Delete the file on the VM and restart Kapacitor.

## The Kapacitor ID

The Docker volume `kapacitor_kapacitor-data` holds the ID of this Kapacitor. InfluxDB has one subscription per retention policy with that ID in its name. If you delete the volume, Kapacitor gets a new ID and the old subscriptions stay, so every point arrives twice. Then remove the old ones in InfluxDB with `DROP SUBSCRIPTION`.

## When rates are missing

A task that fails stays stopped until Kapacitor restarts. On the VM, this shows each task, whether it runs, and its error:

```bash
curl -s 'http://localhost:9092/kapacitor/v1/tasks?fields=executing&fields=error'
```

- `404` for `/poller/speeds`: the inventory provider has no data. Fix that first.
- The container log says `Waiting for the inventory provider and the reporting provider`: one of them does not answer. Kapacitor starts by itself when both do.

After the fix, restart Kapacitor:

```bash
cd /var/opt/kapacitor && sudo docker compose restart
```

## Port 9092

InfluxDB on another VM pushes to this port, so it is published on all addresses. The Kapacitor API has no login: anyone who reaches the port can change the tasks. `firewall/ports.yml` lets only `brian-influx` in. Keep `enforce: true` for this host.

## Secret

`brian_processor_influx_password` is the password of the InfluxDB user `kapacitor`. Put it into `inventory/host_vars/brian-processor/vault.yml` and encrypt it. The same password goes into `influxdb_user_passwords.kapacitor` in `inventory/host_vars/brian-influx/vault.yml`. The top-level `README.md` has the steps.

The `influxdb` role creates the user. It is an admin user, because only an admin may create subscriptions.

## Variables

`inventory/group_vars/brian_processor.yml` sets the addresses.

| Variable | Default | What it is |
|---|---|---|
| `brian_processor_image` | `poller-udf:0.47` in the GÉANT Artifactory | The Docker image, `amd64` only |
| `brian_processor_dir` | `/var/opt/kapacitor` | Folder for the compose file and the config |
| `brian_processor_bind_address` | `0.0.0.0` | Address the port is published on |
| `brian_processor_advertise_address` | `""` | Address of this VM that InfluxDB sends to |
| `brian_processor_influx_url` | `""` | InfluxDB, such as `http://192.0.2.10:8086` |
| `brian_processor_inventory_url` | `""` | Inventory provider, for `/poller/speeds` |
| `brian_processor_reporting_url` | `""` | Reporting provider, for `/scid/current` |
| `brian_processor_influx_username` | `kapacitor` | InfluxDB admin user |
| `brian_processor_influx_password` | `""` | Secret |
