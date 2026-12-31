# Dynamic ingress manager

This runs the Churn ingress manager (`geant-churn==0.40`), not a standalone
data source.
It discovers Nokia gNMI routers and SNMP uplinks from the inventory provider,
and ping targets from inventory and the HPC site service. It generates
Telegraf configuration, optionally updates Sensu checks, and restarts the
corresponding collectors. The legacy production and lab gNMI subscriptions
are in `vars/ingress.yml`. The manager requires all four collectors, inventory
and HPC settings together; there is no supported way to enable just one.

## Enabling the manager

The role defaults keep the manager off unless overridden; this deployment
overrides it on (`inventory/group_vars/churn_collector.yml`):

```yaml
churn_collector_ingress_enabled: false  # role default; true for this deployment
churn_collector_ingress_sensu_enabled: false
churn_collector_ingress_sensu_exclusive_namespace: false
churn_collector_ingress_settings: {}
churn_collector_ingress_pip_extra_args: ""
churn_collector_ingress_package_version: "0.40"
```

**Two known open risks accepted when enabling this for this deployment:**
1. `inventory.base_urls` now points at the production inventory provider
   (`prod-inprov0{1,2,3}.geant.org`) from the old hieradata, but no Ansible
   role manages that service and its reachability from this host is
   unconfirmed. If unreachable, the manager will fail at runtime; fix by
   restoring/confirming that service, not by changing this role.
2. `nokia_gnmi.churn_influx_v1` reuses the root_dns feed's InfluxDB target
   (`churn` user / `net_availability` db on `brian-influx`). The old Puppet
   source (`churn_collector::churn::environment`) pointed this at a
   *different* instance instead (`monitoring_influxdb1_hostname`, database
   `nokia_nmi`, user `admin`). If gNMI counters land in the wrong database,
   switch `churn_influx_v1` in `vault.yml` to that instance instead.

Set `churn_collector_ingress_enabled: true` after supplying the settings
below. It also uses the pinned
`churn_collector_telegraf_image`. The role still requires at least one static
feed; the manager runs separately from the static collectors and NETCONF.

Sensu management is disabled by default. The role sets `polling_checks` to
null so gNMI, SNMP and ping do not require a Sensu backend. `geant-churn 0.39`
must explicitly support this and skip Sensu updates; the role's own
pre-install check (below) fails loudly if it does not. NETCONF stays
disabled until a Sensu backend and its other prerequisites are provided.

**If enabling Sensu management, use a dedicated namespace.** Churn 0.36 compared its expected checks
with *all* checks in the configured namespace and deleted every other check.
Churn 0.39 fixes this: it never deletes unmatched/unrecognized checks, and it
re-enables Nokia NETCONF Sensu check generation (0.36 had it commented out
even though it required Nokia's settings). Set
`churn_collector_ingress_sensu_exclusive_namespace: true` only after verifying
that this namespace is exclusively managed by this manager and that the
inventory and check definitions are correct. Do not run two managers against
the same namespace. Set `churn_collector_ingress_sensu_enabled: true` and
provide all polling check settings only when Sensu is ready.

Churn 0.39 also had a bug that broke Sensu check creation whenever
`polling_checks.api.api_base` (or `hpc_dashboard.base_urls`) is a bare host
with no path, e.g. `http://sensu.example.org`: pydantic normalizes that to
`http://sensu.example.org/`, and the code then appended another leading
slash, producing a double slash that the Sensu/HPC dashboard APIs 404 on.
This broke all Sensu-based feeds (Juniper/Nokia NETCONF, TNMS alarms/PM,
BRIAN bag) and the HPC dashboard ping-target refresh, even though
`sensuctl`/`ingress-manager` logs showed the checks as "created". 0.40 fixes
this by stripping the trailing slash before building the request URL; there
is no Ansible-side config workaround, since the bug is in how the package
parses its own config regardless of whether the configured URL already ends
in a slash.

`geant-churn==0.40` is published to the GEANT Artifactory and is the pinned
default here; it is the real available release, not a placeholder. Set
`churn_collector_ingress_pip_extra_args` to point `pip` at that index if it
is not already the default for this host (see `churn_processor_pypi_index`
for the equivalent processor setting). Stock 0.38 hardcoded Swarm
restarts for gNMI; 0.39 adds `restart_method: systemd` on
`nokia_gnmi.production_service` and `nokia_gnmi.lab_service`, confirmed by
this project's own test suite (`pytest test/test_ingress_manager.py`, 30
tests) and deployment of the built `0.39` package. The role still validates
the rendered config and checks both parsed restart settings using the
installed package before starting services (see
"Check that the installed manager accepts systemd restarts" in
`tasks/ingress.yml`); this fails loudly instead of silently ignoring
unrecognized per-service keys, which is what plain 0.36 does. Do not bypass
that failure; if it fails, the installed release does not support this
role's configuration and the manager cannot be safely enabled yet. The
project pins the top-level release, not its transitive dependencies. Do not
put repository credentials in `churn_collector_ingress_pip_extra_args`:
process arguments may be visible. Docker must already be installed and able
to obtain the pinned Telegraf image.

## Settings

Store actual endpoints, account names, passwords and API keys in an encrypted
`inventory/host_vars/<host>/vault.yml` with `ansible-vault create` or
`ansible-vault edit`. Never paste legacy values into this public repo.
The following illustrates the required structure, not usable credentials:

