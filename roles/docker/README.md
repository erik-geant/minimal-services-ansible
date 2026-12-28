# docker

Installs Docker on Ubuntu 24.04 from Docker's own apt repository. It has no variables.

## What it does

- Adds the Docker apt repository and its signing key.
- Installs `docker-ce`, `docker-ce-cli`, `containerd.io` and `docker-compose-plugin`. The newest version in the repository is installed. No version is pinned.
- Writes `/etc/docker/daemon.json` and restarts Docker when that file changes. A restart stops and starts the running containers.
- Starts Docker now and at boot.

The `geant` user is not added to the `docker` group, because that group gives root rights. Use `sudo docker ...`.

## Published ports are open to the internet

Read this before you publish a port.

Docker writes its own network rules. A published port does not pass through `ufw` or other iptables rules on the host. These VMs also have no host firewall. So a published port is reachable from the internet, unless it is bound to a local address.

To make the safe case the default, `daemon.json` binds published ports to `127.0.0.1`.

| You write | Who can reach it |
|---|---|
| `-p 8080:80` or `ports: ["8080:80"]` | Only the VM itself |
| `-p 0.0.0.0:443:443` or `ports: ["0.0.0.0:443:443"]` | Everyone |

Write `0.0.0.0:` only for a port that must be public.

**This default does not cover Docker Swarm.** Docker publishes the ports of a Swarm service on all addresses, whatever `daemon.json` says. A service that runs in Swarm must be checked port by port.

## Logs

Container logs go to the systemd journal. Each line is tagged with the container name and ID.

```bash
sudo journalctl CONTAINER_NAME=<container name>
```
