# minimal-services-ansible

Ansible configuration for the SURF tmp-infrastructure VMs (Proxmox, `ubuntu2404-small` template).

Currently manages: **authorized SSH public keys** for the `geant` user on all SURF VMs.

## Layout

| Path | Purpose |
|---|---|
| `surf.yml` | Inventory: the 8 SURF VMs (`surf` group) with connection settings |
| `provision-authorized-keys.yml` | Playbook that provisions SSH keys |
| `group_vars/surf.yml` | **The list of authorized public keys** — append new keys here |
| `roles/authorized-keys/` | Role that validates and writes `~geant/.ssh/authorized_keys` |

## Requirements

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
