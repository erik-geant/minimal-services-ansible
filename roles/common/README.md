# common

The base setup that every VM gets. It has no variables.

## What it does

- Installs `unattended-upgrades` and turns on automatic security updates. Automatic reboots stay off.
- Sets the timezone to UTC.
- Installs `chrony` and keeps it running, so the clock stays right. It uses the time servers that Ubuntu ships.
- Allows SSH logins with keys only. Password logins are turned off for every user. `root` may log in with a key.

## What it does not do

- It sets up no firewall. The `firewall` role does that, on the VMs that have `enforce: true` in `firewall/ports.yml`. On the other VMs, every port that a service opens can be reached from the internet, unless the network in front of the VM filters it.
- It does not touch sudo or users. Who can log in as `geant` is decided by the `authorized_keys` role.
- It does not manage keys for `root`. A `root` login works only with a key that is already in `/root/.ssh/authorized_keys` on the VM.

## How the SSH change stays safe

A broken SSH config locks everyone out of the VM. The role protects against that in three steps.

1. The settings file is checked alone with `sshd -t -f` before it is put in place.
2. After that, `sshd -t` checks the whole SSH config.
3. SSH is reloaded only when both checks pass. If the second check fails, the role removes its file again and stops.

The file is `/etc/ssh/sshd_config.d/00-common.conf`. SSH uses the first value it reads for each setting, and this file is read first. So it wins over files that come later, such as the one cloud-init writes.

Keep your own SSH session open while you run this role on a VM for the first time. Then open a second, new session to prove that login still works.
