# idp

Runs a SimpleSAMLphp identity provider on Apache with PHP 8.3, on the host in the `idp` group. The role installs everything directly on the VM; it does not use Docker. The `idp` host is not in the `docker` group of `inventory/surf.yml`.

## What it does

- Checks that the LDAP settings and the secrets are set. It stops before it changes the VM when one is missing.
- Installs Apache, PHP 8.3 with the extensions SimpleSAMLphp needs, Composer, rsyslog and logrotate.
- Installs SimpleSAMLphp `idp_version` from the upstream release tarball into `/usr/share/simplesamlphp`.
- Installs the `stepupsfo` and `cirrusgeneral` modules and `predis/predis` with Composer.
- Writes the LDAP auth source, SimpleSAMLphp config, metadata, certificates and theme module.
- Writes the MFA skip list from `idp_skip_mfa` into `/etc/simplesamlphp/skip_mfa.yml`.
- Writes `/etc/ldap/ldap.conf` and installs the DANTE LDAP root CA certificate.
- Writes PHP mail log and timezone settings, rsyslog and logrotate rules for SimpleSAMLphp, and a sudoers rule for `idp_sudo_group`.
- Configures Apache with prefork, `mod_php` 8.3, `remoteip`, headers and TLS on port 443. The default Apache site is disabled.
- Generates a self-signed TLS certificate when the certificate and key files are both missing.

The host in the `idp` group gets the `common` role first. `site.yml` has the play.

## What it does not do

- It does not set up the LDAP or Active Directory server.
- It does not set up Redis. Point `idp_session_store` at `redis` and set `idp_redis_host` to use an external Redis store. The default is the local PHP session store.
- It does not request or renew web TLS certificates. If you do not put a real certificate and key at `idp_apache_ssl_cert` and `idp_apache_ssl_key` before the first run, the role generates a self-signed pair. Replace it with a trusted certificate for real use. A real certificate may be a full chain file.
- It does not set up a firewall.
- It does not keep real MFA skip entries in this public repository. Set `idp_skip_mfa` in the encrypted vault file.
- It sets up no monitoring or backups.

## Required settings and secrets

Set these in `inventory/host_vars/idp/vault.yml` and encrypt the file. The LDAP host, search base and search user are not secrets, but they identify internal infrastructure, so keep them out of the public repository as well. The top-level `README.md` has the vault steps.

- `idp_ldap_host`: LDAP server host name. The role connects with `ldaps://` by default, or `ldap://` when `idp_ldap_encryption` is `tls` or `none`.
- `idp_ldap_search_base`: base DN for the LDAP search.
- `idp_ldap_search_user`: user the LDAP auth source binds as.
- `idp_ldap_search_password`: password for that user. Secret.
- `idp_admin_password`: SimpleSAMLphp admin page password. Secret.
- `idp_secret_salt`: random string for SimpleSAMLphp hashes. Secret.
- `idp_saml_private_key`: PEM text of the SAML signing private key. Secret. The role writes it to `/etc/simplesamlphp/cert/saml.key` with mode `0640`. The matching public certificate is `files/simplesamlphp/cert/saml.crt`.

Set `idp_apache_server_name` to the public host name of the IdP if it is not the VM's FQDN.

Optional settings:

