# churn_rabbitmq

Runs one RabbitMQ node using the shared Docker role. A persistent Docker volume
stores its data. The node reads its whole configuration from two files next to
the compose file, the same way the old Puppet `churn_rmq` module did:

- `rabbitmq.conf` turns on console logging, keeps the built-in guest user on
  loopback, points the node at the definitions file, and turns on the
  per-object Prometheus metrics. The `enabled_plugins` file enables the
  management plugin and the Prometheus metrics endpoint (port 15692).
- `definitions.json` creates the vhosts, the users and their permissions when
  the node boots. The admin user has the `administrator` tag. The `telegraf`
  user has no tags, so it can only log in over AMQP, not into the management
  UI. Both get full rights inside every vhost, like the original deployment.
  Extra read-only consumers (see `churn_rabbitmq_extra_users`) get no tags
  and cannot publish. Churn clients declare an exchange before they read it,
  so list the exchanges a consumer reads under `exchanges`. RabbitMQ refuses
  the others.

The import runs at every start, so the files are the source of truth: a change
made in the management UI is undone on the next restart. To change a password,
change it in `inventory/host_vars/churn-rmq/vault.yml`, run the playbook, and
the role recreates the container so the node reads the new file.

The image is pinned to RabbitMQ 4.2.9. This is a single node: no clustering,
no TLS, no erlang cookie, no backups. Clients declare their own exchanges,
queues and bindings, so the definitions file has none.

## Migration from the environment-variable setup

The role used to create its admin user with `RABBITMQ_DEFAULT_USER` and
`RABBITMQ_DEFAULT_PASS` compose environment variables, so the deployed node
has a user called `churn_admin`. A definitions import never deletes users it
does not list, so the role deletes `churn_admin` over the management API after
the switch. The task does nothing once the user is gone. The admin user is now
`admin`, with the password from `churn_rabbitmq_admin_password`.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `churn_rabbitmq_image` | `rabbitmq:4.2.9-management` | The Docker image |
| `churn_rabbitmq_dir` | `/var/opt/churn-rabbitmq` | Folder for the config and compose files |
| `churn_rabbitmq_bind_address` | `127.0.0.1` | Address the AMQP port is published on |
| `churn_rabbitmq_amqp_port` | `5672` | The AMQP port on the VM |
| `churn_rabbitmq_management_port` | `15672` | The management API port |
| `churn_rabbitmq_management_bind_address` | `127.0.0.1` | Address the management port is published on |
| `churn_rabbitmq_metrics_port` | `15692` | The Prometheus metrics port (rabbitmq_prometheus plugin) |
| `churn_rabbitmq_metrics_bind_address` | `0.0.0.0` | Address the metrics port is published on |
| `churn_rabbitmq_vhosts` | `[]` | Vhosts the definitions file creates; the churn collector publishes to the first one |
| `churn_rabbitmq_user` | | The application user, `telegraf` |
| `churn_rabbitmq_admin_user` | `admin` | The admin user the role logs in as |
| `churn_rabbitmq_extra_users` | `[]` | Extra users, each with `name`, `password` and `read_only`; a read-only user also needs `exchanges`, the exchanges it reads |

## Secrets

These variables are secrets. They are already in
`inventory/host_vars/churn-rmq/vault.yml`:

- `churn_rabbitmq_admin_password`
- `churn_rabbitmq_password`, the password of `churn_rabbitmq_user`
- a password for every `churn_rabbitmq_extra_users` entry, e.g.
  `churn_rabbitmq_raven_password` for the raven reader (roles/raven), which
  must match `raven_rmq_password` in
  `inventory/host_vars/monitoring/vault.yml`

The definitions file holds both passwords, so only root can list the folder,
and the file write task logs nothing.

## Network and data safety

AMQP has no TLS, so passwords and data travel unencrypted. The role still
publishes port 5672 on `0.0.0.0` so other VMs can reach it; what actually
restricts who can connect is `firewall/ports.yml`, which lists the churn
processors and `churn-collector` as the only allowed sources for `churn-rmq`,
with `enforce: true`. Docker ports can bypass host firewall rules the role
itself does not set, so keep that mapping current if the set of callers
changes — a host with `enforce: false` still lets anyone who can reach it
reach the port. The management port is also published on `0.0.0.0`, and
`firewall/ports.yml` restricts it to the trusted networks. The metrics port
is published on `0.0.0.0` too, and restricted to the monitoring host.
RabbitMQ's volume
survives container recreation, but a single node is not a backup and does not
guarantee end-to-end delivery.
