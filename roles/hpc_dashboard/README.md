# hpc_dashboard

Runs the HPC dashboard app (`geant-hpc-dashboard`) and its MySQL database in Docker, on the host in the `hpc_dashboard` group. The host must be in the `docker` group of `inventory/surf.yml`, so that it gets Docker first.

## What it does

- Checks that the app version, image repository, OTOBO/OIDC settings and all Vault secrets are set. It stops before it changes the VM when one is missing.
- Writes `/var/opt/hpc-dashboard/settings.json` and `docker-compose.yml` (root-only, `0600`, since both hold passwords).
- Starts a MySQL container (`hpc-dashboard-db`) and the app container (`hpc-dashboard-web`) with `docker compose up -d --wait`. The app waits for MySQL to report healthy before it starts. Both containers restart on their own at boot, same as the other Docker-based roles in this repo - no systemd wrapper is used.
- Optionally imports a one-time topology seed (see below).
- Optionally creates/updates one local admin GUI user (see below).

The MySQL data is in the Docker volume `hpc-dashboard_hpc-dashboard-mysql-data`. It stays when the container is recreated.

## No TLS yet

There is no real certificate available for this host (same situation as `roles/churn_sensu`). The app container is published directly on port 80 over plain HTTP - there is no nginx/TLS layer in front of it. Revisit this once a certificate is available.

This matters for GUI/admin access in particular: logins (both local and OIDC) and session cookies travel in clear text until TLS is added. `firewall/ports.yml` currently opens this port to `everyone` so the GUI can be reached from the web.

## Database

The app only ships a `PyMySQL` driver (no Postgres driver), so it needs MySQL. This role runs one MySQL container per host, created from `MYSQL_DATABASE`/`MYSQL_USER`/`MYSQL_PASSWORD` on first start - there is no separate database role, since nothing else uses it.

## Local admin user (works without OIDC)

Set `vault_hpc_dashboard_admin_password` to create/update a local GUI user named `hpc_dashboard_admin_username` (default `admin`). Local users always get the app's `service_manager` role - full admin, including the `/admin/users` page where API tokens, local users and OIDC role grants are all managed from the GUI. Leave the vault variable empty (`""`) to skip this.

The password is bcrypt-hashed on the **Ansible control machine** (via the `password_hash('bcrypt')` filter, which needs `passlib`+`bcrypt` installed there - see `requirements.txt`) and written directly into the `local_users` table, the same direct-database approach used for the one-time API token below (the app has no bootstrap endpoint for either). Re-running updates the password if it changed, and reactivates the account if it was disabled.

## Topology import

`hpc_dashboard_topology_seed_file` points at a JSON export of NRENs/sites/connections, shaped like the app's own `/topology/tree` response:

```json
[{"id": 1, "name": "FCCN", "country": "Portugal", "asn": 1930,
  "sites": [{"name": "FCT NOVA", "comment": null, "sid": "ES-00001",
    "connections": [{"link_hostname": "gt61", "interface_name": "...",
      "icmp_nren": "...", "icmp_poi": "...", "ipv4_remote_peer": "...", "..." : "..."}]}]}]
```

This kind of export usually contains real internal NREN hostnames and IP addresses. By default this points at `roles/hpc_dashboard/files/topology-seed.json`, which must be **ansible-vault encrypted** before it is ever committed - see `roles/hpc_dashboard/files/README.md` for the exact steps. The import is skipped automatically while that file is absent. Running the playbook then needs `--ask-vault-pass` (or a vault password file) to decrypt it.

To import from a file outside the repo instead (so nothing about it ever touches git), pass:

```bash
ansible-playbook -i inventory/surf.yml site.yml --limit hpc-dashboard \
  -e hpc_dashboard_topology_seed_file=/path/outside/this/repo/topology-export.json
```

It creates a one-time read-write API token directly in the app's database (there is no bootstrap endpoint for the first token), then calls the app's own REST API (`POST /api/v1/nrens`, `/sites`, `/connections`) to create each record. It is safe to re-run: a 409 conflict means the record already exists and is left alone. Site names are assumed unique across the whole deployment, matching the source export - revisit if two NRENs ever share a site name.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `hpc_dashboard_data_dir` | `/var/opt/hpc-dashboard` | Folder for the compose file and settings |
| `hpc_dashboard_version` | `"0.19"` | App image tag, pinned to match Puppet (`manifests/service.pp` in the hpc_dashboard repo). Note the app repo's own `pyproject.toml`/`Changelog.md` is already at `0.35` - revisit this pin if `0.19` turns out to be too old to run |
| `hpc_dashboard_image_repository` | `""` | App image repository |
| `hpc_dashboard_bind_address` | `0.0.0.0` | Address the app port is published on |
| `hpc_dashboard_http_port` | `80` | Port on the VM (plain HTTP, see above) |
| `hpc_dashboard_internal_port` | `9900` | Port the app listens on inside the container |
| `hpc_dashboard_mysql_image` | `mysql:8.4` | MySQL image |
| `hpc_dashboard_mysql_db` | `hpc_dashboard` | App database name |
| `hpc_dashboard_mysql_user` | `hpc_dashboard` | App database user |
| `hpc_dashboard_topology_seed_file` | `roles/hpc_dashboard/files/topology-seed.json` | Path to a one-time topology import; skipped while the file is absent |
| `hpc_dashboard_admin_username` | `"admin"` | Local GUI admin username; created only when the vault password below is set |

Vault secrets (`inventory/host_vars/hpc-dashboard/vault.yml`): `vault_hpc_dashboard_mysql_password`, `vault_hpc_dashboard_otobo_username`, `vault_hpc_dashboard_otobo_password`, `vault_hpc_dashboard_otobo_url`, `vault_hpc_dashboard_otobo_ticket_url`, `vault_hpc_dashboard_oidc_discovery_url`, `vault_hpc_dashboard_oidc_client_id`, `vault_hpc_dashboard_oidc_client_secret`, `vault_hpc_dashboard_session_secret_key`, `vault_hpc_dashboard_import_api_token` (only needed when running the topology import), and `vault_hpc_dashboard_admin_password` (only needed to create the local admin user).

`inventory/group_vars/hpc_dashboard.yml` sets the app version and image repository for `hpc-dashboard`. The OTOBO/OIDC URLs and client ID are treated as sensitive too (they are endpoint/tenant details, not public), so they live in `vault.yml` instead of `group_vars`, unlike some other per-service config in this repo.
