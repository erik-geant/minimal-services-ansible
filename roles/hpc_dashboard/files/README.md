# hpc_dashboard topology seed

Put the one-time NREN/site/connection export here as `topology-seed.json`
(same shape as documented in `../README.md`), then encrypt it **before**
committing, the same way `vault.yml` files are handled elsewhere in this
repo:

```bash
ansible-vault encrypt roles/hpc_dashboard/files/topology-seed.json
```

Check that the file starts with `$ANSIBLE_VAULT` before you commit it -
never commit it in plain text, it contains real internal NREN hostnames
and IP addresses.

`hpc_dashboard_topology_seed_file` defaults to this path, so once the
encrypted file is here the import runs automatically on the next deploy
(add `--ask-vault-pass`, since the playbook has to decrypt it). Leave the
file absent to skip the import, or pass
`-e hpc_dashboard_topology_seed_file=/path/elsewhere` to use a different,
unencrypted file instead (e.g. for a one-off import from the control
machine without committing anything).
