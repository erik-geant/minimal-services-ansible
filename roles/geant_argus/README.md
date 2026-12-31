# geant_argus

Runs GEANT Argus, the NOC alarms GUI, in Docker on the hosts in the `geant_argus` group of `inventory/surf.yml`. It replaces the old Puppet alarms UI hosts (module `noc_alarms_ui`). The host must be in the `docker` group, so that it gets Docker first.

## How it works

The dashboard correlator on the noc-alarms hosts writes alarms to its Galera alarms DB and publishes a notification for each change to RabbitMQ. On this VM:

1. `argus-notifier` reads the notifications from the quorum queue `dashboard.notifiers.argus` and creates or updates one Argus incident per alarm. It also syncs all alarms from the alarms DB into Argus every 1 to 15 minutes, so a new, empty Argus database fills with the current alarms by itself.
2. `argus` is the GUI. A user's comment, ticket, clear or close goes to `dashboard-api`, which writes it back into the alarms DB.
3. `alarmsdb` is HAProxy. It balances the alarms DB connections of the notifier and the API across the Galera nodes, like the old `lb.pp`.
4. `nginx` publishes the GUI on port 80.
5. `postgres` is the Argus database. It is new and dedicated to this VM.
6. `status-stub` answers the status widget's health request with a fixed warning. It replaces the external health service, which is no longer reachable.

The notifier is a single active consumer. If another `argus-notifier` uses the same queue, this one waits and never syncs. It starts its first sync when the first message arrives. The noc-alarms pipeline passes heartbeat messages to the notifier, so this normally takes seconds.

## What it does

- Checks the secrets and settings, and that every user has a password. It stops before it changes the VM when one is missing.
- Writes `/var/opt/geant-argus`:
  - `image/`: `Dockerfile`, `surf_settings.py` and `ensure_users.py`
  - `config/argus.env`: the Argus environment, with secrets (root only)
  - `config/config.json`: the geant-argus app config
  - `config/users.json`: the local users and passwords, readable only by the app user of the image
  - `haproxy/haproxy.cfg` and `nginx/default.conf`
  - `status/nginx.conf` and `status/www/health.json`: the fixed response of the status widget
  - `docker-compose.yml`: with passwords (root only)
- Builds the app image `geant-argus-local:<versions>` on the VM when it is missing or a file in `image/` changed. The build takes a few minutes. It needs Docker Hub, PyPI and the GEANT package index.
- Starts Postgres, runs the Django migrations, and creates or updates the users.
- Starts the stack with `docker compose up -d --wait`. The containers are recreated when the compose file, the environment or the image changes. They start again at boot, because of restart policy `unless-stopped`.

Postgres and the dashboard alarms API are on the `backend` network, which has no route out. Argus reaches the status stub over the `status` network, which is also internal. Only Nginx publishes a port.

## The app image

There is no published image. `files/Dockerfile` installs the same packages that the old Puppet setup put in one virtualenv: `geant_argus`, `argus-server` and `dashboard` (for `argus-notifier` and the alarms API). The versions are the Puppet production pins. It uses Python 3.11, because `dashboard` needs Python older than 3.12. Python 3.10, which Puppet used, has reached its end of life.

`surf_settings.py` loads the geant-argus production settings and adds this VM's names to `ALLOWED_HOSTS`. The production settings only allow names under `.geant.org`. Whitenoise serves the static files from the image.

To move to a new version, change the version variables and run the playbook. The image tag changes, so the role builds the new image and recreates the containers. Then the migrations run.

## Users

OIDC is off. There is no identity provider for this VM. The role creates local users from `geant_argus_users`, with the passwords in `geant_argus_passwords`. On every run it sets the password, groups and superuser flag of each listed user. It leaves other users alone.

| User | Groups | What it may do |
|---|---|---|
| `viewer` | viewers | Look only |
| `servicedesk` | servicedesk | Ack, clear, close, tickets, comments, blacklists, filters |
| `noc` | noc, admin | Everything, also the Django admin. For the OC engineers. |
| `admin` | admin | Everything, also the Django admin. For the service team only. |
| `correlator` | none | API account of the notifier. Owns the source system `correlator`. |

geant-argus gives write rights to the groups `admin`, `noc` and `servicedesk` (`geant_argus.auth`). Every other user may only look. The `correlator` password is the old Hiera `argus_api_password`. So the noc-alarms correlator can use this Argus for blacklists with only a host name change.

To change a password, edit `geant_argus_passwords` in the vault and run the playbook.

## HTTP only

The GUI is served over cleartext HTTP on port 80. There is no certificate for this VM. Users log in with shared passwords, so only the networks of the private source `argus-users` in `firewall/ports.yml` may connect.

Argus accepts the names in `geant_argus_hostnames`. By default these are the IPv4 and IPv6 address of the VM. Add a DNS name there when the VM gets one.

Argus also accepts `localhost`, so an SSH tunnel on any local port works:

```bash
ssh -L 8888:127.0.0.1:80 geant@<VM address>
```

Then open `http://localhost:8888/`. Nginx passes the port on to Argus, because Django's CSRF check compares the host and port with the browser's `Origin` header.

