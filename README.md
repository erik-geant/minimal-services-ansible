# minimal-services-ansible

Ansible setup for the SURF VMs. The VMs run Ubuntu 24.04 and come from the Proxmox template `ubuntu2404-small`. Ansible logs in as the `geant` user and uses sudo.

Each service gets one role. A role brings its service up on a new VM from nothing.

## Layout

| Path | What it is |
|---|---|
| `inventory/surf.yml` | The list of VMs and how to connect to them |
| `inventory/group_vars/surf.yml` | The list of SSH public keys that may log in |
| `inventory/group_vars/<group>.yml` | Settings for the service on the hosts in that group |
| `site.yml` | Sets up the VMs. The base comes first, then the firewall, then Docker on the hosts in the `docker` group, then one play per service. |
| `provision-authorized-keys.yml` | Writes the SSH keys to the VMs |
| `firewall/ports.yml` | Which ports are open on which VM, and for whom |
| `roles/common/` | Base setup for every VM |
| `roles/firewall/` | The host firewall, made from `firewall/ports.yml` |
| `roles/docker/` | Installs Docker |
| `roles/authorized_keys/` | Checks the key list and writes `authorized_keys` for `geant` |
| `roles/churn_processor/` | The churn processors |
| `roles/churn_rabbitmq/` | Single-node RabbitMQ for churn |
| `roles/churn_sensu/` | Single-node Sensu backend for churn (no TLS, no clustering) |
| `roles/churn_collector/` | Churn collectors (partial restoration) |
| `roles/influxdb/` | InfluxDB 1.x, in Docker |
| `roles/brian_processor/` | Kapacitor with the BRIAN poller UDFs, in Docker. Makes the BRIAN rates. |
| `roles/clickhouse/` | ClickHouse, in Docker |
| `roles/idp/` | SimpleSAMLphp identity provider on Apache |
| `roles/inprov/` | Inventory Provider, Redis and Nginx, in Docker |
| `roles/geant_argus/` | GEANT Argus alarms GUI, its notifier and database, in Docker |
| `roles/hpc_reporting/` | EuroHPC reporting job and its database, in Docker |
| `roles/<service>/` | One role per service |
| `requirements.txt` | The Ansible tools and their versions |
| `requirements.yml` | The Galaxy collections that the roles need, and their versions |

Each role has a `README.md` that says what it does.

## SURF infrastructure

The VMs and their addresses come from SURF. We use what SURF gives us and
cannot manage the addresses ourselves. Every VM has a DNS name in
`geant.org`, and that name is what Ansible connects to and what the service
configurations use. The addresses stay in `inventory/surf.yml` only because
the host firewall needs literal addresses in its nftables rules.

| Inventory name | DNS name | IPv4 | IPv6 |
|---|---|---|---|
| `hpc-dashboard` | `hpc-dashboard-s.geant.org` | 194.171.167.70 | 2001:610:1:4975:194:171:167:70 |
| `gn-reporting-provider` | `gn-reporting-provider-s.geant.org` | 194.171.167.71 | 2001:610:1:4975:194:171:167:71 |
| `inprov` | `inprov-s.geant.org` | 194.171.167.72 | 2001:610:1:4975:194:171:167:72 |
| `brian-influx` | `brian-influx-s.geant.org` | 194.171.167.73 | 2001:610:1:4975:194:171:167:73 |
| `churn-collector` | `churn-collector-s.geant.org` | 194.171.167.74 | 2001:610:1:4975:194:171:167:74 |
| `churn-processor01` | `churn-processor-s01.geant.org` | 194.171.167.75 | 2001:610:1:4975:194:171:167:75 |
| `churn-processor02` | `churn-processor-s02.geant.org` | 194.171.167.76 | 2001:610:1:4975:194:171:167:76 |
| `churn-rmq` | `churn-rmq-s.geant.org` | 194.171.167.77 | 2001:610:1:4975:194:171:167:77 |
| `brian-clickhouse` | `brian-clickhouse-s.geant.org` | 194.171.167.78 | 2001:610:1:4975:194:171:167:78 |
| `idp` | `idp-s.geant.org` | 194.171.167.79 | 2001:610:1:4975:194:171:167:79 |
| `dashboard` | `dashboard-s.geant.org` | 194.171.167.80 | 2001:610:1:4975:194:171:167:80 |
| `brian-processor` | `brian-processor-s.geant.org` | 194.171.167.81 | 2001:610:1:4975:194:171:167:81 |
| `saml-proxy` | `saml-proxy-s.geant.org` | 194.171.167.83 | 2001:610:1:4975:194:171:167:83 |
| `monitoring` | `monitoring-s.geant.org` | 194.171.167.84 | 2001:610:1:4975:194:171:167:84 |

