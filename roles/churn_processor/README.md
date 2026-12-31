# churn_processor

Runs the churn processors on the hosts in the `churn_processor` group. Each processor reads from the churn RabbitMQ and writes to InfluxDB, ClickHouse or another service. These hosts do not get Docker.

## What it does

- Checks the settings first. It stops before it changes the VM when a setting is missing. A processor that is turned off needs none of its own settings.
- Installs Python 3.12 and the build packages that `geant-churn` needs.
- Creates the `churn` user and installs `geant-churn` at `churn_processor_version` into `/home/churn/venv`.
- Writes one JSON config file per kind of processor into `/home/churn/config/`. It removes files in that folder that it did not write.
- Writes one systemd unit per processor, then enables and starts it. A processor restarts when its unit, its config file or the `geant-churn` install changed.
- Stops processors that are turned off and removes their units.
- Adds a cron job that restarts `churn-cpm-stats-to-influx` every 15 minutes, when that processor is on. This works around a known upstream issue.

The node exporter comes from the `node_exporter` role, which runs on every host. `inventory/group_vars/churn_processor/main.yml` narrows it to the systemd collector, so raven's Prometheus sees the processor units (port 9100).

`vars/main.yml` lists the processors. `vars/configs.yml` builds their config files.

## What it does not do

- It does not create the RabbitMQ queues, the InfluxDB databases or the ClickHouse tables. The `influxdb` and `clickhouse` roles create the databases and users.
- It sets up no firewall. The `firewall` role does that. The port of the node exporter is open to the sources in `firewall/ports.yml` when the VM has the firewall. A VM that never had the firewall lets anyone who can reach it reach the port.

## Turning processors off

Some upstreams have no SURF VM yet. Their processors are listed in `churn_processor_disabled_services` in `inventory/group_vars/churn_processor/main.yml`. To turn one on, fill in its settings and remove its name from that list. The check at the start says which settings it needs.

`churn-zrplus-metrics-to-clickhouse` and `churn-brian-clickhouse-counters-consumer` are off in the role defaults. `inventory/group_vars/churn_processor/main.yml` turns them on with `churn_processor_zrplus_metrics_to_clickhouse_enabled` and `churn_processor_brian_clickhouse_counters_enabled`. They write to `brian-clickhouse` as the `churn_brian` user, which the `clickhouse` role creates.

## Variables

`defaults/main.yml` has every variable with a comment. These are the ones you change most:

| Variable | Default | What it is |
|---|---|---|
| `churn_processor_version` | `0.40` | The `geant-churn` version to install |
| `churn_processor_package` | `geant-churn` | The package to install. Set it to a wheel path or URL to install from a file. The version is then ignored. |
| `churn_processor_disabled_services` | `[]` | Processors to turn off |
| `churn_processor_environment` | `production` | The Sentry environment tag |

`inventory/group_vars/churn_processor/main.yml` points the processors at the SURF VMs.

## Secrets

These variables are secrets. They are empty in `defaults/main.yml`. Put the real values into `inventory/group_vars/churn_processor/vault.yml`, and encrypt that one file. It holds the secrets for both hosts. The top-level `README.md` has the steps.

Always needed:

- `churn_processor_pypi_index`: the package index that serves `geant-churn`. Not needed when `churn_processor_package` is a wheel.
- `churn_processor_rabbitmq_password`
- `churn_processor_hpc_site_service_apikey`
- `churn_processor_brian_influx_password`: must match the `churn_brian` password of the `influxdb` role
- `churn_processor_influx_cluster_password`: must match the `churn` password of the `influxdb` role
- `churn_processor_brian_clickhouse_password`: must match the `churn_brian` password of the `clickhouse` role, while the ClickHouse processors are on

Optional:

- `churn_processor_sentry_dsn`: leave it empty to run without Sentry

Needed only when the processor that uses it is on:

- `churn_processor_redis_password`
- `churn_processor_monitoring_influxdb1_password`
- `churn_processor_swd_monitoring_clickhouse_password`
- `churn_processor_dashboard_rabbitmq_password`
- `churn_processor_reporting_provider_api_key`
- `churn_processor_brian_influx_copy_source_password`
- `churn_processor_swd_monitoring_influxdb3_token`

### Recovering settings from Hiera

The old production processor settings are in
`hieradata/hostgroups/churn-processor_production.yaml`. The corresponding keys
include `rabbitmq_password`, `brian_influx_password`,
`influx_v1_enterprise_cluster_password` and `churn_sentry_dsn`. The
`hpc_site_service_apikey` key is in `hostgroups/churn-processor.yaml`, and
`geant_pypi_repo` is in `common.yaml`.

Some Hiera values use EYAML, not Ansible Vault. Recover them privately using
the team's authorised procedure and the matching private key. The new
RabbitMQ and InfluxDB passwords must match the accounts actually created on
the new nodes; old values are not automatically valid. Edit the existing
encrypted file with:

```bash
ansible-vault edit inventory/group_vars/churn_processor/vault.yml
```
