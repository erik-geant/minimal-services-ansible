# docker

Installs Docker on Ubuntu 24.04 from Docker's own apt repository.

`site.yml` applies this role only to the hosts in the `docker` group of `inventory/surf.yml`. To give a host Docker, add it to that group.

## What it does

- Adds the Docker apt repository and its signing key.
- Installs `docker-ce` and `docker-ce-cli` at the version in `docker_version`. It puts both on hold, so `apt upgrade` does not move them.
- Installs `containerd.io` and `docker-compose-plugin`. These two are not pinned.
- Writes `/etc/docker/daemon.json`.
- Restarts Docker when the Docker version or `daemon.json` changes. A restart stops and starts the running containers.
- Starts Docker now and at boot.

The `geant` user is not added to the `docker` group, because that group gives root rights. Use `sudo docker ...`.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `docker_version` | `5:29.10.2-1~ubuntu.24.04~noble` | The Docker version to install, as the full apt version string |

To move to a newer version, change `docker_version` in `defaults/main.yml` and run the playbook. This lists the versions that exist:

```bash
apt-cache madison docker-ce
```

The role does not go back to an older version. If `docker_version` is older than the installed version, the run stops with an error and changes nothing.

## Published ports and the firewall

Read this before you publish a port.

Docker writes its own network rules. A published port does not pass through `ufw` or the `INPUT` chain. The `firewall` role does cover published ports, but only on a VM that has `enforce: true` in `firewall/ports.yml`. On a VM without it, a published port is reachable from the internet, unless it is bound to a local address.

To make the safe case the default, `daemon.json` binds published ports to `127.0.0.1`.

| You write | Who can reach it |
|---|---|
| `-p 8080:80` or `ports: ["8080:80"]` | Only the VM itself |
| `-p 0.0.0.0:443:443` or `ports: ["0.0.0.0:443:443"]` | With the firewall: the sources in `firewall/ports.yml`. Without it: everyone. |

Write `0.0.0.0:` only for a port that other machines must reach, and add that port to `firewall/ports.yml`.

**This default does not cover Docker Swarm.** Docker publishes the ports of a Swarm service on all addresses, whatever `daemon.json` says. The firewall covers these ports too. On a VM without it, a service that runs in Swarm must be checked port by port.

## Logs

Container logs go to the systemd journal. Each line is tagged with the container name and ID.

```bash
sudo journalctl CONTAINER_NAME=<container name>
```
