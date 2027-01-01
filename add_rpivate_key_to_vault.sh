#!/usr/bin/bash
# ==========================================================================
#  this is a script to get add the private key and the ssl cert to the vault
#
# --------------------------------------------------------------------------

exit 1

# keeper find-password 'Ansible-Vault for recovery minimal-setup'


for vault in inventory/host_vars/*/vault.yml; do
  cert_file="${vault/vault/ssl_cert}"
  host="$(echo ${vault}|cut -f3 -d'/')"
  echo ${host} ${vault} ${cert_file}
  ansible-vault decrypt "$vault" --vault-password-file .vault_pass
  printf "\ntls_private_key: |\n" >> "$vault"
  sed 's/^/  /' ssl/${host}*/privkey.pem >> "$vault"
  ansible-vault encrypt "$vault" --vault-password-file .vault_pass
  for f in cert chain fullchain privkey
  do
    printf "\ntls_${f}: |\n"
    sed 's/^/  /' ssl/${host}*/${f}.pem
  done > ${cert_file}
done
