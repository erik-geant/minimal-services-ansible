# influxdb

Runs InfluxDB OSS 1.x in a Docker container on the hosts in the `influxdb` group, as one node. The host must be in the `docker` group of `inventory/surf.yml`, so that it gets Docker first.

## What it does

- Checks that the admin password and a password for every user are set. It stops before it changes the VM when one is missing.
- Writes `/var/opt/influxdb/docker-compose.yml`. Only root can read it, because it holds the admin password. To change what is in it, edit `vars/main.yml`. Ansible writes the file out from there, with the right indentation and quotes.
- Starts the container with `docker compose up -d --wait` and waits until it is healthy. The container is recreated when the compose file changes, and starts again at boot.
- On the first start, the image creates the admin user and turns on authentication.
- Creates the databases, retention policies and users with grants from `influxdb_databases` and `influxdb_users`.

The data is in the Docker volume `influxdb_influxdb-data`. It stays when the container is recreated.

It uses `community.general` for the InfluxDB modules. `requirements.yml` pins its version.

## What it does not do

- It does not change the admin password after the first start. The image reads it only when the data volume is empty.
- It does not delete databases, retention policies or users that are no longer listed.
- It sets up no TLS. The churn processors connect without TLS.

## Port 8086

The churn processors on other VMs write to InfluxDB, so port 8086 is published on all addresses. `firewall/ports.yml` says who may connect, on a VM that has the firewall. A VM that never had the firewall lets anyone who can reach it reach the port. Every request needs a user and password. Set `influxdb_bind_address` to `127.0.0.1` to keep the port on the VM. `roles/docker/README.md` explains how Docker publishes ports.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `influxdb_image` | `influxdb:1.11.8` | The Docker image |
| `influxdb_dir` | `/var/opt/influxdb` | Folder for the compose file |
| `influxdb_bind_address` | `0.0.0.0` | Address the port is published on |
| `influxdb_http_port` | `8086` | The HTTP API port on the VM |
| `influxdb_admin_user` | `admin` | The admin user that the role logs in as |
| `influxdb_databases` | `[]` | Databases and their retention policies |
| `influxdb_users` | `[]` | Users and their grants |

`inventory/group_vars/influxdb.yml` sets the databases and users for `brian-influx`.

## Secrets

These variables are secrets. Put the real values into `inventory/host_vars/brian-influx/vault.yml` and encrypt it. The top-level `README.md` has the steps.

- `influxdb_admin_password`
- `influxdb_user_passwords`: user name to password, for every user in `influxdb_users`. The `churn_brian` and `churn` passwords must match the ones in the `churn_processor` secrets. The `kapacitor` password must match `brian_processor_influx_password` in `inventory/host_vars/brian-processor/vault.yml`.
