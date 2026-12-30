# Sensu NETCONF agent

**NETCONF is now enabled for this deployment**, accepting known open risks:
`roles/churn_sensu` runs a single-node Sensu backend, co-located on this host
(see its README for what that does not cover: no clustering, no externally
trusted TLS, no firewall). `churn_collector_netconf_checks_ready` has been
set `true` without full external verification that the Sensu checks are
correct -- expect to fix issues found at runtime rather than blocking on a
full pre-verification. The Churn agent image is pinned and confirmed to
exist (`artifactory.software.geant.org/geant-swd-docker/churn:0.38`, see
"Operator setup" below). Static collector feeds do not depend on Sensu.

**Nokia NETCONF is intentionally disabled.** Nokia routers do not run a
NETCONF server reachable this way; their telemetry comes only through the
`nokia_gnmi` ingress feed (see [INGRESS.md](INGRESS.md)). The agent omits the
`churn-netconf-nokia` subscription and the `nokia-ssh-ingress` check config,
so no Nokia NETCONF SSH connection is ever attempted, even though
`churn-ingress-manager` still creates per-router Nokia NETCONF check
definitions under `polling_checks` (that mapping's `nokia_netconf` block is a
required field upstream and cannot be omitted); those checks simply have no
agent subscribed and never run. Juniper NETCONF stays enabled.

This is the agent side of the production Puppet service, not a complete
replacement for the collector. It runs the Churn image with a Sensu agent,
four subscriptions, four check configurations, the two SSH private keys,
and (once real certificates exist) the Sensu trusted CA. The image must
contain the Sensu agent and Churn check commands and have a working default
entrypoint. Puppet used the Churn image from the GEANT Artifactory Docker
registry with production tag `0.36`. Obtain its full image name privately,
verify the image is still available and compatible with the Sensu backend
and checks, and pin the version; do not use `latest`. Registry
authentication, if required, is an operator prerequisite.

**No SSL certificates yet, and no TLS at all on the agent port.**
`roles/churn_sensu` does not configure a `cert-file`/`key-file` for
`sensu-backend`, so the agent port is plain `ws://`, not `wss://`, and
`churn_collector_netconf_insecure`/`churn_collector_netconf_ca` have no
effect until that changes. Once real certificates exist, configure
`sensu-backend` for TLS, switch `churn_collector_netconf_backends` to
`wss://`, and set `churn_collector_netconf_insecure: false` with
`churn_collector_netconf_ca` supplied.

The agent does **not** create Sensu checks or discover devices. The role also
provides a Churn ingress manager. After Sensu is restored, set
`churn_collector_ingress_sensu_enabled: true` and use a safe, compatible
manager version that manages the checks through the inventory provider and
Sensu API in the agent's namespace. Follow `INGRESS.md` for manager setup and
namespace safety. The manager defaults to Sensu polling disabled; this mode
does not need Sensu or schedule NETCONF checks. It requires `geant-churn 0.38`
to support `polling_checks: null`; that has not yet been verified against the
published package. Before setting
`churn_collector_netconf_checks_ready: true`, verify the live check definitions
and commands. This flag is an operator attestation, not an automated readiness
check. Configure polling checks as follows:

**Blocker:** Churn 0.36's ingress manager does not generate Nokia NETCONF
checks, although it requires their settings. It also deletes existing Sensu
checks that it does not generate across its namespace, including Nokia
checks. Do not start it against a shared or production namespace until its
check generation and deletion behavior is corrected and tested. An existing
Nokia check alone is not safe from that manager's reconciliation.

| Check | Subscription | Config path | Timing from Puppet |
| --- | --- | --- | --- |
| Juniper NETCONF | `churn-netconf-juniper` | `/etc/churn/juniper-ssh-ingress-config.json` | timeout 180s |
| Nokia NETCONF | `churn-netconf-nokia` | `/etc/churn/nokia-ssh-ingress-config.json` | timeout 180s |
| TNMS alarms | `churn-tnms-alarms` | `/etc/churn/trnbi-ingress-config.json` | interval 30s, timeout 20s |
| TNMS PM | `churn-tnms-pm` | `/etc/churn/tnms-pm-ingress-config.json` | interval 3600s, timeout 1200s, duration `PT12H` |
| BRIAN BAG | `churn-brian-bag` | `/etc/churn/brian-bag-check-config.json` | interval 300s, timeout 120s |

The Juniper and Nokia intervals and target-specific check definitions come
from the ingress manager and inventory, not this agent. Provision the Sensu
backend and account, namespace, checks, inventory, AMQP exchanges and
consumers, device access, TNMS, InfluxDB, DNS and routing separately. Sensu
agent URLs use `ws://` for now (no TLS configured on the backend's agent
port; see above), or `wss://` with either a supplied CA or
`insecure-skip-tls-verify: true` once TLS is added. Puppet disabled SSH
host-key verification for Juniper and Nokia; this port preserves that
behavior and its man-in-the-middle risk. Assess and
restrict network access before deployment. If a trusted CA is supplied, it
must actually trust the backend certificate chain and its hostnames.

