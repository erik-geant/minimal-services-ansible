# Churn collector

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
**Both the ingress manager and the NETCONF agent are now enabled** on this
deployment (`churn_collector_ingress_enabled` and `churn_collector_netconf_enabled`
are `true` in `inventory/group_vars/churn_collector.yml`), accepting two known
open risks: the inventory provider's reachability from this host is
unconfirmed (no Ansible role manages it yet), and `nokia_gnmi`'s InfluxDB v1
target may not match the old Puppet setup (see INGRESS.md). The role pins
`geant-churn==0.38`, published to the GEANT Artifactory; whether it supports
the systemd restart and Sensu-optional settings this role needs is not yet
confirmed, and the role's own pre-install check fails loudly if it does not.

The [NETCONF agent](NETCONF.md), TNMS and BRIAN checks need a Sensu backend.
`roles/churn_sensu` now provides a single-node backend with no TLS or
clustering, co-located on this host. See NETCONF.md for its remaining
caveats (no trusted CA yet, checks-readiness accepted without full external
verification). The old `churn_manager`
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

`inventory/host_vars/churn-collector/vault.yml` already holds the recovered,
encrypted secrets for the seven implemented feeds:
`churn_collector_amqp_username`/`_password` (shared by every feed),
`churn_collector_garr_username`/`_password`, and
`churn_collector_influx_username`/`_password` (the last of these is kept in
sync with the `churn` entry in `inventory/host_vars/brian-influx/vault.yml`,
the InfluxDB role's own vault — update both together if it ever rotates). Use
`ansible-vault edit inventory/host_vars/churn-collector/vault.yml` to review
or change it, and pass `--ask-vault-pass` when running the playbook. For a
new host, copy `vault.example.yml` instead and fill it in. The generated
configs contain plaintext credentials and are readable only by the Telegraf
image's own `telegraf` user (uid/gid 999): the official image's entrypoint
always drops root to that user before starting, even though the compose file
sets `user: "0:0"` (that setting only exists so the entrypoint's root branch
runs and grants `telegraf` the extra capabilities it needs, e.g. for ICMP).
Protect backups and Docker access too.

The optional dynamic feeds (NETCONF agent, TNMS, BRIAN, Nokia gNMI, GWS SNMP,
ping) are not yet enabled and need their own secrets and settings; see
[INGRESS.md](INGRESS.md) and [NETCONF.md](NETCONF.md) for what they need and
where in Vault it goes. The legacy production Churn version was `0.36`.

Config changes recreate only the affected containers; removing a feed from a
nonempty selection removes its container and config. To stop the last feed,
an operator must run `docker compose down` in `/var/opt/churn-collector` on the
host: an empty selection deliberately fails without changing running services.
A failed validation also leaves any previously running containers untouched.

## Network and limitations

`firewall/ports.yml` has `enforce: true` for `churn-collector` (and every
other SURF host). It only filters *inbound* connections, so the outbound
writes this role makes (to RabbitMQ, InfluxDB, GARR, aconet/arnes/csc/restena)
are never blocked by it; those destination hosts list `churn-collector` as an
allowed source instead (see `roles/churn_rabbitmq/README.md` and
`roles/influxdb/README.md`). FCCN is the exception: it needs an *inbound* rule
because its router dials out to the collector on port 57500, and the real
source address is not known yet, so `firewall/ports.yml` lists it as
`sources: [unknown]` — the port stays closed and the FCCN feed will not
receive data until someone adds the router's address via a private source in
`firewall/vault.yml` and updates that entry. FCCN still uses host networking
and listens on all interfaces without TLS, as in Puppet. AMQP can also be
unencrypted if `amqp://` is used. ACONET deliberately skips TLS certificate
verification, matching Puppet. These are exposure and confidentiality risks
beyond what the firewall addresses; verify the transport with operators. The
other feeds also use host networking. DNS, Prometheus, AMQP and Influx
endpoints must be reachable; the role does not create exchanges, queues,
users, databases, certificates or routing rules. Container startup alone does
not prove any feed is delivering data.
