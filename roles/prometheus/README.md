# prometheus

Runs Prometheus in Docker on the hosts in the `prometheus` group. It scrapes the exporters of every VM and saves the data. There are no alerts and no dashboards yet.

## What it does

- Writes `/var/opt/prometheus/prometheus.yml` and `docker-compose.yml`.
- Starts the container with `docker compose up -d --wait` and waits until it is healthy. It starts again at boot.
- Restarts Prometheus when the config changes.

The targets come from `inventory/surf.yml`, so a new VM is scraped after the next run of the playbook:

| Job | Hosts | Target |
|---|---|---|
| `node_exporter` | every host in `surf` | `http://<ansible_host>:9100/metrics` |
| `cadvisor` | every host in `docker` | `http://<ansible_host>:<cadvisor_port>/metrics` |

The label `instance` is the name of the VM in the inventory. The cAdvisor port comes from `roles/cadvisor/defaults/main.yml`. After a change there, run `site.yml` for the Prometheus VM too.

The data is in the Docker volume `prometheus_data`. It stays when the container is recreated.

## Adding the VM

The `prometheus` group is empty until the VM exists. Then:

1. In `inventory/surf.yml`, add the VM to `surf` with `ansible_host` and `surf_ipv6`, and to the groups `docker` and `prometheus`. The steps below use the name `prometheus` for it.
2. In `firewall/ports.yml`, add an entry for the VM with the node exporter and cAdvisor ports, like the other VMs.
3. The exporter ports are open to `trusted-subnets` only. If that does not cover the new VM, add it as a source of both ports on every VM: `sources: [trusted-subnets, prometheus]`.
4. Set `prometheus_retention_size` well below the free disk space of the VM.
5. Run `site.yml` for all hosts, because the firewall of every VM changes.

## Web UI

The UI has no login, so port 9090 is only on the VM itself. Use an SSH tunnel:

```bash
ssh -L 9090:127.0.0.1:9090 geant@<VM address>
```

Then open `http://localhost:9090/targets`. Every target must be `UP`.

## Logs

```bash
sudo journalctl CONTAINER_NAME=prometheus
```

## Variables

| Variable | Default | What it is |
|---|---|---|
| `prometheus_image` | `prom/prometheus:v3.17.0` | The Docker image |
| `prometheus_dir` | `/var/opt/prometheus` | Folder for the compose file and the config |
| `prometheus_scrape_interval` | `30s` | How often each target is read |
| `prometheus_retention_time` | `90d` | Data older than this is deleted |
| `prometheus_retention_size` | `20GB` | The oldest data is deleted when the total is larger |
| `prometheus_bind_address` | `127.0.0.1` | Address the UI is published on |
| `prometheus_port` | `9090` | Port of the UI on the VM |
