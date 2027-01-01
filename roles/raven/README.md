# raven

Runs the raven metric providers in Docker on the monitoring host, one
container per metric family (`brian`, `eurohpc`, `availability`,
`availability_counts`, `utilization`, `monitoring`, `ip_filters`). Each
container serves its family's metrics on `/metrics/` for Prometheus to
scrape. This reproduces what the old Puppet `raven` module deployed, pointed
at the new infrastructure: InfluxDB on brian-influx, ClickHouse on
brian-clickhouse, the RabbitMQ feeds on churn-rmq, the inventory provider on
inprov and the site API on hpc-dashboard.

The fireflies family is not deployed: it polls a logstash collector that is
not part of this infrastructure. (The raven app still requires a firefly URL
in its config, so an unused one is set in `defaults/main.yml`.)

`site.yml` applies this role to the monitoring host, before the monitoring
play: this role also downloads the Prometheus rule files and creates the
docker network that Prometheus joins.

There is no systemd unit for the containers. The compose file says
`restart: unless-stopped`, and the Docker daemon starts them again at boot.

## What it does

- Downloads the rule files from the raven repository (develop branch) into
  `/var/opt/raven/prometheus-rules`, then drops the alerts listed in
  `raven_removed_alerts` with `files/filter_rules.py`.
- Writes one config JSON per family and one `docker-compose.yml` into
  `/var/opt/raven`, from `vars/main.yml` and `templates/`. The configs hold
  passwords, so only root can read them. Ansible writes them out, so a typo
  cannot leave a broken file behind.
- Creates the shared docker network `raven-network` and puts every container
  on it. Prometheus (roles/monitoring) joins the same network and scrapes
  the containers by name (`raven-brian:80` and so on), not through the
  published ports.
- Publishes `127.0.0.1:10001`-`10007` into the containers. **These ports are
  temporary**, for debugging from the monitoring host only:
  `curl localhost:10001/metrics/`. They are on the loopback address, so
  nothing outside the VM can reach them and `firewall/ports.yml` needs no
  entry. To remove them, set `debug_port: null` for the family (or delete
  the whole map) and run the playbook again: only the raven containers are
  recreated, and nothing else uses the ports.
- Polls at the intervals of the old deployment: the BRIAN rates every 10s
  and the counts every 60s inside the app; Prometheus scrapes the families
  every 15s, except availability (30s) and ip_filters (300s). These settings
  are deliberately not configurable here; they are what keeps scraping
  latency manageable.

## Notes for later

- `ChurnRmqClusterDegraded` is removed from the downloaded rules
  (`raven_removed_alerts`) because it expects a three-node RabbitMQ cluster,
  and this deployment has a single churn-rmq node, so the alert would fire
  all the time. **When the RabbitMQ deployment moves back to a cluster,
  remove the alert from `raven_removed_alerts` in
  `roles/raven/defaults/main.yml`** so the rule comes back.
- There is no Alertmanager yet. The rules are evaluated and the alerts show
  in the Prometheus UI, but nothing sends them anywhere.
  **Implementing Alertmanager delivery is still to do.**
- With the psMA servers down, the `EurohpcPsmaLatencyStaleClickHouse`
  warning fires; it goes away when the psMA measurements flow again. It is
  left in place on purpose.

## The users it needs

The role expects a read-only user on each system it polls. The users are
declared in the repo; the passwords must be set before the first run:

- brian-influx: user `raven`, READ on `brian`, `brian_counters` and
  `net_availability` (`inventory/group_vars/influxdb.yml`). Password:
  `influxdb_user_passwords.raven` in `inventory/host_vars/brian-influx/vault.yml`.
- brian-clickhouse: user `raven` with the `brian_reader` role
  (`inventory/group_vars/clickhouse.yml`). Password:
  `clickhouse_user_passwords.raven` in
  `inventory/host_vars/brian-clickhouse/vault.yml`.
- churn-rmq: user `raven`, read-only on `/churn/prod`
  (`inventory/group_vars/churn_rabbitmq.yml`). Password:
  `churn_rabbitmq_raven_password` in `inventory/host_vars/churn-rmq/vault.yml`.
- hpc-dashboard: an API token made in the dashboard under `/admin/users`.

The three passwords must match the raven secrets below; each vault has a
comment naming the other side.

## The secrets

These variables are secrets. Put the real values into
`inventory/host_vars/monitoring/vault.yml` and encrypt it. The top-level
README has the steps.

- `raven_influx_password`, must match `influxdb_user_passwords.raven` on
  brian-influx
- `raven_clickhouse_password`, must match `clickhouse_user_passwords.raven`
  on brian-clickhouse
- `raven_rmq_password`, must match `churn_rabbitmq_raven_password` on
  churn-rmq
- `raven_hpc_site_apikey`, the HPC dashboard API token

`raven_firefly_base_url` is not a secret: it holds the URL of the old
firefly collector, which is publicly known. It sits in `defaults/main.yml`
with the developer approval noted next to it (AGENTS.md, "The repo is
public").

## Logs

```bash
sudo docker logs raven-brian
```

## Variables

| Variable | Default | What it is |
|---|---|---|
| `raven_image` | `artifactory...geant-raven:0.11` | The image to run |
| `raven_dir` | `/var/opt/raven` | The folder that holds the configs and the compose file |
| `raven_rules_dir` | `/var/opt/raven/prometheus-rules` | The folder the monitoring role mounts into Prometheus. Keep it the same on both sides. |
| `raven_rules_base_url` | (GitLab raw URL) | Where the rule files are downloaded from |
| `raven_rule_files` | the four files | Which rule files to download |
| `raven_removed_alerts` | `[ChurnRmqClusterDegraded]` | Alerts to drop from the downloaded rules. See "Notes for later". |
| `raven_network` | `raven-network` | The docker network shared with Prometheus |
| `raven_families` | the seven families | Which containers to run, with debug port and scrape interval |
| `raven_debug_bind_address` | `127.0.0.1` | The address the debug ports are published on |
| `raven_db_user` | `raven` | The user name on InfluxDB, ClickHouse and RabbitMQ |
| `raven_firefly_base_url` | old collector URL | Firefly collector URL; required by the app, unused here |

## Secrets (set in the vault, never here)

| Variable | What it is |
|---|---|
| `raven_influx_password` | Password of the `raven` user on brian-influx |
| `raven_clickhouse_password` | Password of the `raven` user on brian-clickhouse |
| `raven_rmq_password` | Password of the `raven` user on churn-rmq |
| `raven_hpc_site_apikey` | HPC dashboard API token |
