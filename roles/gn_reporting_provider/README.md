# gn_reporting_provider

Serves one JSON file at `/scid/current` with a stock nginx container on `gn-reporting-provider`. No image is built; the role only writes a compose file, an nginx config and the JSON, and starts the container. The host is in the `docker` group of `inventory/surf.yml`, so that it gets Docker first.

## What it does

- Writes `/var/opt/gn-reporting-provider`: the compose file, the nginx config and `www/scid-current.json`, a copy of the file in `files/` of the role.
- Starts the container with `docker compose up -d --wait` and waits until it is healthy. The container is recreated when the compose file changes, and starts again at boot.
- A request to `/scid/current` gets the contents of `scid-current.json` with `Content-Type: application/json`. Every other path gets a 404.

## Reboots

The container starts again at boot, without a systemd unit. The `docker` role enables the Docker daemon at boot, and the compose file sets `restart: unless-stopped`, so Docker starts the container when the daemon starts. An explicit `docker compose stop` keeps it down, also across a reboot.

## Updating the JSON

Replace `files/scid-current.json` in the role and run the playbook against the host again. The `www` folder is mounted into the container, so nginx serves the new content right away, with no restart.

## Port 80 is public

The provider must be reachable from other machines, so port 80 is published on all addresses. `firewall/ports.yml` opens it to everyone, so anyone who can reach the VM can read the SCID file. There is no authentication and no TLS. `roles/docker/README.md` explains how Docker publishes ports.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `gn_reporting_provider_image` | `nginx:1.28.3` | The Docker image, a pinned stock nginx |
| `gn_reporting_provider_dir` | `/var/opt/gn-reporting-provider` | Folder for the compose file, the config and the JSON |
| `gn_reporting_provider_http_port` | `80` | The port on the VM |

The role has no secrets.