```yaml
churn_collector_ingress_settings:
  inventory:
    base_urls: ["https://inventory.example.org"]
  hpc_dashboard:
    base_urls: ["https://hpc.example.org"]
    api_key: "<api-key>"
  rmq:
    brokers: ["broker.example.org"]
    vhost: "<url-encoded-vhost>"
    username: "<username>"
    password: "<password>"
  nokia_gnmi:
    gnmi_username: "<username>"
    gnmi_password: "<password>"
    gnmi_port: 57400
    excluded_routers: []
    lab_routers: []
    influx:
      urls: ["https://influx-v3.example.org"]
      token: "<token>"
      bucket: "<bucket>"
    churn_influx_v1:
      urls: ["https://influx-v1.example.org"]
      database: "<database>"
      username: "<username>"
      password: "<password>"
  ping:
    geant:
      excluded_targets: []
    eurohpc: {}
```

If Sensu management is enabled later, add this `polling_checks` mapping under
the same `churn_collector_ingress_settings` mapping. Do not duplicate the
outer key in YAML. This mapping is ignored while Sensu management is disabled:

```yaml
  polling_checks:
    api:
      api_base: ["https://sensu.example.org"]
      api_key: "<api-key>"
      namespace: "<dedicated-namespace>"
    juniper_netconf:
      config_filename: /etc/churn/juniper-ssh-ingress-config.json
      subscription: churn-netconf-juniper
      timeout: 180
    nokia_netconf:
      config_filename: /etc/churn/nokia-ssh-ingress-config.json
      subscription: churn-netconf-nokia
      timeout: 180
    tnms_alarms:
      config_filename: /etc/churn/trnbi-ingress-config.json
      subscription: churn-tnms-alarms
      interval: 30
      timeout: 20
    tnms_pm:
      config_filename: /etc/churn/tnms-pm-ingress-config.json
      subscription: churn-tnms-pm
      interval: 3600
      timeout: 1200
      duration: PT12H
    bag:
      config_filename: /etc/churn/brian-bag-check-config.json
      subscription: churn-brian-bag
      interval: 300
      timeout: 120
```

The manager requires broker **hostnames**, not the static feeds' AMQP URLs.
It generates `amqp://` URLs with port 5672 and the supplied URL-encoded vhost;
it does not support AMQPS or custom broker ports for these generated feeds.
The optional `sentry` and inventory `api_key` fields use the Churn model.
Check the inventory authentication behavior before relying on its API key:
the 0.36 gNMI, SNMP and ping discovery calls do not use it. The HPC service,
both Influx destinations, brokers, DNS, routers and SNMP targets must be
provisioned and reachable separately. Sensu is needed only if enabled.
Generated gNMI and SNMP templates in
Churn 0.36 interpolate some values without TOML escaping. The role rejects
quotes, backslashes and control characters in credentials and database names
used by those templates. Inventory-supplied values are not validated by this
role and can still break generated TOML; verify and trust the inventory data.

## Operation and limitations

The role owns `/var/opt/churn-ingress-manager`, including its `venv` and JSON,
and `/var/opt/telegraf-{nokia-gnmi,nokia-lab-gnmi,gws-direct-snmp,ping}`.
Each collector has its own `docker-compose.yml`, `telegraf.conf` and
`telegraf.d`. The latter is exclusively owned by the manager: it deletes
unrecognized files there. Root-only directories, `Group={{
churn_collector_telegraf_gid }}` on the `churn-ingress-manager` service, and
`UMask=0027` protect generated plaintext credentials (e.g.
`telegraf.d/amqp_outputs.conf`) while still letting the telegraf containers
read them; protect backups and Docker access. Despite `user: "0:0"` in each
collector's compose file, the official `telegraf` image's entrypoint drops
root to its internal `telegraf` user (`churn_collector_telegraf_uid`/`_gid`,
999 by default) before running, so these generated files must be readable by
that group, not just root -- a plain `UMask=0077` with no matching group
makes every dynamic collector crash-loop with a config file "permission
denied" error. Dynamic services use host networking, like the old setup.
Broker traffic is unencrypted.
gNMI, SNMP and ping are all collector-initiated (dial-out to routers, the
inventory provider and ping targets), so unlike FCCN's gRPC telemetry
(`roles/churn_collector/README.md`), none of these need an inbound entry in
`firewall/ports.yml`; the collector's own outbound connections are never
blocked by that firewall. They do need the destination routers, inventory
provider and HPC site service to allow connections from `churn-collector`.

The manager is `churn-ingress-manager.service`; its four oneshot systemd
services are `telegraf-{nokia-gnmi,nokia-lab-gnmi,gws-direct-snmp,ping}.service`.
Each uses a separate compose project. `geant-churn 0.38` must use `systemctl
restart` for both gNMI services, as it already does for SNMP and ping; the
role's pre-install check verifies this before starting anything. There
is no Docker command shim and no Swarm.

The manager writes files *before* restarting. If a restart fails, Churn does
not retry that restart when files are unchanged. The systemd units attempt
restart on failure, but an operator must check failures and restart the
affected `telegraf-*.service` after fixing the cause. Check the manager
journal and container logs; a running manager or active oneshot unit does not establish
that Telegraf started or data is flowing. The manager can generate empty
initial configurations when there are no targets, and some container
processes may exit until valid input and output configs exist. Startup is
limited to 180 seconds and failed collector units are retried by systemd.
Churn 0.36 starts a new update thread every 30 seconds even if an earlier
update is still running; slow or unresponsive external services can cause
overlapping updates. Verify `geant-churn 0.38`'s actual behavior and monitor it.

Disabling the role flag does not stop existing services. To retire them, stop
and disable the manager and all four collector units, then bring down each
separate compose project from its collector directory with the corresponding
`-p churn-ingress-<suffix>` option. These directories and unit names overlap
the legacy deployment; coordinate cutover from Puppet/Swarm before running
the role to avoid overwriting active settings, duplicate polling and competing
Sensu managers. Test only on an isolated local target; no live host is touched by
these instructions. Validate real package availability, image behavior, API
responses, restart paths, network connectivity and delivery before production.
