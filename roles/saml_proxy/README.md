# saml_proxy

Runs the GÉANT SAML SP proxy as three SimpleSAMLphp instances on Apache with
PHP 8.3, on the host in the `saml_proxy` group. The role installs everything
directly on the VM; it does not use Docker. The `saml-proxy` host is not in the
`docker` group of `inventory/surf.yml`.

## What it does

- Checks that the FQDNs, environment, secrets and internal LDAP settings are
  set. It stops before it changes the VM when one is missing.
- Installs Apache, PHP 8.3 with the extensions SimpleSAMLphp needs, `acl`,
  git, openssl, patch, logrotate, rsyslog and PostgreSQL.
- Installs SimpleSAMLphp `saml_proxy_version` from the upstream release tarball
  into `/opt/simplesamlphp/simplesamlphp-<version>` and links
  `/opt/simplesamlphp/current` to it. Each instance (`wayf`, `bridge`, `idp`)
  gets its own copy.
- Installs the GEANT module `v2.3.0` into the `wayf` instance and installs
  Composer `2.6.5`. It uses Composer for the `discopower` module of `wayf`, the
  `authoauth2` module of `bridge` and the `ldap` module of `idp`.
- Applies the five SimpleSAMLphp and `discopower` patches from
  `files/patches/`.
- Copies the static config files under `files/config/<instance>/` to
  `/etc/simplesamlphp/<instance>/`. This includes attributemaps, public
  certificates and the wayf `module_discopower.php`.
- Writes the signing private keys from the encrypted vault file to
  `/etc/simplesamlphp/<instance>/cert/` with mode `0640`.
- Writes `config.php`, `authsources.php` and `module_geant.php` for each
  instance and checks the PHP syntax with `php -l`.
- Writes the SAML metadata from `templates/metadata/` and runs each rendered
  file with `php` using `/usr/local/bin/saml-proxy-testphp.sh`.
- Creates the wayf metarefresh metadata folders for `edugain` and `bilateral`.
- Writes `/etc/php/8.3/apache2/conf.d/99-saml-proxy.ini` with the legacy PHP
  settings (memory limit, mail extra parameters, error log and OPcache).
- Configures Apache with `mpm_prefork`, `php8.3`, headers, rewrite and SSL on
  port 443. The default site is disabled. Each instance is served under
  `/<instance>/`. The role generates a self-signed TLS certificate when the
  certificate and key files are both missing.
- Configures PostgreSQL 16 for the `wayf` account linker: creates the `ssp`
  user and `account_linker_dev1` database, the `readonly` group and `sa_ro`
  user, adds `sa_ro` to `readonly`, and grants `SELECT` on
  `public.users_spentityids` when that table exists.
- Writes per-instance log folders and SimpleSAMLphp log files, and rotates
  them with logrotate.

The host in the `saml_proxy` group gets the `common` role first. `site.yml` has
the play. Open port `443/tcp` for `saml-proxy` in `firewall/ports.yml`.

## What it does not do

The old Puppet setup had extra local jobs and files that are not part of this
role:

- It does not create WordPress EzPz service provider metadata.
- It does not create the connected-SPs overview page (`connected-sps`) or its
  assets.
- It does not install the nightly new-users email script or any cron jobs.
- It does not install PostgreSQL backup or restore cron jobs, or the
  `sql_queries` helper scripts.
- It does not install the crawler, request-path, unknown-entity or IP
  blocklist rules, mod_security (`security2`) or mod_allowmethods. The panel
  hardening switches are not ported.
- It does not load federated metadata from a metarefresh configuration. It
  only creates the `wayf` metarefresh directories. A metadata aggregator must
  fill them if needed.
- It does not set up the old Puppet web TLS certificate variables or a dummy
  HTTPS catch-all virtual host. Put a real certificate and key at
  `saml_proxy_apache_ssl_cert` and `saml_proxy_apache_ssl_key`, or let the
  role generate a self-signed pair for a test VM.
