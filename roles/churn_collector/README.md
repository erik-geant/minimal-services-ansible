# Churn collector

This is a **partial restoration**, not a replacement for the complete Puppet
collector. It runs one Telegraf container per selected feed on one Docker host.
It does not install Docker or use Swarm. Add the host to the shared `docker`
role and call this role from a play after Docker has been installed.

## What is implemented

The static Puppet inputs for `aconet`, `arnes`, `csc`, `restena`, `garr`,
`fccn`, and `root_dns` are implemented. Their PromQL queries, scrape intervals,
AMQP exchange names and output settings follow the manifests. GARR uses a
Prometheus scrape with basic authentication. FCCN listens for Cisco gRPC
telemetry on port 57500 by default. Root DNS queries both UDP and TCP and
writes to both AMQP and InfluxDB 1.x. Supply the actual root server list.
Telegraf is pinned to 1.38.1, the Puppet version.

Optional configuration for the ingress manager and dynamic Nokia production
and lab gNMI, GWS direct SNMP and ping feeds is provided in [INGRESS.md](INGRESS.md).
These remain disabled until their prerequisites are available. The role pins
`geant-churn==0.38`, published to the GEANT Artifactory; whether it supports
the systemd restart and Sensu-optional settings this role needs is not yet
confirmed, and the role's own pre-install check fails loudly if it does not.

The [NETCONF agent](NETCONF.md), TNMS and BRIAN checks need a Sensu backend.
`roles/churn_sensu` now provides a single-node backend with no TLS or
clustering, co-located on this host, so the agent and Sensu check management
remain disabled only until device credentials, inventory, checks and the
Churn agent image are supplied; see NETCONF.md. The old `churn_manager`
repository describes the previous clustered, TLS-secured Sensu backend.
Puppet's conditional test-only IPFIX and Submerse services are not implemented.
Puppet's host certificate provisioning, Facter inventory, node exporter and
old-service cleanup are not reproduced. Nothing here
automatically migrates or stops an old Puppet/Swarm deployment: plan a cutover
to avoid duplicate collection or competing listeners.

## Configuration

The role defaults select no feeds. The SURF inventory selects all seven
implemented feeds; the role fails before making changes until their required
settings are provided. For example, put non-secret settings in inventory:

```yaml
churn_collector_feeds: [aconet, fccn, root_dns]
churn_collector_prometheus_urls:
  aconet: "https://prometheus.example.org"
churn_collector_amqp_brokers:
  - "amqp://broker.example.org:5672/%2F"
churn_collector_dns_servers:
  - "dns.example.org"
churn_collector_influx_url: "http://influx.example.org:8086"
churn_collector_influx_database: "example"
```

Replace all example values with verified settings. AMQP URLs include a
URL-encoded vhost and **no embedded credentials**. Prometheus and Influx URLs
must also have no embedded credentials. For GARR, add its URL under `garr`;
for `arnes`, `csc`, or `restena`, add each selected URL under its name. Set
`churn_collector_fccn_port` if the sender uses a different port.

Create `inventory/host_vars/<host>/vault.yml` from
`inventory/host_vars/churn-collector/vault.example.yml` (copy, fill in, then
`ansible-vault encrypt`), or use `ansible-vault create`/`ansible-vault edit`
directly. Set
`churn_collector_amqp_username` and `churn_collector_amqp_password` for every
feed; GARR also needs `churn_collector_garr_username` and
`churn_collector_garr_password`; root DNS also needs
`churn_collector_influx_username` and `churn_collector_influx_password`.
Pass `--ask-vault-pass` when running the playbook. All secret defaults are
empty. The generated configs are root-only and contain plaintext credentials;
containers run as root to read them. Protect backups and Docker access too.

### Recovering production settings from Hiera

The source paths below are relative to the recovered `hieradata` repository.
The two production collector
host-specific files contain network configuration, not overrides for the
implemented feed keys. Verify the effective Hiera hierarchy and the intended
new broker and database before using any old setting; these files alone do not
prove that a value is current.

These are YAML files with **individual PKCS7 EYAML-encrypted values**, not
whole-file Ansible Vault files. For all selected feeds, recover
`rabbitmq_password` from `hostgroups/churn-collector_production.yaml`. For
GARR, also recover `garr_prometheus_password` from
`hostgroups/churn-collector.yaml`. For root DNS, also recover
`churn_influxdb_v1_password` from
`hostgroups/churn-collector_production.yaml`. Other listed settings in those
rows are not EYAML-encrypted, but may still be confidential.

Use authorized EYAML tooling in a private environment with the matching PKCS7
private key. The recovered repository has `keys/public_key.pkcs7.pem`, but no
private key in its `keys` directory. Obtain the matching private key securely;
the public key alone cannot decrypt. EYAML decryption outputs plaintext: do
not print it into terminal scrollback or logs, save it in shell history or a
file in this public repository, or pass secret values as command-line
arguments. In a private session, `eyaml edit` with `--pkcs7-private-key` and
`--pkcs7-public-key` can open each listed source file in an editor; configure
its temporary storage and editor to avoid unprotected swap, backups and session
logs, and exit without
changing the Hiera file. Transfer the needed values into an encrypted Ansible
Vault using a similarly protected editor. EYAML and Ansible Vault are different
formats; do not paste EYAML ciphertext as the password.

