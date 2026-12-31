<?php
/*
 * {{ ansible_managed }} - DO NOT EDIT MANUALLY
 * Template file: templates/metadata/{{ saml_proxy_instance.name }}/saml20-sp-remote.php
 *
 */
{% for sp in lookup('fileglob', role_path ~ '/templates/metadata/' ~ saml_proxy_instance.name ~ '/sp/*.php', wantlist=True)|sort %}
require_once('{{ saml_proxy_config_dir }}/{{ saml_proxy_instance.name }}/metadata/sp/{{ sp | basename }}');
{% endfor %}
?>
