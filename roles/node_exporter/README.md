# node_exporter

Installs `prometheus-node-exporter` from the Ubuntu archive on every VM. Prometheus reads the state of the machine on port 9100.

`site.yml` applies this role to every host, in the same play as the `common` role.

Port 9100 is open to the sources in `firewall/ports.yml` when the VM has the firewall. A VM that never had the firewall lets anyone who can reach it reach the port.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `node_exporter_args` | `""` | Extra ARGS for the exporter. Empty keeps the Debian defaults: all collectors. |

The value goes into `ARGS` in `/etc/default/prometheus-node-exporter`. To run with fewer collectors, set it like the churn processors do in `inventory/group_vars/churn_processor/main.yml`:

```yaml
node_exporter_args: "--collector.disable-defaults --collector.systemd"
```
