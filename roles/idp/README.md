# idp

Runs a SimpleSAMLphp identity provider on Apache with PHP 8.3, on the host in the `idp` group. The role installs everything directly on the VM; it does not use Docker. The `idp` host is not in the `docker` group of `inventory/surf.yml`.

SimpleSAMLphp serves the downstream service providers as their SAML IdP. For login it acts as a SAML SP to Entra ID. The downstream IdP entity ID is still built from the request host, so existing service providers do not need a metadata change.

## What it does

- Checks that the Entra SAML settings and the secrets are set. It stops before it changes the VM when one is missing.
- Installs Apache, PHP 8.3 with the extensions SimpleSAMLphp needs, Composer, rsyslog and logrotate.
- Installs SimpleSAMLphp `idp_version` from the upstream release tarball into `/usr/share/simplesamlphp`.
- Installs the `stepupsfo` and `cirrusgeneral` modules and `predis/predis` with Composer.
- Writes the SAML SP auth source, the SimpleSAMLphp config, the hosted and remote IdP metadata, the SP metadata, certificates and the theme module.
- Maps Entra claims to the attributes the downstream SPs expect. It also fills a few missing values, such as a username from the UPN or e-mail local part.
- Writes the MFA skip list from `idp_skip_mfa` into `/etc/simplesamlphp/skip_mfa.yml`.
- Writes PHP mail log and timezone settings, rsyslog and logrotate rules for SimpleSAMLphp, and a sudoers rule for `idp_sudo_group`.
- Configures Apache with prefork, `mod_php` 8.3, `remoteip`, headers and TLS on port 443. The default Apache site is disabled.
- Generates a self-signed TLS certificate when the certificate and key files are both missing.

The host in the `idp` group gets the `common` role first. `site.yml` has the play.

## What it does not do

- It does not set up Entra ID, the Enterprise application, its claims or its group claims. Create those in Entra.
- It does not set up Redis. Point `idp_session_store` at `redis` and set `idp_redis_host` to use an external Redis store. The default is the local PHP session store.
- It does not request or renew web TLS certificates. If you do not put a real certificate and key at `idp_apache_ssl_cert` and `idp_apache_ssl_key` before the first run, the role generates a self-signed pair. Replace it with a trusted certificate for real use. A real certificate may be a full chain file.
- It does not set up a firewall.
- It does not keep real MFA skip entries in this public repository. Set `idp_skip_mfa` in the encrypted vault file.
- It sets up no monitoring or backups.

## Entra ID setup

Register SimpleSAMLphp as an Enterprise application in Entra ID. Use these values:

- SP entity ID: `https://idp.geant.org/saml/sp`. This is `idp_sp_entity_id`.
- Reply URL (ACS): `https://idp.geant.org/module.php/saml/sp/saml2-acs.php/default-sp`.
- Logout URL: `https://idp.geant.org/module.php/saml/sp/saml2-logout.php/default-sp`.
- SP metadata: `https://idp.geant.org/module.php/saml/sp/metadata/default-sp`.

The ACS, logout and metadata paths use the auth source name. The default name is `default-sp`, set by `idp_auth_source`. Do not change it unless you also change the Entra configuration.

Configure the Entra token claims:

- Name identifier format: `persistent`. Source attribute: `user.objectid`.
- `userPrincipalName`, `mail`, `displayName`, `givenName`, `sn` and `department`.
- The user's SAM account name, for example from `onpremisesSamAccountName` or `windowsaccountname`, when the tenant has it. If the claim is absent, the role uses the local part of the UPN or e-mail address.
- Group membership for the groups that downstream services need, including the eduVPN admin group. Add a groups claim under User Attributes & Claims if the default application roles claim is not enough.

Entra often sends long claim URIs. `idp_entra_claim_map` maps them to the short attribute names the hosted IdP uses. Add or edit entries when the Entra claim names differ. The default map covers the common Entra URIs. Note that the claim mapping filter renames attributes, so the original long URI is replaced by the short name.

The hosted IdP still logs in when an optional attribute is missing. It fills `sAMAccountName` from the UPN or e-mail local part, `mail` from the UPN and the reverse, `displayName` from the Entra name claim or given name and surname, and `entraObjectId` from the SAML NameID. It copies `groups` to `memberOf` and the reverse.

## Required settings and secrets

Set these in `inventory/host_vars/idp/vault.yml` and encrypt the file. The Entra tenant ID, endpoints and signing certificate are not passwords, but they identify the tenant and the app, so keep them out of the public repository as well. The top-level `README.md` has the vault steps.