## Operator setup

The role defaults keep NETCONF off and all required settings empty:

```yaml
churn_collector_netconf_enabled: false
churn_collector_netconf_checks_ready: false
churn_collector_netconf_image: "artifactory.software.geant.org/geant-swd-docker/churn:0.40"
churn_collector_netconf_backends: []
churn_collector_netconf_name: ""
churn_collector_netconf_namespace: ""
churn_collector_netconf_username: ""
churn_collector_netconf_password: ""
churn_collector_netconf_insecure: true
churn_collector_netconf_ca: ""
churn_collector_netconf_juniper_key: ""
churn_collector_netconf_tnms_key: ""
churn_collector_netconf_settings: {}
```

`inventory/group_vars/churn_collector.yml` already sets
`churn_collector_netconf_backends` to `ws://127.0.0.1:{{ churn_sensu_agent_port }}`
(plain, not `wss://`, since the backend has no TLS cert configured; see
above), `churn_collector_netconf_namespace` and `churn_collector_netconf_name` to
point at the co-located `churn_sensu` backend; it has no exclusive-namespace
enforcement yet, so create the `churn-ingress` namespace there before
pointing any check-writing tooling at it. Using `127.0.0.1` (rather than the
host's public address) means no `firewall/ports.yml` entry is needed for the
agent port: loopback traffic is always allowed, and this also avoids
depending on `churn_sensu_agent_bind_address` being reachable from outside
the host. If `churn_sensu` ever moves to a dedicated VM, this backend URL
must change to that host's address, and a firewall entry will be needed for
the agent port on the new host (see `roles/churn_sensu/README.md`).

After restoring Sensu, verifying the manager and its checks, and supplying the
settings below, set `churn_collector_netconf_enabled: true` and
`churn_collector_netconf_checks_ready: true`. Run the shared Docker role before
the collector role. Set the agent name to a unique Sensu entity name; Puppet
used the host's short hostname.

Use the full pinned image reference and a list of backend URLs such as
`wss://sensu.example.org:8081` (no credentials or path). Store the actual
endpoints, account names, passwords, CA and private keys in an encrypted
`inventory/host_vars/<host>/vault.yml`, using `ansible-vault create` or
`ansible-vault edit`. All secret defaults above are empty. Never copy Hiera
values or decrypted EYAML into this public repository. The settings mapping,
also stored in Vault, has this shape (placeholders are not usable values):

```yaml
churn_collector_netconf_settings:
  sentry:
    dsn: "<sentry-dsn>"
    environment: "<environment>"
  rmq:
    brokers: ["<broker-host>"]
    vhost: "<vhost>"
    username: "<username>"
    password: "<password>"
  inventory:
    base_urls: ["https://inventory.example.org"]
  # nokia: not used by this agent (NETCONF disabled for Nokia; see above).
  # Keep it out of this mapping unless Nokia NETCONF is re-enabled.
  juniper:
    username: "<username>"
  tnms_alarms:
    base_urls: ["https://tnms.example.org"]
    username: "<username>"
    password: "<password>"
  tnms_pm:
    hostname: "<host>"
    username: "<username>"
    port: 22
    pm_file_location: "<remote-path>"
  brian:
    host: "<host>"
    port: 8086
    ssl: true
    username: "<username>"
    password: "<password>"
    database: "<database>"
```

Use the Churn application's broker host format, not the Telegraf AMQP URL
format. The role writes the shared Sentry and RabbitMQ mappings into each of
the four ingress configs; the BAG config uses its own InfluxDB and inventory
settings. `churn_collector_netconf_ca` is the PEM CA bundle, and the two key
variables contain complete private key files. Use YAML block scalars in the
vault to retain their newlines. Puppet's Hiera lookups and configuration
shapes are in `churn/environment.pp`; recover effective values through an
authorized private process and verify them rather than assuming old values
are current. In particular, broker credentials, device credentials, TNMS
settings, inventory URLs, Sentry DSN and BRIAN database credentials are all
needed. The ingress manager also needs its own Sensu API key and other
configuration; none is created here.

The tasks validate required inputs before writing files. Their validation
cannot prove credentials, certificates, image contents or external services
are valid. Generated files contain plaintext secrets, are root-only, and are
mounted read-only. The container runs as root to read them; protect the Docker
daemon, backups and host root access. The compose project is independent of
Telegraf, publishes no host ports, and uses the Puppet 2 GiB `/tmp` tmpfs and
`restart: always`. Config, CA and key changes recreate the agent via a compose
label. The fixed container name `netconf-agent` can conflict with the old
deployment: plan a controlled cutover and stop the old agent first to avoid
duplicate collection. Turning off the role flag does not stop or remove an
existing agent; an operator must run `docker compose -p churn-netconf down`
in the NETCONF directory when retiring it.

Validate syntax and idempotence on a throwaway local target, not a live VM.
Then verify actual check execution, data delivery and backend connectivity
with the appropriate operators; a running container alone is not proof of
collection.