| Role variable | Source and action |
| --- | --- |
| `churn_collector_amqp_brokers` | `hostgroups/churn-collector_production.yaml`: `rabbitmq_brokers` and `rabbitmq_vhost`. Construct one URL per broker with port 5672 and the URL-encoded vhost; omit credentials. Verify the new broker and vhost rather than assuming the old ones remain valid. |
| `churn_collector_amqp_username`, `churn_collector_amqp_password` | Same file: `rabbitmq_username`, `rabbitmq_password`. Use the intended broker account; encrypt both in Vault. |
| `churn_collector_prometheus_urls.garr` | `hostgroups/churn-collector.yaml`: `garr_prometheus_uri`. |
| `churn_collector_garr_username`, `churn_collector_garr_password` | Same file: `garr_prometheus_user`, `garr_prometheus_password`. Encrypt both in Vault. |
| `churn_collector_prometheus_urls.aconet`, `.arnes`, `.csc`, `.restena` | Not Hiera keys: the legacy Puppet `manifests/nren/<feed>.pp` files contain the endpoints. Obtain and verify current endpoints privately. |
| `churn_collector_influx_url`, `churn_collector_influx_database` | The SURF inventory uses the new InfluxDB host and `net_availability`. The old Hiera keys are `churn_influxdb_v1_host` and `churn_influxdb_v1_database` in `hostgroups/churn-collector_production.yaml`. |
| `churn_collector_influx_username`, `churn_collector_influx_password` | The SURF inventory uses `churn`. Set the password to the same value as the new InfluxDB `churn` user in Vault. The old Hiera keys are `churn_influxdb_v1_username` and `churn_influxdb_v1_password`. |
| `churn_collector_dns_servers` | Not a Hiera key: the legacy Puppet `manifests/eurohpc/root_dns_pings.pp` contains the root server list. Verify the list before use. |
| `churn_collector_fccn_port` | Not a Hiera key: production `manifests/nren.pp` selects 57500, already the role default. |
| `churn_collector_feeds`, `churn_collector_dir`, `churn_collector_telegraf_image` | Role selection, local directory and pinned image; not Hiera keys. |

Place the actual endpoints, account names, passwords and other non-public
settings in `inventory/host_vars/churn-collector/vault.yml`, encrypted with
Ansible Vault; do not copy old internal endpoints into plaintext inventory or
this README. Create that directory privately if needed, then use
`ansible-vault create inventory/host_vars/churn-collector/vault.yml` (or
`ansible-vault edit` for an existing vault). Set the applicable role variables
above there and save. Use `--ask-vault-pass` when running the playbook.

For the optional dynamic feeds, `hostgroups/churn-collector_production.yaml` contains
`sensu_backend_hosts`, `sensu_backend_username`, encrypted
`sensu_backend_password`, and `ingress_manager_sensu_api_base_urls` /
`ingress_manager_sensu_api_key`. `hostgroups/churn-collector.yaml` contains
`sensu_agent_listen_port`, `sensu_backend_namespace`,
`inventory_provider_urls`, and the Nokia, Juniper and TNMS connection settings.
Its `nokia_gnmi_password`, `nokia_ssh_password`, `juniper_ssh_key`,
`tnms_pm_ssh_private_key`, and `tnms_nbapi_password` are EYAML-encrypted.
Some other tokens and passwords in Hiera are plaintext: treat them as secrets
even so. See [INGRESS.md](INGRESS.md) and [NETCONF.md](NETCONF.md) for the
role variables and required dependencies.

The legacy production Churn version was `0.36`. Recover the Sensu trusted CA
and inventory-provider data and verify device access and credentials before
enabling the remaining feeds. Their complete deployment has not been tested.

Config changes recreate only the affected containers; removing a feed from a
nonempty selection removes its container and config. To stop the last feed,
an operator must run `docker compose down` in `/var/opt/churn-collector` on the
host: an empty selection deliberately fails without changing running services.
A failed validation also leaves any previously running containers untouched.

## Network and limitations

No firewall is configured. This assumes required inter-VM ports are open.
FCCN uses host networking and listens on all interfaces without TLS, as in
Puppet. AMQP can also be unencrypted if `amqp://` is used. ACONET deliberately
skips TLS certificate verification, matching Puppet. These are exposure and
confidentiality risks; restrict network access outside this role and verify
the transport with operators. The other feeds also use host networking. DNS,
Prometheus, AMQP and Influx endpoints must be reachable; the role does not
create exchanges, queues, users, databases, certificates or routing rules.
Container startup alone does not prove any feed is delivering data.