## Setup

You need Python 3, network access to the VMs, and your own public key in `inventory/group_vars/surf.yml`.

```bash
python3 -m venv ~/.virtualenvs/minimal-services-ansible
source ~/.virtualenvs/minimal-services-ansible/bin/activate
pip install -r requirements.txt
ANSIBLE_COLLECTIONS_PATH=$(python3 -c "import site; print(site.getsitepackages()[0])") \
  ansible-galaxy collection install -r requirements.yml
```

Any folder works for the virtualenv. Check that you can reach the VMs:

```bash
ansible all -i inventory/surf.yml -m ping
```

## Running against one host

Every command names the inventory with `-i`. Use `--limit` to pick one VM.

```bash
ansible-playbook -i inventory/surf.yml site.yml --limit inprov
```

A second run right after the first must report `changed=0`.

`--check --diff` shows what a run would change, without changing it. It only works on a VM that has had one real run. On a new VM it stops at the first service, because check mode does not really install the package.

## Churn recovery

The inventory selects one processor, `churn-processor01`, plus one RabbitMQ
and one InfluxDB host. Removing a host from a group does not stop any
previously running services on that host.

Before deploying, supply the encrypted secrets described in the role READMEs.
The RabbitMQ application password must match the processor and collector
credentials. The processor's InfluxDB passwords must match the database users.
The old collector also needs recovered feed settings and external upstreams;
starting the broker and database alone does not restore data collection.
The collector role does not yet support all legacy feeds; see its README.
Sensu runs as a single node with no TLS or clustering in
`roles/churn_sensu`, co-located on the collector host; see its README for
what that does not cover. NETCONF and the related TNMS and BRIAN checks
still need device credentials, inventory, checks and the Churn agent image
before they can be enabled; see `roles/churn_collector/NETCONF.md`.
The recovered `churn_manager` repository describes the old clustered,
TLS-secured Sensu backend; this repository's `roles/churn_sensu` is a
simplified stand-in, not a port of it. This repository provides RabbitMQ in
`roles/churn_rabbitmq`, shared by both the processor and collector roles.

The Vault files to create or edit are:

| File | Values needed |
|---|---|
| `inventory/host_vars/churn-rmq/vault.yml` | Copy from the adjacent `vault.example.yml`: the RabbitMQ admin and application passwords. |
| `inventory/host_vars/churn-collector/vault.yml` | Copy from the adjacent `vault.example.yml`: the broker password, GARR credentials, InfluxDB `churn` password, non-public feed settings, and the co-located `churn_sensu_admin_password`. |
| `inventory/group_vars/churn_processor/vault.yml` | Existing encrypted file; check its RabbitMQ, InfluxDB and other required processor settings. |
| `inventory/host_vars/brian-influx/vault.yml` | Existing encrypted file; check the InfluxDB admin and user passwords. |
| `inventory/host_vars/brian-processor/vault.yml` | New file: `brian_processor_influx_password`, the same as `influxdb_user_passwords.kapacitor` in the `brian-influx` vault. |

Use `cp <role>/vault.example.yml <host_vars>/vault.yml`, fill in the
placeholders, then `ansible-vault encrypt` for new files; use
`ansible-vault edit` for existing ones. Do not decrypt existing vaults to
plaintext in this public repository, and never commit a `vault.yml` that
is not encrypted. The collector and RabbitMQ role READMEs, and the
`vault.example.yml` files themselves, list the corresponding old Hiera keys.

