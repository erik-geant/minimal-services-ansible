# cadvisor

Runs cAdvisor in Docker, so Prometheus can read the container metrics of the VM on port 18080.

`site.yml` applies this role to the hosts in the `docker` group of `inventory/surf.yml`, right after the `docker` role. To run it on a host, add the host to that group.

There is no systemd unit for it. The compose file says `restart: unless-stopped`, and the Docker daemon starts the container again at boot.

Port 18080 is open to the sources in `firewall/ports.yml` when the VM has the firewall. A VM that never had the firewall lets anyone who can reach it reach the port.

## What it does

- Writes `/var/opt/cadvisor/docker-compose.yml` from `vars/main.yml`.
- Reads the host it needs: `/` as `/rootfs`, `/var/run`, `/sys`, `/var/lib/docker` and `/dev/disk`, all read-only, plus `/dev/kmsg`.
- Publishes `18080` on all addresses, because the metrics are read from another VM. `firewall/ports.yml` limits who may connect. `roles/docker/README.md` explains why the `0.0.0.0` is needed.
- Inside the container cAdvisor still listens on `8080`. Port 8080 on the VM is not used, because the Sensu backend API on churn-collector already holds it. The port is the same on every VM.

The image has no shell or curl, so the container has no healthcheck. The `docker` role keeps Docker itself pinned; cAdvisor moves with the version in `cadvisor_image`.

## Logs

```bash
sudo docker logs cadvisor
```

## Variables

| Variable | Default | What it is |
|---|---|---|
| `cadvisor_image` | `ghcr.io/google/cadvisor:v0.62.0` | The image to run |
| `cadvisor_dir` | `/var/opt/cadvisor` | The folder that holds the compose file |
| `cadvisor_bind_address` | `0.0.0.0` | The address the port is published on. Use `127.0.0.1` to keep it on the VM. |
| `cadvisor_port` | `18080` | The port on the VM that Prometheus connects to. Keep it the same as the cAdvisor entries in `firewall/ports.yml`. |

To move to a newer version, change `cadvisor_image` in `defaults/main.yml` and run the playbook. The releases are listed at <https://github.com/google/cadvisor/releases>.