## Network access to the noc-alarms hosts

The notifier and HAProxy connect out to the noc-alarms hosts:

- RabbitMQ, 5672/tcp, on the hosts in `geant_argus_rmq.hostnames`
- Galera, 3306/tcp, on the nodes in `geant_argus_alarmsdb.nodes`

The Puppet firewall of those hosts must let this VM in. This repo does not manage that. Without it, Argus starts but shows no alarms, the notifier logs connection errors, and saving a comment or ticket fails.

The status widget calls the Inventory Provider on the SURF VM `inprov` and the local status stub. Set `geant_argus_status_checker_health_url` to `http://status-stub/health`. The name resolves only inside the Compose stack.

## Status stub

The external health service used by the old setup is gone. Argus shows a 500 error when its status request fails, so the stack includes a small nginx container with a fixed response. It serves only `/health` on the internal `status` network. It has no published port, so no firewall rule is needed.

The response marks all four services as `warning` with the message `Status checks not connected`. It does not check the services themselves. The zero timestamp makes “Trap last correlated” show `?`. Change the message in `files/status-health.json` and run the playbook. The folder is mounted into the container, so the new response is served without a restart.

The Inventory Provider calls are real. If `inprov` is unreachable, the widget can still show an error for its version and update status.

## What it does not do

- It does not check the health of the dashboard services. The status widget always shows the fixed warning from the stub.
- It does not copy data from the old Argus database. Blacklists, filters, acks and user preferences start empty.
- It does not send email. There is no mail server, so Argus notifications and the expired blacklists report are off.
- It does not run the old `clearsessions` cron job.
- It does not send errors to Sentry.

## Logs

```bash
sudo journalctl CONTAINER_NAME=geant-argus-notifier
sudo journalctl CONTAINER_NAME=geant-argus-web
```

The other containers are `geant-argus-dashboard-api`, `geant-argus-alarmsdb`, `geant-argus-nginx`, `geant-argus-postgres` and `geant-argus-status`.

## Secrets

These variables are secrets or internal settings. They are empty in `defaults/main.yml`. Put the real values into `inventory/host_vars/<host>/vault.yml` and encrypt it. The top-level `README.md` has the steps.

| Variable | Old Hiera key | What it is |
|---|---|---|
| `geant_argus_pypi_index` | `geant_pypi_repo` | Package index with `geant_argus` and `dashboard` |
| `geant_argus_secret_key` | (new) | Django `SECRET_KEY` |
| `geant_argus_postgres_password` | (new) | Password of the Postgres user `argus` |
| `geant_argus_passwords` | `argus_api_password` for `correlator`, the rest new | Mapping of user name to password |
| `geant_argus_rmq` | `rmq` | `hostnames`, `username`, `password`, `vhost`, `queue` |
| `geant_argus_alarmsdb` | `mysql`, `galera_cluster_nodes` | `name`, `username`, `password`, and `nodes` with `name`, `address` (IPv4), `port` |
| `geant_argus_ticket_url_base` | `tts_otrs_ticket_ref_url` | Ticket link prefix |
| `geant_argus_short_lived_alarms_url` | `short_lived_alarms_url` | Link to the short-lived alarms page |
| `geant_argus_status_checker_health_url` | `argus_status_checker.health` | URL of the local status stub, `http://status-stub/health` |
| `geant_argus_neurons_url_base` | `neurons_url_base` | Optional. Neurons ticket lookup. |
| `geant_argus_neurons_api_key` | `neurons_api_key` | Optional. Neurons API key. |

## Variables

| Variable | Default | What it is |
|---|---|---|
| `geant_argus_dir` | `/var/opt/geant-argus` | Folder for the compose file, configs and image files |
| `geant_argus_version` | `"0.43"` | `geant_argus` package version |
| `geant_argus_server_version` | `"2.0.0"` | `argus-server` package version |
| `geant_argus_dashboard_version` | `"0.257"` | `dashboard` package version |
| `geant_argus_image` | `geant-argus-local:<versions>` | Tag of the image built on the VM |
| `geant_argus_uid` | `"10001"` | User and group id of the app user in the image |
| `geant_argus_postgres_image` | `postgres:17.12-bookworm` | Postgres image |
| `geant_argus_haproxy_image` | `haproxy:3.2.31` | HAProxy image |
| `geant_argus_nginx_image` | `nginx:1.28.3` | Nginx image |
| `geant_argus_bind_address` | `0.0.0.0` | Address Nginx is published on |
| `geant_argus_http_port` | `80` | HTTP port on the VM |
| `geant_argus_hostnames` | VM IPv4 and IPv6 | Host names that Argus accepts |
| `geant_argus_frontend_url` | `http://<VM IPv4>` | Argus' own URL |
| `geant_argus_status_checker_inprov_url` | `http://<inprov IPv4>` | Inventory Provider for the status widget |
| `geant_argus_users` | five users, see above | Local users, their groups and rights |
| `geant_argus_alarmsdb_check_user` | `haproxy` | Galera user for the HAProxy health check |
| `geant_argus_default_from_email` | `noreply@geant.org` | Sender address in the app config |
