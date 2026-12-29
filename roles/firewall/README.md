# firewall

Drops every incoming connection to a VM, on IPv4 and IPv6, except the ports that `firewall/ports.yml` opens. It covers normal processes and the ports that Docker publishes.

A VM gets the firewall only when its entry in `firewall/ports.yml` says `enforce: true`.

## The mapping

`firewall/ports.yml` is the only source of the rules. Each host has these fields.

| Field | What it is |
|---|---|
| `enforce` | `true` puts the firewall on the host at the next run |
| `confirmed` | `true` when the owner says that the list of ports is complete |
| `ports` | The open ports, one entry per port |

Each entry in `ports` needs all of these fields.

| Field | What it is |
|---|---|
| `service` | A short name: letters, digits, spaces and `().,/_-` |
| `team` | The team that owns the service. Never the name of a person. Leave it empty until you know it. |
| `port` | The port on the VM that clients connect to, not the port inside a container |
| `protocol` | `tcp` or `udp` |
| `sources` | Who may connect |
| `reason` | Why the port must be open |
| `confirmed` | `true` when the owner says that this entry is right |

A source is one of these.

| Source | Who may connect |
|---|---|
| `everyone` | The whole internet. It must stand alone. |
| A host name from `inventory/surf.yml` | That VM, from its `ansible_host` and its `surf_ipv6` address |
| A name from `firewall_private_sources` | The addresses that `firewall/vault.yml` gives for that name |
| `unknown` | Nobody. The port stays closed, and each run says so. It must stand alone. |

`enforce` does not wait for the owner. A host can have the firewall while entries are still unconfirmed. Each run then prints a warning.

## Private sources

This repo is public, so an address that is not in the inventory goes into an encrypted file.

1. Add a name to `firewall_private_sources` in `firewall/ports.yml`. The name is public.
2. Put the addresses into `firewall/vault.yml`. Use plain addresses or networks, not host names.

   ```yaml
   firewall_private_addresses:
     example-office:
       - 192.0.2.0/24
       - 2001:db8::/48
   ```

3. Encrypt the file with `ansible-vault encrypt firewall/vault.yml` before you commit it. It uses the same vault password as the other `vault.yml` files.

## Running it

```bash
ansible-playbook -i inventory/surf.yml site.yml --tags firewall --limit gn-reporting-provider
```

Add `--ask-vault-pass` when the host uses a private source, has a `vault.yml` of its own, or lists a churn processor as a source. Ansible then has to open a `vault.yml` file.

The run checks the whole mapping before it changes any VM. It stops when a host or source does not exist, a field is missing or wrong, or a host has no open entry for SSH. The last lines of the run say which hosts have the firewall, which were skipped and why, and what is not confirmed.

Hosts are done one at a time. When one fails, the run stops before the next one.

## How a mistake cannot lock you out

1. `nft -c` checks the new rules. A bad file is not loaded.
2. A timer on the VM starts. After 60 seconds it restores the previous rules. If there were none, it removes the firewall.
3. The new rules are loaded, and Ansible opens a new SSH connection.
4. If that works, the timer is stopped and the rules are saved for the next boot. If it does not, the timer restores the previous rules and the run fails.

Ansible tests SSH only over the address it uses, which is IPv4 in `inventory/surf.yml`.

On the first load the role tracks connections for 60 seconds before it blocks anything. Without this, a connection that is already open and only receives data would stop.

## What it always allows

- traffic from the VM itself and from its containers (interfaces `lo`, `docker*` and `br-*`)
- replies to connections that the VM or a container opened
- ping, and the ICMP and ICMPv6 messages that IP needs
- DHCPv6 replies from the local network

A Docker network with its own bridge name that does not start with `br-` or `docker` is not covered. Its containers lose their outgoing connections.

Outgoing traffic is not filtered.

## What is on the VM

| Path | What it is |
|---|---|
| `/etc/surf-firewall/rules.nft` | The rules that load at boot |
| `/etc/systemd/system/surf-firewall.service` | Loads the rules before the network starts |

The rules are one nftables table, `inet surf_firewall`. It works before Docker changes the destination of a packet, so `port` is always the port that the client used. The role never touches Docker's rules.

Do not use `/etc/nftables.conf` or `nftables.service` on these VMs. Both delete all rules, including Docker's.

Dropped packets are counted. At most 10 per minute go to the kernel log.

```bash
sudo nft list table inet surf_firewall
sudo journalctl -k --grep surf-firewall
```

## Turning it off

`enforce: false` only stops Ansible from managing the firewall. The rules stay on the VM. To remove them, set `enforce: false` and run this on the VM:

```bash
sudo systemctl disable --now surf-firewall
```

## Variables

| Variable | Default | What it is |
|---|---|---|
| `firewall_mapping_file` | `firewall/ports.yml` | The mapping |
| `firewall_vault_file` | `firewall/vault.yml` | The addresses of the private sources |
| `firewall_rollback_seconds` | `60` | When the VM restores its previous rules |
| `firewall_connect_seconds` | `25` | How long to try the new SSH connection. Keep it well below the value above. |
| `firewall_tracking_seconds` | `60` | How long to track connections before the first load |

`firewall_dir` is `/etc/surf-firewall`. The systemd unit and the rollback script use the same path, so do not change it alone.
