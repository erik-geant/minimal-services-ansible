# AGENTS.md

## What this repo is

Ansible setup for the SURF VMs. They run Ubuntu 24.04 from the Proxmox template `ubuntu2404-small`. Each service on them gets one Ansible role. Ansible logs in as `geant` and uses sudo.

The repo is public on GitHub. `main` has no branch protection, so a push to `main` goes live without review.

## Layout

```
inventory/surf.yml              the VMs, their IPv4 and IPv6 addresses, how to connect, and the `docker` group
inventory/group_vars/surf.yml   SSH public keys that may log in (surf_authorized_keys)
inventory/group_vars/<group>.yml  settings for the service on that group
site.yml                        base setup and firewall for every VM, Docker on the `docker` group, then one play per service
provision-authorized-keys.yml   writes the SSH keys to the VMs
firewall/ports.yml              which ports are open on which VM, and for whom
roles/common/                   base setup: security updates, UTC, chrony, key-only SSH
roles/firewall/                 host firewall, made from firewall/ports.yml
roles/docker/                   Docker from Docker's apt repository
roles/authorized_keys/          checks the key list, writes authorized_keys for geant
roles/churn_processor/          churn processors (no Docker)
roles/influxdb/                 InfluxDB 1.x in Docker
roles/clickhouse/               ClickHouse in Docker
roles/idp/                      SimpleSAMLphp identity provider on Apache
roles/<service>/                one role per service
requirements.txt                ansible-core and ansible-lint, pinned
requirements.yml                Galaxy collections, pinned
.ansible-lint-ignore            lint findings that are accepted, each with its reason
```

## Commands

```bash
pip install -r requirements.txt
ansible-galaxy collection install -r requirements.yml
ansible-playbook -i inventory/surf.yml --syntax-check site.yml provision-authorized-keys.yml
ansible-lint
ansible-inventory -i inventory/surf.yml --list
```

The last command only reads files. It must show `surf_authorized_keys` for every host.

## Conventions

- Keep it small. Add a file, a variable or a tool only when a service needs it now. No Molecule, CI pipeline, wrapper script or generic framework.
- Use only modules from `ansible.builtin` when they can do the job. If a Galaxy collection is needed, pin its version in `requirements.yml`.
- A role has `tasks/main.yml`, a `README.md`, and `handlers/`, `files/`, `templates/` and `defaults/` only when it uses them. `roles/common/` is the shape to copy.
- Role folder names use `_`. Variable names start with the role name.
- Every task has a name that says what it does in plain words.
- Every role is idempotent. A second run reports `changed=0`.
- Write for a developer who knows a little Ansible. Short sentences, no buzzwords.
- `--check` works only on a VM that has had one real run of `site.yml`.

## Safety rules

### Never run anything against the SURF VMs

They are live. A person runs the playbooks. Test on a throwaway local target, such as an Ubuntu 24.04 container with systemd, sshd and a `geant` user that has sudo. Keep the test files outside the repo. Say what the test could not cover.

### The repo is public

Never write any of these into it:

- secrets, private keys or passwords in plain text
- the vault password
- internal hostnames, IPs or URLs that are not already in `inventory/surf.yml`.
  These go into the vault by default. A developer may say one is fine to
  publish in plain text, for example because the hostname is publicly known;
  when one is, write the approval in a comment next to the value.
- values copied from the old Puppet or Hiera setup, unless they are plainly not sensitive, such as a package name
- names of colleagues

A secret may be in the repo only when it is encrypted with Ansible Vault. Before a commit, check that every `vault.yml` starts with `$ANSIBLE_VAULT`.

When a role needs a secret, give the variable a clear name and an empty value in `defaults/main.yml`. The real value goes into `inventory/host_vars/<host>/vault.yml`, or into `inventory/group_vars/<group>/vault.yml` when every host in the group shares it, encrypted with `ansible-vault encrypt`. The README has the steps.

### Do not lock anyone out

- Check every change to the SSH server config with `sshd -t` before SSH is reloaded. `roles/common/tasks/main.yml` shows how.
- The host firewall opens only SSH and the ports in `firewall/ports.yml`. A VM gets it when its entry says `enforce: true`. Set it only after the person you work with says so. SSH (22/tcp) is limited to `firewall_ssh_sources` (the inventory sets it to every VM in the project plus `trusted-subnets`). Do not list SSH in `firewall/ports.yml`. The `trusted-subnets` ranges in `firewall/vault.yml` must always include the address that Ansible connects from: if they do not, every firewall run fails and rolls back, and only the VM console can fix the rules.
- Load firewall rules only through the `firewall` role. It restores the old rules when a new SSH connection fails. Never write `flush ruleset` in a rules file, because it also deletes Docker's rules.
- A service that needs an open port gets an entry in `firewall/ports.yml`. Never write an address in that file. Private addresses go into `firewall/vault.yml`, encrypted.
- Adding a new VM:
  1. Give it `ansible_host` (the DNS name), `surf_ipv4` and `surf_ipv6` in `inventory/surf.yml`, and add it to the address table in `README.md`.
  2. Add an entry for it under `firewall_hosts` in `firewall/ports.yml`, with the ports it serves and `enforce: true`. Without that entry, reapplying Ansible puts no firewall on the VM.
  3. Without `surf_ipv4` or `surf_ipv6`, the firewall run stops on every host that lists the VM as a source.
  4. Reapplying `site.yml` then puts the firewall on the new VM and keeps it in step with the mapping.
- Docker publishes container ports past `ufw` and the `INPUT` chain. The host firewall covers them, but only on a VM with `enforce: true`. `roles/docker/README.md` explains the default that guards the other VMs, and where it does not apply.
- Do not change what the `authorized_keys` role does, the name `surf_authorized_keys`, or the text it writes into `authorized_keys`.

### Git

Work on a branch. Do not push to `main`.

Commit locally. Push only after the person you work with says so. Before you ask, say what would be pushed and to which branch.
