<?php

$metadata['https://uat-fod.geant.net/shibboleth'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://uat-fod.geant.net/shibboleth',
  'sign_in_url' => 'https://uat-fod.geant.net/login',
	'name' => array(
		'en' => 'Firewall-on-Demand (uat)',
	),
   {{ saml_proxy_wayf_sp_snippet_1 }}
	'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
		60=> array(
			'class' => 'core:PHP',
			'code' => '$attributes["TAL:federated_user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
		),

		90 => array(
			'class' => 'core:AttributeLimit',
			#'TAL:federated_user_id', 'email', 'fname', 'lname', 'fullname', 'organisation', 'country',
			#'TAL:federated_user_id', 'urn:oid:1.3.6.1.4.1.5923.1.1.1.6',
			#'TAL:federated_user_id', 'eduPersonPrincipalName',
			'TAL:federated_user_id', 'eduPersonEntitlement', 'mail', 'givenName', 'sn', 'eduPersonPrincipalName', 'eduPersonTargetedID',

		),

		91 => array(
			'class' => 'core:AttributeMap',
				0 => 'name2oid',
		),

	),

// Required for this service provider
 'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',

  'contacts' =>
  array (
  ),
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SAML/POST',
      'index' => 5,
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SAML/Artifact',
      'index' => 6,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://uat-fod.geant.net/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDIDCCAgigAwIBAgIJALpOy+dezh3MMA0GCSqGSIb3DQEBBQUAMBwxGjAYBgNV
BAMTEXVhdC1mb2QuZ2VhbnQubmV0MB4XDTE1MDYwOTExMzkyNFoXDTE4MDYwODEx
MzkyNFowHDEaMBgGA1UEAxMRdWF0LWZvZC5nZWFudC5uZXQwggEiMA0GCSqGSIb3
DQEBAQUAA4IBDwAwggEKAoIBAQDFRo/MbDeiGL0UAXoonauaGB1FJEIuHiHlhSri
WaeTwN0tSnGMcvnB16BEJopV9+D3EfEdalIGxxjWVBhpXeZGI/qFoykVsbVQVDlL
F8ndeJf1zQdQsEzk9LqqjdLQWyTgc0QBqOYilOgLfPGcDz6NsLKC6xuT9aqIE3jU
6qLo+MyyXo762C213m0U1MoE53TS92C0lZJxOKcWUw28O5VXgh2+cjLINs1Figo/
JpLMy8dtrJ35kBBKL5jWZsJkZDIgJuTqlkIM6zruo5RPK141UhKzUEi/bHg0fU/f
LhYj5XhxsVMRluX5KDztdggMkB30uY3j6KRMVmCFBWoTSWXLAgMBAAGjZTBjMEIG
A1UdEQQ7MDmCEXVhdC1mb2QuZ2VhbnQubmV0hiRodHRwczovL3VhdC1mb2QuZ2Vh
bnQubmV0L3NoaWJib2xldGgwHQYDVR0OBBYEFBZPwFQKiEGurXTfk9fLDFm61qzf
MA0GCSqGSIb3DQEBBQUAA4IBAQAvTU9cYPTT7Aj8cW/vM6uPgkilUtigzpaaWOTK
RCOnN9S1zreXkZFafEyu4AsEmuwRR883Geow8V3pt3RZLcEge3iV3+wQAObdBn/T
38qzIy4Xd0H4cv0MsEGFwvIk1UX7HRey0NWL9iD9eIF6THgwhooHD+ySSZwQtIrp
VFotixgDO+I8lG6FwSljriYF407mO3z+fMtIy+/q7+uh8ndkMGYvqbZdG0Bw2oEE
1TKK2jrayMFnxvsaMD3JwFgdow0y1uc2aMSQCGG4E9PaIpSlkJKSe7zB7ovL57Rj
hWgvoesCp13QkgSSKtwJHCgSPer2u+jljSkTSPc5H5KqKmZi
',
    ),
  ),
);

?>