- `idp_apache_server_aliases`: list of extra server names for the virtual host.
- `idp_apache_ssl_ca`: optional extra CA or chain file for the virtual host.
- `idp_remote_ip_internal_proxies`: proxy addresses that Apache trusts for `X-Forwarded-For`. When the list is empty, the role leaves out the `RemoteIPHeader` and `RemoteIPInternalProxy` settings.
- `idp_trusted_url_domains`: extra domains SimpleSAMLphp may redirect to or link to.
- `idp_technical_contact_name` and `idp_technical_contact_email`: technical contact in SimpleSAMLphp config and generated metadata.
- `idp_skip_mfa`: list of `{sps: [...], usernames: [...]}` entries for the MFA skip list. Keep real entries in the vault file.
- `idp_eduvpn_admin_group_dn`: LDAP DN of the eduVPN admin group. Keep it in the vault file. Leave it empty to omit the eduVPN admin entitlement step from the SURFconext SP metadata.
- `idp_session_store`: `phpsession` by default, or `redis`.
- `idp_redis_host` and `idp_redis_port`: Redis host and port when `idp_session_store` is `redis`.
- `idp_ldap_encryption`: `ssl` (default), `tls` or `none`. `ssl` uses `ldaps://`; the others use `ldap://`.
- `idp_ldap_timeout`: LDAP connect and search timeout in seconds.
- `idp_logging_handler`: `syslog` (default) or `file`.
- `idp_timezone`: PHP and SimpleSAMLphp time zone.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `idp_version` | `2.3.5` | SimpleSAMLphp release to install |
| `idp_apt_packages` | Apache, PHP 8.3 and support packages | OS packages to install |
| `idp_install_dir` | `/usr/share/simplesamlphp` | SimpleSAMLphp install folder |
| `idp_config_dir` | `/etc/simplesamlphp` | SimpleSAMLphp config and metadata folder |
| `idp_log_dir` | `/var/log/simplesamlphp` | SimpleSAMLphp log folder |
| `idp_cache_dir` | `/var/cache/simplesamlphp` | SimpleSAMLphp cache folder |
| `idp_apache_server_name` | `{{ ansible_facts.fqdn }}` | Public host name of the IdP |
| `idp_apache_server_aliases` | `[]` | Extra server names for Apache |
| `idp_apache_hostname` | `{{ ansible_facts.hostname }}` | Value of the `X-Backend` response header |
| `idp_hsts_header` | `max-age=63072000; includeSubdomains; preload` | HSTS response header |
| `idp_apache_ssl_cert` | `/etc/ssl/certs/idp.crt` | Web TLS certificate or full chain file |
| `idp_apache_ssl_key` | `/etc/ssl/private/idp.key` | Web TLS private key |
| `idp_apache_ssl_ca` | `""` | Optional extra CA or chain file for Apache |
| `idp_apache_ssl_cipher` | TLS cipher list | Apache `SSLCipherSuite` value |
| `idp_remote_ip_header` | `X-Forwarded-For` | Header Apache reads for the client address |
| `idp_remote_ip_internal_proxies` | `[]` | Proxy networks Apache trusts for that header |
| `idp_ldap_host` | `""` | LDAP server host name |
| `idp_ldap_search_base` | `""` | LDAP search base DN |
| `idp_ldap_search_user` | `""` | LDAP bind user |
| `idp_ldap_search_attribute` | `samAccountName` | LDAP login attribute |
| `idp_ldap_encryption` | `ssl` | LDAP encryption: `ssl`, `tls` or `none` |
| `idp_ldap_timeout` | `30` | LDAP connect and search timeout in seconds |
| `idp_ldap_ca_cert_path` | `/etc/ssl/certs/dante-root-ca.crt` | Path to the installed LDAP CA certificate |
| `idp_auth_source` | `geant-ad` | Authentication source name; must match the metadata |
| `idp_eduvpn_admin_group_dn` | `""` | Optional LDAP DN for the eduVPN admin group |
| `idp_session_store` | `phpsession` | Session store: `phpsession` or `redis` |
| `idp_debug` | `false` | Log SAML messages for debugging |
| `idp_show_errors` | `false` | Show PHP errors in the browser |
| `idp_debug_validate_xml` | `false` | Validate XML while debugging |
| `idp_logging_level` | `'SimpleSAML\Logger::NOTICE'` | SimpleSAMLphp log level |
| `idp_logging_handler` | `syslog` | SimpleSAMLphp log handler: `syslog` or `file` |
| `idp_logging_format` | `'%date{%Y-%m-%d %H:%M:%S} %process %level %stat[%trackid] %msg'` | SimpleSAMLphp log line format |
| `idp_technical_contact_name` | `AAI Admins` | Technical contact name |
| `idp_technical_contact_email` | `aai@geant.org` | Technical contact email |
| `idp_timezone` | `Europe/London` | PHP and SimpleSAMLphp time zone |
| `idp_trusted_url_domains` | `[]` | Extra trusted domains for redirects and links |
| `idp_sudo_group` | `ssh-idp` | Group that gets passwordless sudo |
| `idp_skip_mfa` | `[]` | MFA skip list |
| `idp_stepupsfo_version` | `2.0.0` | stepupsfo module version |
| `idp_cirrusgeneral_version` | `3.0.0-alpha.3` | cirrusgeneral module version |
| `idp_predis_version` | `2.4.1` | predis version for Redis sessions |

`defaults/main.yml` has every variable with a comment.

## TLS certificates

The virtual host serves HTTPS on port 443. On a fresh VM, place the real certificate and key at `idp_apache_ssl_cert` and `idp_apache_ssl_key` before the first run, or let the role generate a self-signed pair and replace it afterwards. The self-signed pair is only for a test VM.

The role does not manage a firewall. Port 443 must be reachable by the service providers and users of the IdP. Apache also listens on port 80 from the Ubuntu package; the role disables the default site.

## Metadata and theme files

`files/simplesamlphp/metadata/` holds the static SAML metadata, including the remote Identity Provider and Service Provider entries. `templates/metadata/` holds the hosted IdP metadata and the two SURFconext Service Provider metadata files that use role variables. `files/simplesamlphp/style/` holds the `geant` theme module. `files/simplesamlphp/cert/` holds the public signing certificates.

The private keys are not in the repository. `saml.key` comes from `idp_saml_private_key` in the vault file.

## Secrets

These variables are secrets. They are empty in `defaults/main.yml`. Put the real values into `inventory/host_vars/idp/vault.yml` and encrypt it.

```bash
mkdir -p inventory/host_vars/idp
$EDITOR inventory/host_vars/idp/vault.yml
ansible-vault encrypt inventory/host_vars/idp/vault.yml
```

Run the playbook with `--ask-vault-pass`. Before commit, check that the vault file starts with `$ANSIBLE_VAULT`.
