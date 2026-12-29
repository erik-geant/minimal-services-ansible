# churn_rabbitmq

Runs one RabbitMQ node using the shared Docker role. A persistent Docker volume
stores its data. It creates a vhost and one application user with permission to
configure, publish and consume within that vhost. Clients declare their own
exchanges, queues and bindings. The management API listens only on localhost.

The image is pinned to RabbitMQ 4.2.9. Compatibility with the deployed churn
package and its queue declarations must be checked before production use.
The role does not configure clustering, TLS or backups.

## Settings and secrets

`inventory/group_vars/churn_rabbitmq.yml` selects the vhost, user and AMQP
binding. Put `churn_rabbitmq_admin_password` and `churn_rabbitmq_password` in
`inventory/host_vars/churn-rmq/vault.yml`, encrypted with Ansible Vault.
The application password must match `churn_processor_rabbitmq_password` and
the collector's RabbitMQ password.

To create the new encrypted file, copy and edit the example, or use
`ansible-vault create` directly:

```bash
mkdir -p inventory/host_vars/churn-rmq
cp inventory/host_vars/churn-rmq/vault.example.yml inventory/host_vars/churn-rmq/vault.yml
# edit the placeholders, then:
ansible-vault encrypt inventory/host_vars/churn-rmq/vault.yml
```

Set `churn_rabbitmq_admin_password` and `churn_rabbitmq_password` in the
editor. The old production Hiera file `hostgroups/churn-rmq_production.yaml`
has the corresponding keys `admin_password` and `telegraf_password`.
Recover those values through the team's authorised Hiera procedure, or use new
passwords. Do not copy unencrypted secrets into this repository.

The admin account is created only when the data volume is empty. Changing its
Vault password does not change the existing account. The application user is
also created only when missing; a changed password causes the role to fail
rather than silently changing it. Rotate passwords in RabbitMQ and Vault
together.

## Network and data safety

AMQP has no TLS, so passwords and data travel unencrypted. The configured
`0.0.0.0` binding exposes port 5672 wherever the VM is reachable. Docker ports
can bypass host firewall rules. Confirm that external network controls restrict
access before deployment. RabbitMQ's volume survives container recreation,
but a single node is not a backup and does not guarantee end-to-end delivery.