- It does not create the `mr` user or change ownership of the metarefresh
  directories to it.
- It does not set up the LDAP server, DNS, monitoring, backups or the host
  firewall.

The old setup used an `en_US.UTF-8` database locale. This role creates the
database with `C.UTF-8` and `template0`, which exists on a fresh Ubuntu 24.04
VM without extra locale packages.

## Required settings and secrets

Put these in `inventory/host_vars/saml-proxy/vault.yml` and encrypt the file.
The top-level `README.md` has the vault steps.

- `saml_proxy_admin_password`: SimpleSAMLphp admin page password.
- `saml_proxy_wayf_secret_salt`, `saml_proxy_bridge_secret_salt`,
  `saml_proxy_idp_secret_salt`: random strings for SimpleSAMLphp hashes.
- `saml_proxy_wayf_server_oldstuff_private_key`,
  `saml_proxy_wayf_server_private_key`, `saml_proxy_wayf_sp_private_key`,
  `saml_proxy_bridge_server_private_key`,
  `saml_proxy_idp_server_private_key`: PEM text of the SAML signing private
  keys. The role writes them to:
  - `/etc/simplesamlphp/wayf/cert/server_oldstuff.key`
  - `/etc/simplesamlphp/wayf/cert/server.key`
  - `/etc/simplesamlphp/wayf/cert/sp.key`
  - `/etc/simplesamlphp/bridge/cert/server.key`
  - `/etc/simplesamlphp/idp/cert/server.key`

  The matching public certificates are in `files/config/<instance>/cert/`.
- `saml_proxy_accountlinker_password`: password of the PostgreSQL `ssp` user.
- `saml_proxy_sa_ro_password`: password of the PostgreSQL `sa_ro` user.
- `saml_proxy_bridge_google_client_id` and
  `saml_proxy_bridge_google_client_secret`: Google OAuth client.
- `saml_proxy_bridge_linkedin_client_id` and
  `saml_proxy_bridge_linkedin_client_secret`: LinkedIn OAuth client.
- `saml_proxy_bridge_bitbucket_client_id` and
  `saml_proxy_bridge_bitbucket_client_secret`: Bitbucket OAuth client.
- `saml_proxy_idp_ldap_hostname`: LDAP host name of the legacy `idp` instance.
- `saml_proxy_idp_ldap_dnpattern`: LDAP bind DN pattern of the legacy `idp`
  instance, for example `uid=%username%,ou=people,dc=example,dc=org`.

The LDAP host name and DN pattern are not passwords, but they identify
internal infrastructure, so keep them out of the public repository as well.

Optional settings in the vault file:

- `saml_proxy_idp_ldap_search_username` and
  `saml_proxy_idp_ldap_search_password`: LDAP search bind credentials. Leave
  them empty to write PHP `null`; the legacy search is disabled.
- `saml_proxy_trusted_networks`: list of networks that may connect to the
  account linker database as `sa_ro` over TLS, for example
  `192.0.2.0/24`. The default is empty, so no remote network rule is written.
  Keep real networks in the vault file.

Set `saml_proxy_fqdns` to the public names of the host. The first name is used
as the primary entity ID and Apache `ServerName`; extra names become
`ServerAlias` entries and trusted URL domains. The default is the VM FQDN.

Set these in `inventory/host_vars/saml-proxy/main.yml` when they differ:

- `saml_proxy_environment`: `acc` by default, or `prod` for production. It
  selects the GÉANT AAI Guest IdP entity ID and production/acceptance metadata.
- `saml_proxy_showerrors`: `true` by default. Set it to `false` on the
  production host if errors should not be shown in the browser.
- `saml_proxy_fqdns`: public host names, when the host has more than one name.
- `saml_proxy_log_group`: group for the `wayf` and `idp` log files and the
  logrotate `create` line. Default `adm`.

`defaults/main.yml` has every variable with a comment.

## Variables

