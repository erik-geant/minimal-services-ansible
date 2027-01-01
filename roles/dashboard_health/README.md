# dashboard_health

Runs the dashboard health service in Docker on the monitoring host. It is the same service that the old Puppet setup ran on the noc-alarms-monitoring host: it watches the heartbeats of the noc-alarms pipeline in RabbitMQ and serves `GET /api/health` with the state of the correlator, the forwarder (collector), the classifier and the Inventory Provider.

The status widget of Argus (roles/geant_argus) on the dashboard host reads that URL.

The service shares the monitoring host with Prometheus (roles/monitoring), but each has its own compose config in its own folder, so they cannot interfere. Prometheus runs in `/var/opt/monitoring` on port 9090, this service in `/var/opt/dashboard-health` on port 8000.

`site.yml` applies this role to the `monitoring` group of `inventory/surf.yml`.

There is no systemd unit for it. The compose file says `restart: unless-stopped`, and the Docker daemon starts the containers again at boot.

Port 8000 is open to the dashboard host and to the trusted networks (`firewall/ports.yml`). The API serves no login, so nobody else may connect.

## What it does

- Writes `/var/opt/dashboard-health/health.json`, `gunicorn.conf` and `docker-compose.yml` from `vars/main.yml`.
- Runs two containers: `redis` (state cache, internal network only) and `dashboard-health` (gunicorn, publishes port 8000).
- The frontend network has a route out; the service reads the noc-alarms RabbitMQ and asks the Inventory Provider on the SURF VM `inprov` for its version. firewall/ports.yml opens inprov port 80 for the monitoring host.
- `docker compose up -d --wait` waits until both containers report healthy.

## The image

`dashboard_health_image` is the image from the old Puppet production setup, pulled from artifactory. The old hosts pulled it without a registry login. If the VM cannot pull it, a `docker login` is needed; keep the credentials in the vault, never in this repo.

## The secrets

`dashboard_health_rmq` is empty in `defaults/main.yml`. The real value goes into `inventory/host_vars/monitoring/vault.yml`, encrypted:

```bash
printf 'dashboard_health_rmq:\n  hostnames:\n    - HOSTNAME\n  username: dashboard\n  password: CHANGE_ME\n  vhost: /dashboard\n' \
  > inventory/host_vars/monitoring/vault.yml
ansible-vault encrypt --vault-password-file vault-password-ignored.txt inventory/host_vars/monitoring/vault.yml
```

The keys, and the old Hiera key each came from:

| Key | Old Hiera key |
|---|---|
| `hostnames` | `rmq_broker_hostnames` |
| `username` | `rmq_username` |
| `password` | `rmq_password` |
| `vhost` | `rmq_vhost` |

The monitoring host uses the same RabbitMQ user as the argus notifier on the dashboard host, so `geant_argus_rmq` in `inventory/host_vars/dashboard/vault.yml` holds the same values.

## Logs

```bash
sudo docker logs dashboard-health
```

## Variables

| Variable | Default | What it is |
|---|---|---|
| `dashboard_health_image` | artifactory `dashboard-v3-python:0.242.dev5117` | The image to run |
| `dashboard_health_redis_image` | `redis:8.2.3-bookworm` | The redis image to run |
| `dashboard_health_dir` | `/var/opt/dashboard-health` | The folder that holds the config and the compose file |
| `dashboard_health_bind_address` | `0.0.0.0` | The address the port is published on |
| `dashboard_health_port` | `8000` | The port on the VM. Keep it the same as the dashboard health entry in `firewall/ports.yml`. |
| `dashboard_health_redis_database` | `4` | The redis database index, as in the old setup |
| `dashboard_health_trap_warning_threshold_s` | `60` | Heartbeat older than this is a warning |
| `dashboard_health_trap_error_threshold_s` | `120` | Heartbeat older than this is an error |
| `dashboard_health_expected_classifier_nodes` | `3` | How many classifier nodes the pipeline has |
| `dashboard_health_inventory_pending_error_threshold_s` | `300` | Inventory update pending longer than this is an error |
| `dashboard_health_polling_frequency_s` | `10` | How often the checks run |
| `dashboard_health_rmq` | (empty) | The noc-alarms RabbitMQ. Set it in the vault, never here. |
