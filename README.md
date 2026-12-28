# minimal-services-ansible

Ansible configuration for the SURF tmp-infrastructure VMs (Proxmox, `ubuntu2404-small` template).

Currently manages:
- **authorized SSH public keys** for the `geant` user on all SURF VMs
- **churn processors** (`churn-processor` role) on the `churn_processor` hosts
- **InfluxDB 1.x** (`influxdb` role) on the `influxdb` hosts (brian-influx)
- **ClickHouse** (`clickhouse` role) on the `clickhouse` hosts (placeholder: no VM yet)

## Layout

| Path | Purpose |
|---|---|
| `surf.yml` | Inventory: the 8 SURF VMs (`surf` group) with connection settings |
| `provision-authorized-keys.yml` | Playbook that provisions SSH keys |
| `group_vars/surf.yml` | **The list of authorized public keys** — append new keys here |
| `roles/authorized-keys/` | Role that validates and writes `~geant/.ssh/authorized_keys` |
| `playbook.yml` | Top-level playbook: maps service roles to inventory groups |
| `roles/churn-processor/` | geant-churn venv, processor configs, one systemd service per processor |
| `group_vars/churn_processor/` | Processor endpoints (`vars.yml`) and secrets (`vault.yml`, ansible-vault) |

## Requirements

- Collections: `ansible-galaxy collection install -r requirements.yml` (community.general, community.clickhouse)

- Ansible from the shared virtualenv: `source ~/.virtualenvs/minimal-services-ansible/bin/activate`
- Network/VPN access to the VMs
- Your own public key must already be in `group_vars/surf.yml` (otherwise you will lock yourself out — see below)

## Quick start

```bash
source ~/.virtualenvs/minimal-services-ansible/bin/activate
ansible all -i surf.yml -m ping
ansible-playbook -i surf.yml provision-authorized-keys.yml
```

## ⚠️ Safe-run procedure

The role fully rewrites `authorized_keys` from the list in `group_vars/surf.yml`. Before running it:

1. **Open an SSH session to the target host and keep it open.** This is your break-glass session — if the playbook writes a bad file, you still hold a working shell.
2. Run the playbook against **one host first**: `ansible-playbook -i surf.yml provision-authorized-keys.yml --limit <hostname>`
3. **Open a second, brand-new SSH session** to the host and confirm login works. Do not reuse the first session — it must be a fresh connection to prove the new `authorized_keys` is valid.
4. Only after the new session succeeds, close the break-glass session and run the playbook against all hosts.

Always keep Proxmox console access available as a last resort.

## Creating your key

Make a new key only for these VMs. Do not reuse a key you already have: after the security incident we cannot tell which older keys are still safe. If your own laptop may have been affected, make the key on a clean machine.

```bash
ssh-keygen -t ed25519 -f ~/.ssh/surf-tmp-infra -C "<you>@geant.org"
```

- Set a passphrase when `ssh-keygen` asks for one. To add one to a key you already made, run `ssh-keygen -p -f ~/.ssh/surf-tmp-infra`.
- If you have a hardware security key such as a YubiKey, use `-t ed25519-sk` instead. The private key then never leaves the device.
- Keep one key per person. Never share a key, and never copy the private key to another machine.
- Do not forward your SSH agent to these VMs. Leave `ForwardAgent` off.
- Send only the `.pub` file, and only through a merge request.

## Adding a new key

1. Ask the contributor for their **public** key (never a private key) and a one-line description of who they are and what the access is for.
2. Append an entry to `group_vars/surf.yml`:

   ```yaml
   surf_authorized_keys:
     - description: "Erik Reid - SURF tmp-infra admin access"
       key: "ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIHy7anAZPIRT3SlzFIUUsKw/T71ywRkNUlmZKwltvhbH"
     - description: "Jane Doe - churn project access"
       key: "ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAI..."
   ```

   The key may be pasted with or without its trailing comment; the role replaces any comment with the `description`. Before it changes any host, the playbook stops with an error if the list is empty, an entry has no description, a key is not a valid public key, or the same key appears twice.
3. Commit/push (ideally via merge request). **Ask anyone who already has access** to run the playbook — they follow the safe-run procedure above:

   ```bash
   source ~/.virtualenvs/minimal-services-ansible/bin/activate
   ansible-playbook -i surf.yml provision-authorized-keys.yml
   ```

4. The contributor can then log in as `geant` on any SURF VM with their key.

**Revoking access:** delete the entry from `group_vars/surf.yml` and have someone re-run the playbook.

## Verifying

```bash
# Inspect the managed file on all hosts
ansible surf -i surf.yml -b -a 'cat /home/geant/.ssh/authorized_keys'

# Test a fresh login with your key
ssh -i ~/.ssh/surf-tmp-infra geant@194.171.167.70
```

## churn-processor

Port of the `churn_processor` Puppet module (production branch) with values
from hieradata. Installs `geant-churn` 0.38 into `/home/churn/venv`, writes the
processor configs to `/home/churn/config/`, and runs one systemd service per
processor. The processor list is data (`roles/churn-processor/vars/main.yml`);
unit files are generated by the role, not stored in the repo.

1. Secrets: `cp group_vars/churn_processor/vault.yml.example group_vars/churn_processor/vault.yml`,
   fill in **new** credentials, `ansible-vault encrypt group_vars/churn_processor/vault.yml`.
2. Endpoints: check `group_vars/churn_processor/vars.yml`. Entries marked TODO
   still name destroyed prod hosts; their processors are listed in
   `churn_processor_disabled_services` until the upstream returns.
3. Run on one host first, then both:

   ```bash
   ansible-playbook -i surf.yml playbook.yml --ask-vault-pass --limit churn-processor01 --check --diff
   ansible-playbook -i surf.yml playbook.yml --ask-vault-pass --limit churn-processor01
   ansible-playbook -i surf.yml playbook.yml --ask-vault-pass
   ```

`geant-churn` comes from the GEANT Artifactory index. If that is not back yet,
set `churn_processor_package` to a wheel path or URL (version is then ignored)
and `churn_processor_pip_extra_args: ""`.

## influxdb and clickhouse

Server install uses only `ansible.builtin` and the vendor apt repositories
(signing key fingerprint checked before the repo is added). Databases, users,
retention policies, roles and grants use the community collections from
`requirements.yml`; no third-party roles.

- `influxdb`: InfluxDB OSS 1.x. Creates the admin user, turns on auth, then
  `brian` (RP `brian`, forever), `brian_counters` (7d), `net_availability`,
  and users `churn_brian`, `churn`. Values: `group_vars/influxdb/`.
- `clickhouse`: ClickHouse 26.3 LTS, single node (prod had Keeper and
  replication). Admin user with access management, then the databases, roles
  and users from clickhouse-management-tools' production config. Table schemas
  still come from clickhouse-management-tools. Values: `group_vars/clickhouse/`.
  The `clickhouse` group is empty until a VM exists.

Each needs a `vault.yml` next to its `vault.yml.example` (new credentials,
`ansible-vault encrypt`). Influx user passwords must match the ones in
`group_vars/churn_processor/vault.yml`.

```bash
ansible-playbook -i surf.yml playbook.yml --ask-vault-pass --limit brian-influx --check --diff
```
