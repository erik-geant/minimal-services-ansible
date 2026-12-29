#!/bin/sh
# Managed by Ansible (role: firewall). Do not edit here, changes are overwritten.
# Goes back to the last rules that let a new SSH connection in. If there are
# none, it removes the firewall.
if [ -f /etc/surf-firewall/rules.nft ]; then
  exec /usr/sbin/nft -f /etc/surf-firewall/rules.nft
fi
/usr/sbin/nft add table inet surf_firewall
exec /usr/sbin/nft delete table inet surf_firewall
