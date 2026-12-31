<?php
# 2012-07-11 Added multi vhost config
foreach(array(
  'compendiumdatabase.geant.org',
  'uat-compendiumdatabase.geant.org',
) as $vhost) {

$metadata["https://$vhost/mellon/metadata"] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => "https://$vhost/mellon/metadata",
  'sign_in_url' => "https://$vhost/login",
  'name' => array(
		'en' => ucwords($vhost),
	),
  'contacts' =>
  array (
  ),
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => "https://$vhost/mellon/postResponse",
      'index' => 0,
      'isDefault' => true,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => "https://$vhost/mellon/artifactResponse",
      'index' => 1,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => "https://$vhost/mellon/logout",
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => "https://$vhost/mellon/logout",
    ),
  ),
  'NameIDFormat' => 'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDKTCCAhGgAwIBAgIJAMlhBWZwqx2BMA0GCSqGSIb3DQEBBQUAMCsxCzAJBgNVBAYTAk5MMQswCQYDVQQIDAJOSDEPMA0GA1UECgwGVEVSRU5BMB4XDTEzMDYxMzA5MTg1OVoXDTIzMDYxMTA5MTg1OVowKzELMAkGA1UEBhMCTkwxCzAJBgNVBAgMAk5IMQ8wDQYDVQQKDAZURVJFTkEwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQC5jEP1BajVPBeDk8UJsFZuOPmTfVDPnhSmVt1ABpyHpv8HPTubvB2jAf7+XkdiIPXNJSxddxYg+NQfQdwODDcYtmT/p8T3d3IyFql4XATYHY2Mg+c7fPyvKmQp9zquUSf6KTELs40fvQWXS+L2PqEmcKkOv/d77ivZeVMJGXgyIX/iS3ocnaOXivdxh0Kxaw+5M07BsqNOfDueYJu700d6NU4GwcyZ7dB6IbrPUYr7lb0y3fJmZiHgCGqkJ9NAAGatmiFrN4e/CyU+x7LIxtAfXRztvjLIUPdVg2MIiZJ0j8HIe2qEvfppdyfEjkGUNSt9wQidjTwSIOQ9GAipbDHVAgMBAAGjUDBOMB0GA1UdDgQWBBSYjvXxFLzasTH0OyM/CmgyFKvGQzAfBgNVHSMEGDAWgBSYjvXxFLzasTH0OyM/CmgyFKvGQzAMBgNVHRMEBTADAQH/MA0GCSqGSIb3DQEBBQUAA4IBAQCurTOESPF11cA4ZcsZVkYiq+GVpFtNXQC+gPyy00z+et+ZDpwmNcbDrfdi75WdtJkmXiWp0mfFkhnBAo9Gqxh89UYChHfvqrbORiGwpqVu0SOSu88smqi2+rqi/8p910y7QimAgG97O37e4KcWE97T4ttSF1tvjPUJ2DbzelISQ0I0ZXwG1j/Qb6AC3zA2Guy5hohz5u4834SMLcZHB8bpL3glZsUiK2NLSFSKv4iy8+RiqnQlRoi7R2h81A8zNmERFxT7tJwIYp6lc5p9+yEAklIdwZdwLdcS8cF5fIsFekOUmWuHHmEu4fAbi5k+/fWbtgQVKgJA6U1R7wzgCk8v',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDKTCCAhGgAwIBAgIJAMlhBWZwqx2BMA0GCSqGSIb3DQEBBQUAMCsxCzAJBgNVBAYTAk5MMQswCQYDVQQIDAJOSDEPMA0GA1UECgwGVEVSRU5BMB4XDTEzMDYxMzA5MTg1OVoXDTIzMDYxMTA5MTg1OVowKzELMAkGA1UEBhMCTkwxCzAJBgNVBAgMAk5IMQ8wDQYDVQQKDAZURVJFTkEwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQC5jEP1BajVPBeDk8UJsFZuOPmTfVDPnhSmVt1ABpyHpv8HPTubvB2jAf7+XkdiIPXNJSxddxYg+NQfQdwODDcYtmT/p8T3d3IyFql4XATYHY2Mg+c7fPyvKmQp9zquUSf6KTELs40fvQWXS+L2PqEmcKkOv/d77ivZeVMJGXgyIX/iS3ocnaOXivdxh0Kxaw+5M07BsqNOfDueYJu700d6NU4GwcyZ7dB6IbrPUYr7lb0y3fJmZiHgCGqkJ9NAAGatmiFrN4e/CyU+x7LIxtAfXRztvjLIUPdVg2MIiZJ0j8HIe2qEvfppdyfEjkGUNSt9wQidjTwSIOQ9GAipbDHVAgMBAAGjUDBOMB0GA1UdDgQWBBSYjvXxFLzasTH0OyM/CmgyFKvGQzAfBgNVHSMEGDAWgBSYjvXxFLzasTH0OyM/CmgyFKvGQzAMBgNVHRMEBTADAQH/MA0GCSqGSIb3DQEBBQUAA4IBAQCurTOESPF11cA4ZcsZVkYiq+GVpFtNXQC+gPyy00z+et+ZDpwmNcbDrfdi75WdtJkmXiWp0mfFkhnBAo9Gqxh89UYChHfvqrbORiGwpqVu0SOSu88smqi2+rqi/8p910y7QimAgG97O37e4KcWE97T4ttSF1tvjPUJ2DbzelISQ0I0ZXwG1j/Qb6AC3zA2Guy5hohz5u4834SMLcZHB8bpL3glZsUiK2NLSFSKv4iy8+RiqnQlRoi7R2h81A8zNmERFxT7tJwIYp6lc5p9+yEAklIdwZdwLdcS8cF5fIsFekOUmWuHHmEu4fAbi5k+/fWbtgQVKgJA6U1R7wzgCk8v',
    ),
  ),
  'validate.authnrequest' => true,
  'saml20.sign.assertion' => true,
  'signature.algorithm' => 'http://www.w3.org/2000/09/xmldsig#rsa-sha1',
   {{ saml_proxy_wayf_sp_snippet_1 }}
	'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
		60=> array(
			'class' => 'core:PHP',
			'code' => '$attributes["CONF_USER"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
		),
		70 => array ('class' => 'geant:MellonTruncate'),
	),
);
}