- `idp_entra_idp_entity_id`: Entra IdP entity ID, normally `https://sts.windows.net/<tenant-id>/`.
- `idp_entra_sso_url`: Entra SAML single sign-on URL, normally `https://login.microsoftonline.com/<tenant-id>/saml2`.
- `idp_entra_signing_cert`: Entra SAML signing certificate. Paste the PEM text or the base64 certificate body. The role strips the `BEGIN` and `END` lines and whitespace.
- `idp_admin_password`: SimpleSAMLphp admin page password. Secret.
- `idp_secret_salt`: random string for SimpleSAMLphp hashes. Secret.
- `idp_saml_private_key`: PEM text of the SAML signing private key. Secret. The role writes it to `/etc/simplesamlphp/cert/saml.key` with mode `0640`. The matching public certificate is `files/simplesamlphp/cert/saml.crt`.

Set `idp_apache_server_name` to the public host name of the IdP if it is not the VM's FQDN.

Optional settings:

- `idp_entra_slo_url`: Entra SAML single logout URL. Leave it empty if the app has no logout endpoint.
- `idp_apache_server_aliases`: list of extra server names for the virtual host.
- `idp_apache_ssl_ca`: optional extra CA or chain file for the virtual host.
- `idp_remote_ip_internal_proxies`: proxy addresses that Apache trusts for `X-Forwarded-For`. When the list is empty, the role leaves out the `RemoteIPHeader` and `RemoteIPInternalProxy` settings.
- `idp_trusted_url_domains`: extra domains SimpleSAMLphp may redirect to or link to.
- `idp_technical_contact_name` and `idp_technical_contact_email`: technical contact in SimpleSAMLphp config and generated metadata.
- `idp_skip_mfa`: list of `{sps: [...], usernames: [...]}` entries for the MFA skip list. Keep real entries in the vault file.
- `idp_entra_claim_map`: map of Entra claim name to hosted IdP attribute name. Override it in the vault file if the Entra app uses other claim URIs.
- `idp_eduvpn_admin_group_id`: Entra group object ID or the value in the configured groups claim that gets the eduVPN admin entitlement. Keep it in the vault file. Leave it empty to omit the eduVPN admin entitlement step from the SURFconext SP metadata.
- `idp_session_store`: `phpsession` by default, or `redis`.
- `idp_redis_host` and `idp_redis_port`: Redis host and port when `idp_session_store` is `redis`.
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
| `idp_auth_source` | `default-sp` | Auth source name; forms the SP endpoint paths |
| `idp_sp_entity_id` | `https://idp.geant.org/saml/sp` | SP entity ID registered in Entra |
| `idp_entra_idp_entity_id` | `""` | Entra IdP entity ID |
| `idp_entra_sso_url` | `""` | Entra single sign-on URL |
| `idp_entra_slo_url` | `""` | Optional Entra single logout URL |
| `idp_entra_signing_cert` | `""` | Entra SAML signing certificate |
| `idp_entra_claim_map` | Common Entra claim URIs | Map of Entra claim name to hosted IdP attribute |
| `idp_eduvpn_admin_group_id` | `""` | Optional Entra group value for the eduVPN admin entitlement |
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

The role does not manage a firewall. Port 443 must be reachable by the service providers and users of the IdP, and by the VM to Entra ID. Apache also listens on port 80 from the Ubuntu package; the role disables the default site.

## Metadata and theme files

`files/simplesamlphp/metadata/` holds the static remote Service Provider metadata, including the files under `metadata/sp/`. `templates/metadata/saml20-idp-remote.php.j2` holds the SURF SFO remote IdP and the Entra remote IdP. `templates/metadata/saml20-idp-hosted.php.j2` holds the hosted IdP metadata and its authproc chain. `templates/metadata/sp/` holds the two rendered SURFconext SP metadata files. `files/simplesamlphp/style/` holds the `geant` theme module. `files/simplesamlphp/cert/` holds the public signing certificates.

The private keys are not in the repository. `saml.key` comes from `idp_saml_private_key` in the vault file.

## Secrets

These variables are secrets. They are empty in `defaults/main.yml`. Put the real values into `inventory/host_vars/idp/vault.yml` and encrypt it.

```bash
mkdir -p inventory/host_vars/idp
$EDITOR inventory/host_vars/idp/vault.yml
ansible-vault encrypt inventory/host_vars/idp/vault.yml
```

Run the playbook with `--ask-vault-pass`. Before commit, check that the vault file starts with `$ANSIBLE_VAULT`.