The current RabbitMQ and InfluxDB connections between VMs do not use TLS.
`firewall/ports.yml` has `enforce: true` for every SURF host, and restricts
RabbitMQ (5672 on `churn-rmq`) and InfluxDB (8086 on `brian-influx`) to the
churn processor and collector hosts as sources. InfluxDB is also open to
`brian-processor`. Keep that mapping current if the set of callers changes. FCCN's gRPC telemetry (port 57500 on
`churn-collector`) is the one still-closed inbound port the collector needs:
its source is `sources: [unknown]` until someone adds the router's real
address, so that feed will not receive data until then (see
`roles/churn_collector/README.md`). A single node and a persistent volume
are not a backup.

After confirming the configuration and access, run the plays against one host
at a time: InfluxDB first, then RabbitMQ, then the processor, and finally the
collector. Follow the safe-run procedure for each host. Check that the services
are healthy and that real measurements reach the intended databases.

## Safe-run procedure

A wrong SSH key list or SSH setting can lock everyone out of a VM. Follow these steps for `provision-authorized-keys.yml`, for the first run of `site.yml` on a VM, and when you turn on or change its firewall.

1. Open an SSH session to the VM and keep it open. If the run breaks SSH, you still have a working shell.
2. Run the playbook against that one VM with `--limit <hostname>`.
3. Open a second, new SSH session to the VM. A new connection proves that login still works. The old session does not.
4. Only then close the first session and run the playbook against the other VMs.

Keep Proxmox console access ready as a last way in.

## Creating your key

Make a new key only for these VMs. Do not reuse a key you already have. If you are not sure that your laptop is clean, make the key on another machine.

```bash
ssh-keygen -t ed25519 -f ~/.ssh/surf-tmp-infra -C "<you>@geant.org"
```

- Set a passphrase when `ssh-keygen` asks for one.
- If you have a hardware security key such as a YubiKey, use `-t ed25519-sk`. The private key then never leaves the device.
- Keep one key per person. Never share a key, and never copy the private key to another machine.
- Do not forward your SSH agent to these VMs.
- Send only the `.pub` file, and only through a pull request.

## Adding a key

1. Add an entry to `inventory/group_vars/surf.yml`. It needs the public key and one line that says whose key it is and what it is for.

   ```yaml
   surf_authorized_keys:
     - description: "Shirin - churn project access"
       key: "ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAI..."
   ```

2. Open a pull request.
3. After it is merged, someone who already has access runs the playbook and follows the safe-run procedure.

   ```bash
   ansible-playbook -i inventory/surf.yml provision-authorized-keys.yml
   ```

This list is the only source of keys. The playbook rewrites `authorized_keys` from it on every run. To take access away, delete the entry and run the playbook again.

The playbook stops before it changes any VM when the list is empty, an entry has no description, a key is not a valid public key, or the same key is listed twice.

## Adding a service role

1. Create `roles/<service>/` with the same shape as `roles/common/`. The tasks go in `tasks/main.yml`. Handlers go in `handlers/main.yml`. Files to copy go in `files/`. A `README.md` says what the role does. Use `_` in the folder name, not `-`.
2. Put the role's variables in `defaults/main.yml`. Start every variable name with the role name, such as `inprov_listen_port`.
3. Add a play to `site.yml`. The bottom of that file has the shape to copy.
4. Test it on a throwaway Ubuntu 24.04 machine, never first on a SURF VM. Run it twice. The second run must report `changed=0`.
5. Run the checks.

   ```bash
   ansible-playbook -i inventory/surf.yml --syntax-check site.yml provision-authorized-keys.yml
   ansible-lint
   ```

If the service runs in Docker, add its host to the `docker` group in `inventory/surf.yml`. Only hosts in that group get Docker. Read `roles/docker/README.md` first.

If other machines must reach the service, add its port to `firewall/ports.yml`. The next section explains how.

If the role needs a secret, read the section about secrets.

## Firewall

`firewall/ports.yml` lists the open ports of every VM and who may connect to them. SSH is not in the list, because it is limited through `firewall_ssh_sources` (the inventory sets it to every VM in the project plus `trusted-subnets`; see `roles/firewall/README.md`). A VM with `enforce: true` in that file drops everything else, on IPv4 and IPv6. With `enforce: false`, a run does not touch the firewall of the VM. A VM that already has it keeps it until you remove it. `roles/firewall/README.md` has the command.

