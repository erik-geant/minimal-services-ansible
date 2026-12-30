# churn_sensu

Runs one Sensu Go backend (`sensu-backend`) using the shared Docker role.
This is a single node, not the clustered backend that `churn_manager`
(Puppet) ran across three VMs. It exists so the churn_collector NETCONF
agent and, later, the ingress manager's optional Sensu checks have a
backend to talk to while the team rebuilds the rest of the monitoring
stack.

## What this does not do

- No clustering. One node, one `sensu-backend` process, one Docker volume.
  If that VM is lost, the Sensu state (entities, checks, events) is lost
  with it.
- No externally trusted TLS, and no TLS at all on the agent port. The
  dashboard and API run over plain HTTP; the agent connection also runs
  unencrypted (`ws://`, not `wss://`) because this role does not configure a
  `cert-file`/`key-file` for `sensu-backend`, and the backend does not
  generate or use one automatically without that config. Point agents at it
  with `ws://` and no TLS options in their config (see
  `roles/churn_collector/NETCONF.md`). Add real certificates and switch both
  sides to `wss://` with `insecure-skip-tls-verify: true` or a trusted CA
  once they exist.
- No firewall needed for the agent port. `churn_sensu_agent_bind_address`
  and the dashboard/API default to `127.0.0.1` because every current caller
  (the co-located NETCONF agent, and an operator over SSH port forwarding)
  is on the same host. If churn_sensu ever moves to its own VM, switch the
  agent bind address to `0.0.0.0`, add the new host's entry to
  `firewall/ports.yml`, and update the NETCONF agent's `backend-url`.
- No namespace or check setup. This role only starts the backend process.

## Settings and secrets

Put `churn_sensu_admin_password` in `inventory/host_vars/<host>/vault.yml`,
encrypted with Ansible Vault. The admin account is created only on the
backend's first start with an empty data volume; changing the Vault value
afterwards does not change the running account. Since this role is
co-located on the `churn-collector` host in the SURF inventory, its variable
lives in the same `vault.example.yml`/`vault.yml` as the collector's own
secrets; see `roles/churn_collector/README.md`.

```bash
ansible-vault create inventory/host_vars/<host>/vault.yml
```

## First-time bootstrap

After the role runs, from a machine that can reach the API port (use an SSH
tunnel to `127.0.0.1:8080` on the host):

```bash
sensuctl configure --url http://127.0.0.1:8080 --username admin
sensuctl namespace create churn-ingress
sensuctl namespace create alarms
```

The old `churn_manager` repository's README has the matching steps for the
previous clustered deployment; `sensuctl api-key grant admin` there is still
the way to get an API key for the ingress manager's Sensu management, once
that is enabled.

## Open questions

- This currently shares a host with `churn_collector` to avoid needing a new
  SURF VM. A dedicated host (or several, for real clustering and
  resilience) is better long-term; add one to `inventory/surf.yml` and move
  this role to it when that is available.
- Real TLS for the dashboard/API, and a trusted CA distributed to agents
  instead of `insecure-skip-tls-verify: true`, are deliberately deferred; do this once
  certificates are available.