| Variable | Default | What it is |
|---|---|---|
| `saml_proxy_version` | `2.3.7` | SimpleSAMLphp release to install |
| `saml_proxy_install_dir` | `/opt/simplesamlphp/simplesamlphp-2.3.7` | Versioned SimpleSAMLphp install folder |
| `saml_proxy_current_dir` | `/opt/simplesamlphp/current` | Symlink to the current version |
| `saml_proxy_config_dir` | `/etc/simplesamlphp` | Config and metadata root |
| `saml_proxy_log_dir` | `/var/log/simplesamlphp` | Log root |
| `saml_proxy_data_dir` | `/var/lib/simplesamlphp` | Data root |
| `saml_proxy_cache_dir` | `/var/cache/simplesamlphp` | Cache root |
| `saml_proxy_temp_dir` | `/tmp/simplesaml` | Temp folder prefix, one per instance |
| `saml_proxy_fqdns` | `["{{ ansible_fqdn }}"]` | Public names of the host |
| `saml_proxy_environment` | `acc` | `acc` or `prod` |
| `saml_proxy_composer_version` | `2.6.5` | Composer release |
| `saml_proxy_wayf_geant_module_version` | `v2.3.0` | GEANT module version |
| `saml_proxy_wayf_tncs` | list of TNC events | TNC event list for the wayf theme |
| `saml_proxy_wayf_tnc_pics` | list of TNC pictures | TNC picture list for the wayf theme |
| `saml_proxy_apache_ssl_cert` | `/etc/ssl/certs/saml-proxy.crt` | Web TLS certificate or chain |
| `saml_proxy_apache_ssl_key` | `/etc/ssl/private/saml-proxy.key` | Web TLS private key |
| `saml_proxy_apache_ssl_cipher` | legacy cipher list | Apache `SSLCipherSuite` value |
| `saml_proxy_apache_ssl_protocol` | `all -SSLv3 -TLSv1 -TLSv1.1` | Apache `SSLProtocol` value |
| `saml_proxy_hsts_header` | `max-age=31536000` | HSTS response header |
| `saml_proxy_logging_level` | `NOTICE` | SimpleSAMLphp log level |
| `saml_proxy_logging_handler` | `file` | SimpleSAMLphp log handler |
| `saml_proxy_log_group` | `adm` | Group of the `wayf` and `idp` log files |
| `saml_proxy_technicalcontact_name` | `GÉANT AAI team` | Technical contact name |
| `saml_proxy_technicalcontact_email` | `mailto:aai@geant.org` | Technical contact email |
| `saml_proxy_accountlinker_dbname` | `account_linker_dev1` | Account linker database |
| `saml_proxy_accountlinker_hostname` | `localhost` | Account linker database host |
| `saml_proxy_accountlinker_username` | `ssp` | Account linker database user |
| `saml_proxy_postgresql_version` | `16` | PostgreSQL version for config paths |
| `saml_proxy_trusted_networks` | `[]` | Networks for the `sa_ro` `hostssl` rule |
| `saml_proxy_php_ini` | legacy PHP settings | PHP Apache config sections |
| `saml_proxy_apt_packages` | Apache, PHP 8.3 and tools | OS packages to install |
| `saml_proxy_postgresql_packages` | PostgreSQL packages | PostgreSQL OS packages |

## Secrets

These variables are empty in `defaults/main.yml`. Put the real values into
`inventory/host_vars/saml-proxy/vault.yml` and encrypt it.

```bash
mkdir -p inventory/host_vars/saml-proxy
$EDITOR inventory/host_vars/saml-proxy/vault.yml
ansible-vault encrypt inventory/host_vars/saml-proxy/vault.yml
```

Run the playbook with `--ask-vault-pass`. Before commit, check that the vault
file starts with `$ANSIBLE_VAULT`:

```bash
head -1 inventory/host_vars/saml-proxy/vault.yml
```

Do not put `.key` files, plain-text passwords or private hostnames and networks
in the repository.