To open a port, add an entry to that file and open a pull request. After it is merged, someone with access runs the firewall part for that VM:

```bash
ansible-playbook -i inventory/surf.yml site.yml --tags firewall --limit <hostname> --ask-vault-pass
```

The run starts with a list of what it will do with each VM. It ends with the result for each VM and the ports that stay closed because nobody has said who needs them. When a VM fails, the run stops there and names the VMs that it did not reach. `roles/firewall/README.md` explains the fields, the private addresses and the way back.

## HPC dashboard

The `hpc_dashboard` role deploys the dashboard as Docker Compose containers.
Docker itself is installed by the shared `docker` role. This setup uses plain
HTTP and does not require DNS or TLS certificates.

It uses these host variables:

| Variable | Where it goes | Purpose |
|---|---|---|
| `hpc_dashboard_version` | `inventory/host_vars/hpc-dashboard/main.yml` | Static container image tag |
| `hpc_dashboard_http_port` | `inventory/host_vars/hpc-dashboard/main.yml` | Host HTTP port, default `8888` |
| `hpc_dashboard_image_repository` | `inventory/host_vars/hpc-dashboard/main.yml` | Image repository from Hiera |
| `hpc_dashboard_otobo_url` | `inventory/host_vars/hpc-dashboard/main.yml` | OTOBO service URL |
| `hpc_dashboard_otobo_ticket_url` | `inventory/host_vars/hpc-dashboard/main.yml` | OTOBO ticket URL |
| `hpc_dashboard_oidc_discovery_url` | `inventory/host_vars/hpc-dashboard/main.yml` | OIDC discovery URL |
| `hpc_dashboard_oidc_client_id` | `inventory/host_vars/hpc-dashboard/main.yml` | OIDC client ID |

Passwords, private keys and certificates go in encrypted
`inventory/host_vars/hpc-dashboard/vault.yml`. Copy the examples, fill them,
and encrypt the file:

```bash
mkdir -p inventory/host_vars/hpc-dashboard
cp inventory/host_vars/hpc-dashboard/main.yml.example inventory/host_vars/hpc-dashboard/main.yml
cp inventory/host_vars/hpc-dashboard/vault.yml.example inventory/host_vars/hpc-dashboard/vault.yml
ansible-vault encrypt inventory/host_vars/hpc-dashboard/vault.yml
ansible-vault edit inventory/host_vars/hpc-dashboard/vault.yml
```

Run against only the dashboard host:

```bash
ansible-playbook -i inventory/surf.yml site.yml --limit hpc-dashboard --ask-vault-pass
```

Keep a working SSH session open. Verify the service in a second fresh session,
then test `http://127.0.0.1:8888` on the VM or the configured host port. The
Docker daemon binds this port to loopback only. External access requires an
explicit proxy or host-network change.

## Secrets

This repo is public. A secret goes into it only when it is encrypted with Ansible Vault. Never commit a secret, a private key or a password in plain text. The vault password never goes into the repo.

When a role needs a secret:

1. Give the variable a clear name and an empty value in the role's `defaults/main.yml`. Say in the role's `README.md` that it is a secret.
2. Write the real value into `inventory/host_vars/<host>/vault.yml` and encrypt that file before you commit it.
   When every host in a group needs the same secret, use `inventory/group_vars/<group>/vault.yml` instead, so the value is in one file. Put the plain settings of that group in `inventory/group_vars/<group>/main.yml`. Do not keep a `group_vars/<group>.yml` next to the folder: Ansible then reads only the folder.

   ```bash
   ansible-vault encrypt inventory/host_vars/<host>/vault.yml
   ```

3. Run the playbook with `--ask-vault-pass`.

`ansible-vault view` shows an encrypted file, and `ansible-vault edit` changes it.

All `vault.yml` files use one vault password. It is kept in Keeper under the name "Ansible-Vault for recovery minimal-setup". Use that password to encrypt a new `vault.yml`, so that one `--ask-vault-pass` opens every file.
