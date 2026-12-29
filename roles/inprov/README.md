# inprov

Runs the Inventory Provider, Redis and Nginx in Docker on the hosts in the `inventory_provider` group of `inventory/surf.yml`. Nginx serves the provider over HTTP on port 80. Redis and the provider itself have no published ports. The host must be in the `docker` group, so that it gets Docker first.

This role replaces `roles/inprov_stub/` on the host. Keep only one of the two plays in `site.yml`, because both publish port 80.

## What it does

- Checks that `inprov_image` and `inprov_config` are set, and that `inprov_config` points at the Redis container (`redis`, port `6379`). It stops before it changes the VM when something is missing.
- If the VM still has the old stub folder `/var/opt/inprov-stub/docker-compose.yml`, stops that stack with `docker compose down` and removes the folder. The stub's container published port 80, so this must happen before Nginx starts.
- Writes `/var/opt/inprov`:
  - `docker-compose.yml`: Redis, `inventory-provider` and Nginx
  - `inventory-provider/config.json`: the provider config, written from `inprov_config`
  - `inventory-provider/logging.json`: console logging only, so the provider does not try to open `/dev/log` inside the container
  - `nginx/default.conf`: proxies port 80 to `inventory-provider:8000`
- Copies `inprov_redis_dump_file` to `redis/dump.rdb` when that variable is set and the VM has no dump yet. The role does not overwrite a dump that is already there, because Redis changes it while it runs.
- Starts the stack with `docker compose up -d --wait` and waits until all three containers are healthy. The containers are recreated when the compose file changes, and they start again at boot.

The provider and Redis are on a `backend` Docker network with no route to the internet. Nginx and the provider are on the `frontend` network. Only Nginx publishes a port.

## Updating the provider config

Edit `inprov_config` in `inventory/host_vars/inprov/vault.yml` and run the playbook again. The provider container restarts and loads the new config. Its logging settings are in `files/logging.json` of the role.

## Redis data

The VM folder `/var/opt/inprov/redis` is mounted at `/data` in the Redis container. The folder and `dump.rdb` belong to the `redis` user of the pinned Redis image (`999:1000`, set in `inprov_redis_uid` and `inprov_redis_gid`).

To restore an existing database on a new VM, set `inprov_redis_dump_file` to the path of `dump.rdb` on the machine that runs Ansible, and run the playbook. To replace the data later, stop the stack, replace `dump.rdb` on the VM and start the stack again. The role skips the copy when the file already exists.

## HTTP only

The provider is served over cleartext HTTP. There is no TLS and no certificate. The churn processors connect to port 80.

`firewall/ports.yml` says who may connect. It already opens 80/tcp on `inprov` to the SURF VMs, which covers the churn processors. `roles/docker/README.md` explains how Docker publishes ports.

## Secrets

These variables are secrets. They are empty in `defaults/main.yml`. Put the real values into `inventory/host_vars/inprov/vault.yml` and encrypt it. The top-level `README.md` has the steps.

- `inprov_image`: the full Docker image reference of the Inventory Provider, including the Artifactory registry, repository, image name and tag. The image is `amd64` only, and anonymous pull works. The registry URL is internal, so keep it encrypted.
- `inprov_config`: the full contents of the provider's `config.json`, as a mapping. It holds API keys, passwords and internal host names. Set `redis.hostname` to `redis` and `redis.port` to `6379` so the provider uses its own Redis container. The role writes the mapping back out as JSON.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `inprov_image` | `""` | Provider image reference |
| `inprov_redis_image` | `redis:8.12.2-alpine` | Redis image |
| `inprov_nginx_image` | `nginx:1.28.3` | Nginx image |
| `inprov_dir` | `/var/opt/inprov` | Folder for the compose file and the configs |
| `inprov_old_stub_dir` | `/var/opt/inprov-stub` | Folder of the old stub, stopped and removed once |
| `inprov_bind_address` | `0.0.0.0` | Address Nginx is published on |
| `inprov_http_port` | `80` | HTTP port on the VM |
| `inprov_redis_uid` | `"999"` | User id of the Redis user in the image |
| `inprov_redis_gid` | `"1000"` | Group id of the Redis user in the image |
| `inprov_redis_dump_file` | `""` | Optional path on the controller to an initial `dump.rdb` |
| `inprov_config` | `{}` | Provider config mapping |
