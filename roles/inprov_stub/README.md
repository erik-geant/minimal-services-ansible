# inprov_stub

Emulates the inventory provider API for the churn processors: a stock nginx
container on `inprov` that serves three hard-coded JSON files. No image is
built; the role only writes a compose file, an nginx config and the JSON, and
starts the container. The host is in the `docker` group of
`inventory/surf.yml`, so that it gets Docker first.

The churn processors talk to the real inventory provider over HTTPS. This
stub serves plain HTTP instead: a VM with no DNS name cannot get a
certificate that the processors would accept, so `churn_processor_inventory_provider_urls`
and `firewall/ports.yml` point at HTTP.

## What it does

- Writes `/var/opt/inprov-stub`: the compose file, the nginx config and the
  served files in `www/`.
- Starts the container with `docker compose up -d --wait` and waits until it
  is healthy. The container is recreated when the compose file changes, and
  starts again at boot.
- Serves exactly three paths. Every other path gets a 404:

| Path | Served from | Data comes from |
|---|---|---|
| `/poller/interfaces` | `files/poller-interfaces.json` | A snapshot of the real `/poller/interfaces` response |
| `/poller/gws/direct` | Rendered from `inprov_stub_gws_direct` + `inprov_stub_snmp_secrets` | The `gws-direct` key of the production hieradata |
| `/poller/gws/indirect` | `files/poller-gws-indirect.json` | A copy of the `gws_indirect.json` integration-test data, with `ip_filter: null` added to each record |

Query strings are ignored: nginx matches on the path alone, so
`/poller/interfaces?no-lab=1` and `/poller/gws/indirect?vendor=1&ip_filter=1`
get the same file as the bare path. There is nothing to filter away: the
production config has no lab routers, and the stub's gws-indirect records
have no filters. The real provider also drops non-operational services; the
stub serves every record it has, including one `non-monitored` one.

## Reboots

The container starts again at boot, without a systemd unit. The `docker`
role enables the Docker daemon at boot, and the compose file sets
`restart: unless-stopped`, so Docker starts the container when the daemon
starts. An explicit `docker compose stop` keeps it down, also across a
reboot.

## Updating the data

- `/poller/interfaces`: replace `files/poller-interfaces.json` in the role
  and run the playbook against the host again. The `www` folder is mounted
  into the container, so nginx serves the new content right away, with no
  restart.
- `/poller/gws/indirect`: replace `files/poller-gws-indirect.json`. Every
  record needs an `ip_filter` key, because the churn processors validate the
  response against a schema that requires it; use `null` for a record
  without a filter.
- `/poller/gws/direct`: edit `inprov_stub_gws_direct` in
  `defaults/main.yml` and run the playbook again. The list keeps the shape
  of the hieradata key it came from, but without credentials.

## SNMP credentials in the vault

The `/poller/gws/direct` response contains real SNMP communities and v3
passwords, so they are not in this public repo unencrypted. They live in
`inventory/group_vars/inventory_provider/vault.yml` under `inprov_stub_snmp_secrets`,
keyed by hostname:

```yaml
inprov_stub_snmp_secrets:
  "uran-ap1-geant.kie.ua.geant.net":
    community: ...
  "195.111.97.110":
    sec_name: ...
    auth:
      protocol: SHA
      password: ...
    priv:
      protocol: AES
      password: ...
```

An SNMP v2 host has a `community`, an SNMP v3 host has a `sec_name` and
usually `auth` and `priv`. Every hostname in `inprov_stub_gws_direct` needs
an entry; the role stops with a clear message when one is missing. To edit
the secrets:

```bash
ansible-vault edit --vault-password-file vault-password-ignored.txt inventory/group_vars/inventory_provider/vault.yml
```

The rendered `www/poller-gws-direct.json` on the VM contains those
credentials. Keep the port closed to everyone else: `firewall/ports.yml`
opens it to the two churn processors only.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `inprov_stub_image` | `nginx:1.28.3` | The Docker image, a pinned stock nginx |
| `inprov_stub_dir` | `/var/opt/inprov-stub` | Folder for the compose file, the config and the JSON |
| `inprov_stub_http_port` | `80` | The port on the VM |
| `inprov_stub_compose` | (object) | The compose file, rendered to YAML from this object |
| `inprov_stub_gws_direct` | (list) | The gws-direct polling config, without credentials |

`inprov_stub_snmp_secrets` has no default. It comes from the vault.
