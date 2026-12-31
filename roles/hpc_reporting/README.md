# hpc_reporting

Runs the EuroHPC reporting job (`eurohpc-reporting-provider`) and its database in Docker, on the hosts in the `hpc_reporting` group. For now that is `hpc-dashboard`, next to the dashboard but as a separate compose project. The host must be in the `docker` group of `inventory/surf.yml`, so that it gets Docker first.

## How it works

There are two containers:

- `hpc-reporting-db`: MariaDB with the reporting database. It publishes no port.
- `hpc-reporting-job`: runs `files/run.sh`, a loop. There is no cron job or timer.

Each run of the loop does this:

1. `psma_sync` copies the pSMA latency measurements of the last 48 hours into ClickHouse (`eurohpc.psma_latency`).
2. `update` creates or migrates the tables, reads all sources and fills the reporting database.
3. `report` writes `/var/opt/hpc-reporting/reports/eurohpc_compliance_report_<date>.xlsx` for the latest complete month. A second run on the same day overwrites the file.

Then it waits 24 hours. If step 2 fails, it skips the report and tries again after 10 minutes. The first run starts when the container starts, so also after a deploy or a reboot.

`update` does not stop when one source fails. It logs `Failed to fetch data for <table>`, keeps the old rows of that table and goes on with the next source. Only the HPC dashboard and the reporting database must work.

## Start time

Set `hpc_reporting_monitoring_start_time` in `inventory/group_vars/hpc_reporting.yml`. The job calculates availability from that time until now, from the alarms in the alarms DB. **Time without an alarm counts as 100% available.** If the alarms DB lost its old alarms and the start time is before that, the report shows a wrong 100%. The role stops while the start time is empty.

## Where the data comes from

| Source | What for | Must allow this VM |
|---|---|---|
| HPC dashboard | Topology | Port 80 is open to everyone |
| Inventory provider (`inprov`) | IXPs, ports and backbone services | Yes, in `firewall/ports.yml` |
| `gn-reporting-provider` | SCIDs | Port 80 is open to everyone |
| InfluxDB (`brian-influx`) | Round-trip times and backbone traffic | Yes, in `firewall/ports.yml` |
| ClickHouse (`brian-clickhouse`) | pSMA latency | Yes, in `firewall/ports.yml` |
| Alarms DB, 3306/tcp | Availability, outages and repair times | Outside this repo |
| pSMA OpenSearch, HTTPS | Copied into ClickHouse | Outside this repo |

When the role moves to another VM, change the group in `inventory/surf.yml`, the sources in `firewall/ports.yml` and the place of the secrets.

## What it does not do

- It does not copy data from the old reporting database. The tables fill from the sources, so they go back only as far as the sources do.
- It does not change the database password after the first start. MariaDB reads it only when the data volume `hpc-reporting_db-data` is empty.
- It does not delete old reports.
- It does not warn anyone when a run fails. Look in the logs.

## Checks

```bash
# What the job did
sudo journalctl CONTAINER_NAME=hpc-reporting-job --since -1d | grep -E 'hpc-reporting:|Failed to fetch'
# Start a run now
sudo docker restart hpc-reporting-job
# Can this VM reach pSMA? 200 and a count means yes.
curl -sS -m 10 -w '\n%{http_code}\n' '<hpc_reporting_psma_url>/pscheduler_latencybg/_count'
```

If pSMA was not copied for more than 48 hours, copy the missing time once. ClickHouse drops the duplicates.

```bash
sudo docker exec hpc-reporting-job python -m eurohpc_reporting_provider.psma_sync --config /config.json --window 5000h
```

## Secrets

These go into `inventory/host_vars/hpc-dashboard/vault.yml`, encrypted. The top-level `README.md` has the steps.

| Variable | What it is |
|---|---|
| `hpc_reporting_pypi_index` | Package index with `eurohpc-reporting-provider`, the same as `geant_argus_pypi_index` |
| `hpc_reporting_db_password` | New password for the reporting database. Only letters, digits, `_` and `-`. |
| `hpc_reporting_dashboard_token` | Read-only API token, made in the HPC dashboard under `/admin/users` |
| `hpc_reporting_alarms_db_dsn` | `mysql+pymysql://<user>:<password>@<host>/<database>`, a read-only user. Write special characters in the password URL-encoded. |
| `hpc_reporting_influx_password` | Must match `hpc_reporting` in `influxdb_user_passwords` (`inventory/host_vars/brian-influx/vault.yml`) |
| `hpc_reporting_clickhouse_password` | Must match `eurohpc_svc` in `clickhouse_user_passwords` (`inventory/host_vars/brian-clickhouse/vault.yml`) |
| `hpc_reporting_psma_url` | Base URL of the pSMA OpenSearch, without a `/` at the end |
| `hpc_reporting_psma_username`, `hpc_reporting_psma_password` | Optional. Set both or none. |

## Variables

| Variable | Default | What it is |
|---|---|---|
| `hpc_reporting_version` | `0.9` | Version of the package. A new version builds a new image. |
| `hpc_reporting_dir` | `/var/opt/hpc-reporting` | Folder for the compose file, the config and the reports |
| `hpc_reporting_interval` | `24h` | Wait after a run |
| `hpc_reporting_retry_interval` | `10m` | Wait after a run that could not update the database |
| `hpc_reporting_psma_window` | `48h` | How far back each run copies pSMA measurements |

The URLs and host names of the sources are in `inventory/group_vars/hpc_reporting.yml`. `defaults/main.yml` has the rest.
