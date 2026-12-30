# classifier

Runs the dashboard classifier worker (`classifier-worker`) in Docker, on the host in the `classifier` group. The host must be in the `docker` group of `inventory/surf.yml`, so that it gets Docker first.

## What it does

- Checks that the image, inventory provider URL, RabbitMQ hosts and Vault secrets are set. It stops before it changes the VM when something is missing.
- Writes `/var/opt/classifier/docker-compose.yml` (root-only, `0600`, since it holds the RabbitMQ password in the container command).
- Starts one `classifier-worker` container, or the number in `classifier_worker_count`, with `docker compose up -d --wait --scale classifier-worker=<count>`. The containers restart on their own at boot, same as the other Docker-based roles in this repo - no systemd wrapper is used.
- Does not publish a port. The worker only reads from RabbitMQ and calls the inventory provider.

The worker does not use `--watchdog`: that option only sends `sd_notify` heartbeats to systemd, and there is no systemd notify socket in a Docker container.

## Vault secrets

These go in `inventory/host_vars/dashboard/vault.yml`, encrypted with `ansible-vault encrypt`:

- `classifier_rabbitmq_hosts`: list of RabbitMQ hostnames. The worker gets one `--hostname` per entry.
- `classifier_rabbitmq_username`
- `classifier_rabbitmq_password`
- `classifier_ignored_agents`: list of ignored SNMP agent hostnames. Optional.
- `classifier_inventory_token`: inventory provider API token. Optional; leave empty when the provider needs none.

The RabbitMQ hosts and ignored agent names are internal hostnames, so they live in the encrypted file too.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `classifier_data_dir` | `/var/opt/classifier` | Folder for the compose file |
| `classifier_image` | `artifactory.software.geant.org/geant-swd-docker/dashboard-v3-python:0.257` | Image to run |
| `classifier_worker_count` | `1` | Number of classifier-worker containers |
| `classifier_monitoring` | `mon.requests` | Monitoring exchange |
| `classifier_source_exchange` | `dashboard.deduplicated` | Trap source exchange |
| `classifier_classifiers` | `dashboard.classifiers` | Classifiers queue |
| `classifier_rabbitmq_vhost` | `"/"` | RabbitMQ vhost; `inventory/group_vars/classifier.yml` sets `/dashboard` for the live setup |
| `classifier_inventory_url` | `""` | Inventory provider base URL; group_vars points it at the `inprov` host |
| `classifier_timeout` | `120` | Seconds without traps before the monitoring status reports an error |
| `classifier_eurohpc_enabled` | `true` | Pass `--eurohpc-enabled` |
| `classifier_sentry_dsn` | `""` | Sentry DSN; skipped while empty |

## Local testing

The live RabbitMQ cluster and image are not reachable from a throwaway test VM. Override the image and the RabbitMQ host with values that work there:

```bash
ansible-playbook -i <test-inventory> <test-playbook> \
  -e classifier_image=dashboard-v3-python:0.257-local \
  -e '{"classifier_rabbitmq_hosts": ["host.lima.internal"]}' \
  -e classifier_rabbitmq_username=****** \
  -e classifier_rabbitmq_password=****** \
  -e classifier_inventory_url=http://host.lima.internal:8001
```

`classifier_rabbitmq_vhost` defaults to `/` for the local RabbitMQ container; leave the group_vars value out of the test inventory.

## Firewall

The classifier publishes no port, so `firewall/ports.yml` needs no entry on the dashboard host. The inventory provider already opens port 80 to `dashboard`. The live RabbitMQ cluster is outside this repo and must allow the dashboard VM to connect on port 5672.
