# clickhouse

Runs ClickHouse in a Docker container on the hosts in the `clickhouse` group, as one node. The node is set up as a cluster of one, with its own Keeper inside the container, because the clickhouse-management-tools migrations need a cluster to create their tables. The host must be in the `docker` group of `inventory/surf.yml`, so that it gets Docker first.

## What it does

- Checks that the admin password and a password for every user are set. It stops before it changes the VM when one is missing.
- Writes three files into `/var/opt/clickhouse/`:
  - `docker-compose.yml`: the container, its ports, network and volumes
  - `settings.yml`: log sizes, 7 days of system logs, and 1 GiB kept free on the data disk
  - `admin.yml`: the admin user, and the `default` user limited to the container itself

  To change what is in these files, edit `vars/main.yml`. Ansible writes the files out from there, with the right indentation and quotes, so you never edit YAML or XML by hand.
- Restarts ClickHouse when `settings.yml` or `admin.yml` changed.
- Starts the container with `docker compose up -d --wait` and waits until it is healthy. The container is recreated when the compose file changes, and starts again at boot.
- Installs `clickhouse-driver` into its own virtualenv at `/opt/ansible-clickhouse`, for the `community.clickhouse` modules.
- Creates the databases, roles, grants and users from `clickhouse_databases`, `clickhouse_roles` and `clickhouse_users`. A role ends up with exactly the grants that are listed.
- Changes the password of an existing user when it is different from the one in the vault. It tries to log in as each user to find that out.
- Creates and updates the tables, when `clickhouse_migrations_version` is set. See "Tables" below.

The data is in the Docker volume `clickhouse_clickhouse-data`, the server logs in `clickhouse_clickhouse-logs`. Both stay when the container is recreated.

It uses `community.clickhouse`. `requirements.yml` pins its version.

## What it does not do

- It does not delete databases, roles or users that are no longer listed.
- It sets up no TLS. The churn processors connect without TLS.

## Tables

The tables come from the migrations in clickhouse-management-tools. The role installs the release that `clickhouse_migrations_version` names into `/opt/clickhouse-management-tools`, and runs its schema step on the VM, logged in as admin. A run reports `changed` only when a migration was applied.

To get a new table or column, set `clickhouse_migrations_version` to the new release in `inventory/group_vars/clickhouse.yml` and run the role.

The role runs only the schema step. Users, roles and grants come from this role, not from clickhouse-management-tools.

To check the tables, log in to the VM and run:

```bash
sudo docker exec -it clickhouse clickhouse-client -u admin --ask-password \
  -q "SHOW TABLES FROM brian; SHOW TABLES FROM netdiag"
```

## Ports

| Port | Published on | Why |
|---|---|---|
| 8123 (HTTP) | all addresses | The churn processors on other VMs write to it. Every request needs a user and password. |
| 9000 (native) | `127.0.0.1` | Only the role uses it, from the VM itself. |

`firewall/ports.yml` says who may connect, on a VM that has the firewall. A VM that never had the firewall lets anyone who can reach it reach the port. Set `clickhouse_http_bind_address` to `127.0.0.1` to keep port 8123 on the VM. `roles/docker/README.md` explains how Docker publishes ports.

The admin user may log in only from the VM itself. A connection from the VM reaches the container from the subnet of its Docker network, `clickhouse_network_subnet`, so `admin.yml` allows that subnet. Connections from other machines keep their own address and are refused for admin.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `clickhouse_image` | `clickhouse/clickhouse-server:26.3` | The Docker image |
| `clickhouse_dir` | `/var/opt/clickhouse` | Folder for the compose and config files |
| `clickhouse_http_bind_address` | `0.0.0.0` | Address the HTTP port is published on |
| `clickhouse_http_port` | `8123` | The HTTP port on the VM |
| `clickhouse_tcp_port` | `9000` | The native port on the VM |
| `clickhouse_cluster_name` | `swd-clickhouse` | Name of the one-node cluster. Must match `cluster` in the clickhouse-management-tools config. |
| `clickhouse_network_subnet` | `172.30.0.0/24` | Subnet of the container's Docker network. Change it if it clashes with a network the VM uses. |
| `clickhouse_admin_user` | `admin` | The admin user that the role logs in as |
| `clickhouse_migrations_version` | `""` | Release of geant-clickhouse-management-tools whose migrations create the tables. Empty: no migrations. |
| `clickhouse_migrations_database` | `brian` | Database that holds the tables and the migration state |
| `clickhouse_databases` | `[]` | Database names |
| `clickhouse_roles` | `[]` | Roles and their grants |
| `clickhouse_users` | `[]` | Users and the role each one gets |

`inventory/group_vars/clickhouse.yml` sets the databases, roles, users and migrations release for `brian-clickhouse`.

## Secrets

These variables are secrets. Put the real values into `inventory/host_vars/brian-clickhouse/vault.yml` and encrypt it. The top-level `README.md` has the steps.

- `clickhouse_admin_password`
- `clickhouse_user_passwords`: user name to password, for every user in `clickhouse_users`. The `churn_brian` password must match `churn_processor_brian_clickhouse_password`.
- `clickhouse_pypi_index`: the package index that has geant-clickhouse-management-tools, the same as `churn_processor_pypi_index`. It is not a secret, but it is an internal URL, and this repo is public. Needed only when `clickhouse_migrations_version` is set.
