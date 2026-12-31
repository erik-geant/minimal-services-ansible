# firewall

Drops every incoming connection to a VM, on IPv4 and IPv6, except SSH (22/tcp) from `firewall_ssh_sources` and the ports that `firewall/ports.yml` opens. It covers normal processes and the ports that Docker publishes.

A VM gets the firewall only when its entry in `firewall/ports.yml` says `enforce: true`.

## The mapping

`firewall/ports.yml` lists the open ports of each host. SSH is not in it, because the role opens 22/tcp to whoever `firewall_ssh_sources` lists (by default everyone; the inventory sets it to every VM in the project plus `trusted-subnets`). Each host has these fields.

| Field | What it is |
|---|---|
| `enforce` | `true` puts the firewall on the host at the next run |
| `ports` | The open ports, one entry per port. `[]` when only SSH is open. |

Each entry in `ports` needs all of these fields.

| Field | What it is |
|---|---|
| `service` | A short name: letters, digits, spaces and `().,/_-` |
| `port` | The port on the VM that clients connect to, not the port inside a container |
| `protocol` | `tcp` or `udp` |
| `sources` | Who may connect |
| `reason` | Why the port must be open |

A source is one of these.

| Source | Who may connect |
|---|---|
| `everyone` | The whole internet. It must stand alone. |
| A host name from `inventory/surf.yml` | That VM, from its `ansible_host` and its `surf_ipv6` address |
| A name from `firewall_private_sources` | The addresses that `firewall/vault.yml` gives for that name |
| `unknown` | Nobody. The port stays closed, and each run says so. It must stand alone. |

## Private sources

This repo is public, so an address that is not in the inventory goes into an encrypted file.

1. Add a name to `firewall_private_sources` in `firewall/ports.yml`. The name is public.
2. Open the encrypted file. It uses the same vault password as the other `vault.yml` files, and it is encrypted again when you save it.

   ```bash
   ansible-vault edit firewall/vault.yml
   ```

3. Add the addresses under the same name. Use plain addresses or networks, not host names. If the file still says `firewall_private_addresses: {}`, replace that line.

   ```yaml
   firewall_private_addresses:
     example-office:
       - 192.0.2.0/24
       - 2001:db8::/48
   ```

4. Use the name in `sources` in `firewall/ports.yml`.

Before you commit, check that `firewall/vault.yml` starts with `$ANSIBLE_VAULT`.

## Running it

```bash
ansible-playbook -i inventory/surf.yml site.yml --tags firewall --limit gn-reporting-provider
```

Add `--ask-vault-pass` when the host uses a private source, has a `vault.yml` of its own, or lists a churn processor as a source. Ansible then has to open a `vault.yml` file.

The run checks the whole mapping before it changes any VM. It stops when a host or source does not exist, a field is missing or wrong, or an entry lists SSH (22/tcp). Then it says what it will do with each host. The last lines of the run say which hosts have the firewall, which were skipped and why, and which ports stay closed because nobody has said who needs them.

Hosts are done one at a time. When one fails, the run stops before the next one and there is no report at the end. The error message names the hosts that were not reached.

A run also loads the rules again when somebody changed them on the VM by hand, so the VM always matches the mapping after a run.

## How a mistake cannot lock you out

1. `nft -c` checks the new rules. A bad file is not loaded.
2. A timer on the VM starts. After 60 seconds it restores the previous rules. If there were none, it removes the firewall.
3. The new rules are loaded, and Ansible opens a new SSH connection.
4. If that works, the timer is stopped and the rules are saved for the next boot. If it does not, the timer restores the previous rules and the run fails.

Ansible tests SSH only from the machine it runs on, and only over the address it uses, which is IPv4 in `inventory/surf.yml`. The test therefore proves only that that machine can still get in. Because `firewall_ssh_sources` limits SSH, its list must always include the address that Ansible connects from — or every run fails and rolls back, and only the console of the cloud platform can fix the rules.

On the first load the role tracks connections for 60 seconds before it blocks anything. Without this, a connection that is already open and only receives data would stop.

## What it always allows

- SSH (22/tcp) from the sources in `firewall_ssh_sources`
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
| `/etc/surf-firewall/loaded.txt` | How the loaded rules looked after the last good run. The next run compares with it. |
| `/etc/systemd/system/surf-firewall.service` | Loads the rules before the network starts |

The rules are one nftables table, `inet surf_firewall`. It works before Docker changes the destination of a packet, so `port` is always the port that the client used. The role never touches Docker's rules.

Do not use `/etc/nftables.conf` or `nftables.service` on these VMs. Both delete all rules, including Docker's.

Dropped packets are counted. At most 10 per minute go to the kernel log.

```bash
sudo nft list table inet surf_firewall
sudo journalctl -k --grep surf-firewall
```

## Turning it off

`enforce: false` only stops Ansible from managing the firewall. The rules stay on the VM, also after a reboot, and each run warns about them. To remove them, set `enforce: false` and run this on the VM:

```bash
sudo systemctl disable --now surf-firewall
```

## Variables

| Variable | Default | What it is |
|---|---|---|
| `firewall_mapping_file` | `firewall/ports.yml` | The mapping |
| `firewall_vault_file` | `firewall/vault.yml` | The addresses of the private sources |
| `firewall_ssh_sources` | `[everyone]` | Who may open an SSH connection. The inventory sets it to every VM in the project plus `[trusted-subnets]`. Its list must include the address that Ansible connects from. |
| `firewall_rollback_seconds` | `60` | When the VM restores its previous rules |
| `firewall_connect_seconds` | `25` | How long to try the new SSH connection. Keep it well below the value above. |
| `firewall_tracking_seconds` | `60` | How long to track connections before the first load |

`firewall_dir` is `/etc/surf-firewall`. The systemd unit and the rollback script use the same path, so do not change it alone.
