# churn_rabbitmq

Runs one RabbitMQ node using the shared Docker role. A persistent Docker volume
stores its data. It creates a vhost and one application user with permission to
configure, publish and consume within that vhost. Clients declare their own
exchanges, queues and bindings. The management API listens only on localhost.

The image is pinned to RabbitMQ 4.2.9. Compatibility with the deployed churn
package and its queue declarations must be checked before production use.
The role does not configure clustering, TLS or backups.


## Network and data safety

AMQP has no TLS, so passwords and data travel unencrypted. The role still
publishes port 5672 on `0.0.0.0` so other VMs can reach it; what actually
restricts who can connect is `firewall/ports.yml`, which lists the churn
processors and `churn-collector` as the only allowed sources for `churn-rmq`,
with `enforce: true`. Docker ports can bypass host firewall rules the role
itself does not set, so keep that mapping current if the set of callers
changes — a host with `enforce: false` still lets anyone who can reach it
reach the port. RabbitMQ's volume survives container recreation, but a single
node is not a backup and does not guarantee end-to-end delivery.
