# monitoring

Runs Prometheus in Docker on the monitoring host. It scrapes the node exporter (port 9100) of every VM in the `surf` group and cAdvisor (port 18080) of every VM in the `docker` group, including its own host.

`site.yml` applies this role to the `monitoring` group of `inventory/surf.yml`. To run it on a host, add the host to that group.

There is no systemd unit for it. The compose file says `restart: unless-stopped`, and the Docker daemon starts the container again at boot.

Port 9090 is open to the sources in `firewall/ports.yml` and protected by HTTP basic auth. The web UI is meant to be used from the trusted networks.

## What it does

- Writes `/var/opt/monitoring/prometheus.yml`, `web.yml` and `docker-compose.yml` from `vars/main.yml`.
- Scrapes every 30 seconds and keeps 30 days of data, or at most 80GB of samples: whichever limit is hit first.
- Publishes `9090` on all addresses, because the web UI is used from another network. `firewall/ports.yml` limits who may connect. `roles/docker/README.md` explains why the `0.0.0.0` is needed.
- Stores the samples in the named volume `prometheus-data`, so a container recreation keeps the history.
- Scrape targets come straight from the inventory: `ansible_host` of every `surf` host for the node exporter, of every `docker` host for cAdvisor. A host added to the inventory gets scraped at the next run, with no change to this role.
- Loads the alert rules from `/var/opt/raven/prometheus-rules`, which the raven role (same host) downloads the rule files into; the folder is mounted into the container read-only. Prometheus re-reads the rules when the raven role sends it a reload signal.
- Scrapes the raven metric provider containers (roles/raven) over the shared `raven-network` docker network, by container name. It also scrapes the RabbitMQ metrics endpoint of churn-rmq, which the `ChurnRmq*` alert rules need.

The basic auth password is bcrypt-hashed on the control machine (the `password_hash('bcrypt')` filter, which needs `passlib` and `bcrypt` there - see `requirements.txt`). The hash is derived deterministically from the password, so a second run writes the same `web.yml` and reports `changed=0`.

## The secret

`monitoring_basic_auth_password` is empty in `defaults/main.yml`. The real value goes into `inventory/host_vars/monitoring/vault.yml`, encrypted:

```bash
printf 'monitoring_basic_auth_password: CHANGE_ME\n' > inventory/host_vars/monitoring/vault.yml
ansible-vault encrypt --vault-password-file vault-password-ignored.txt inventory/host_vars/monitoring/vault.yml
```

## Logs

```bash
sudo docker logs prometheus
```

## Variables

| Variable | Default | What it is |
|---|---|---|
| `monitoring_image` | `prom/prometheus:v3.17.0` | The image to run |
| `monitoring_dir` | `/var/opt/monitoring` | The folder that holds the config and the compose file |
| `monitoring_bind_address` | `0.0.0.0` | The address the port is published on |
| `monitoring_port` | `9090` | The port on the VM. Keep it the same as the Prometheus entry in `firewall/ports.yml`. |
| `monitoring_retention_time` | `30d` | How long samples are kept |
| `monitoring_retention_size` | `80GB` | How much disk the samples may use |
| `monitoring_scrape_interval` | `30s` | How often the targets are scraped |
| `monitoring_rules_dir` | `/var/opt/raven/prometheus-rules` | The rule folder mounted into the container. Keep it the same as `raven_rules_dir` in roles/raven. |
| `monitoring_basic_auth_user` | `swd` | The user for the web UI |
| `monitoring_basic_auth_password` | (empty) | The password for the web UI. Set it in the vault, never here. |
