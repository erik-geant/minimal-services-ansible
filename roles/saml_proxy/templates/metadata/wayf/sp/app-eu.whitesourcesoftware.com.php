<?php
$metadata['https://app-eu.whitesourcesoftware.com/saml'] = array (
  'entityid' => 'https://app-eu.whitesourcesoftware.com/saml',
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'sign_in_url' => 'https://app-eu.whitesourcesoftware.com/Wss/WSS.html#!login;orgToken=dcc85041-eb5a-43dc-9229-d0127184c473',
   {{ saml_proxy_wayf_sp_snippet_1 }}
  "authproc" => array(
{{ saml_proxy_wayf_smartattrs }}

    60=> array(
      "class" => "core:PHP",
      "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    {% include 'metadata/grouper.php.j2' %},

    90 => array(
      "class" => "core:AttributeLimit",
      "uid",
      "displayName",
      "mail",
      "isMemberOf",
    ),
  ),


  'name'        => 'Whitesource',
  'url'         => 'https://app-eu.whitesourcesoftware.com/',
  'description' => 'Identifies every open source component in software, including dependencies - detect vulnerabilities and enforces license policies throughout the software development lifecycle.',

  'contacts' =>
  array (
    0 =>
    array (
      'contactType' => 'administrative',
      'givenName' => '',
      'surName' => 'SD Supporting Tools',
      'emailAddress' =>
      array (
        0 => 'help@software.geant.org',
      ),
   ),
    1 =>
    array (
      'contactType' => 'support',
      'givenName' => '',
      'surName' => 'SD Supporting Tools',
      'emailAddress' =>
      array (
        0 => 'help@software.geant.org',
      ),
    ),
  ),


  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://app-eu.whitesourcesoftware.com/saml/SSO/alias/env',
      'index' => 0,
      'isDefault' => true,
    ),
  ),
  'SingleLogoutService' =>
  array (
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDRzCCAi8CBFg74lYwDQYJKoZIhvcNAQELBQAwaDELMAkGA1UEBhMCSUwxETAPBgNVBAgMCFRl
bCBBdml2MRIwEAYDVQQHDAlCbmVpIEJyYXExFDASBgNVBAoMC1doaXRlU291cmNlMQwwCgYDVQQL
DANSJkQxDjAMBgNVBAMMBXdza2V5MB4XDTE2MTEyODA3NTI1NFoXDTI2MTIwMzA3NTI1NFowaDEL
MAkGA1UEBhMCSUwxETAPBgNVBAgMCFRlbCBBdml2MRIwEAYDVQQHDAlCbmVpIEJyYXExFDASBgNV
BAoMC1doaXRlU291cmNlMQwwCgYDVQQLDANSJkQxDjAMBgNVBAMMBXdza2V5MIIBIjANBgkqhkiG
9w0BAQEFAAOCAQ8AMIIBCgKCAQEAqefIxQ0uWicNMtL1XMmiYTbW8iKWt8zohXeyE/8IYQ0ZP3xo
2yrJi4Vx05x425xS2dKF2ymz59d8thiWs/buQHwG8XmYpJHqecE7CdjL9y/lCONlKTfnrgGNVdFg
JGTePp+tgAtif63KYMJs9KAO6ATDTmxoKsSbT2cSXerRA22OMdcP8K2KvPgniW+HJd4iIxswM9n1
Ifm2cCkwO0K5JYMfbATp4aN3ggNQuT0TplocQ+SqkCG9qd+bQT7rcIiRjtJaXwty7wJVM1JYcnpV
fgEyaPZ/r97rFu5hTkYCcrJsflCivLZ5Z6ix5ILhF9nbbh08Y6II9r+84+KhcgH9XwIDAQABMA0G
CSqGSIb3DQEBCwUAA4IBAQCIWWwc4sCdU1M4c/gWobed8E2aFATiPOtQfjTOlLh/XZZI1Gq8SmXC
kJiqctCMLCZ4ySP4LpVMghOhDWP45B88p2bMiufaG4BNxIridUj89vxLazkCeYKwZVJ3ueA5X22q
zpsXaMU5U6PtB2zkpOfz0B3sKzJb9R5Mt4ZURoqayvInUQZ85BRCz5VrM0ZPgVTLoB7SCgNRRgOY
mioRs0a5io6Tf/G/mznz10YlEk9lEq6/WJSSTPBAvwtVwGtOsIZbUWGCOb/zgVWwlGZAlah2IytD
eMf4kPJCifclPVMBB+wyC7CD6TRbyjQFHLUCqCLEFmqOJG1SMuVUd6l9mU/s',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDRzCCAi8CBFg74lYwDQYJKoZIhvcNAQELBQAwaDELMAkGA1UEBhMCSUwxETAPBgNVBAgMCFRl
bCBBdml2MRIwEAYDVQQHDAlCbmVpIEJyYXExFDASBgNVBAoMC1doaXRlU291cmNlMQwwCgYDVQQL
DANSJkQxDjAMBgNVBAMMBXdza2V5MB4XDTE2MTEyODA3NTI1NFoXDTI2MTIwMzA3NTI1NFowaDEL
MAkGA1UEBhMCSUwxETAPBgNVBAgMCFRlbCBBdml2MRIwEAYDVQQHDAlCbmVpIEJyYXExFDASBgNV
BAoMC1doaXRlU291cmNlMQwwCgYDVQQLDANSJkQxDjAMBgNVBAMMBXdza2V5MIIBIjANBgkqhkiG
9w0BAQEFAAOCAQ8AMIIBCgKCAQEAqefIxQ0uWicNMtL1XMmiYTbW8iKWt8zohXeyE/8IYQ0ZP3xo
2yrJi4Vx05x425xS2dKF2ymz59d8thiWs/buQHwG8XmYpJHqecE7CdjL9y/lCONlKTfnrgGNVdFg
JGTePp+tgAtif63KYMJs9KAO6ATDTmxoKsSbT2cSXerRA22OMdcP8K2KvPgniW+HJd4iIxswM9n1
Ifm2cCkwO0K5JYMfbATp4aN3ggNQuT0TplocQ+SqkCG9qd+bQT7rcIiRjtJaXwty7wJVM1JYcnpV
fgEyaPZ/r97rFu5hTkYCcrJsflCivLZ5Z6ix5ILhF9nbbh08Y6II9r+84+KhcgH9XwIDAQABMA0G
CSqGSIb3DQEBCwUAA4IBAQCIWWwc4sCdU1M4c/gWobed8E2aFATiPOtQfjTOlLh/XZZI1Gq8SmXC
kJiqctCMLCZ4ySP4LpVMghOhDWP45B88p2bMiufaG4BNxIridUj89vxLazkCeYKwZVJ3ueA5X22q
zpsXaMU5U6PtB2zkpOfz0B3sKzJb9R5Mt4ZURoqayvInUQZ85BRCz5VrM0ZPgVTLoB7SCgNRRgOY
mioRs0a5io6Tf/G/mznz10YlEk9lEq6/WJSSTPBAvwtVwGtOsIZbUWGCOb/zgVWwlGZAlah2IytD
eMf4kPJCifclPVMBB+wyC7CD6TRbyjQFHLUCqCLEFmqOJG1SMuVUd6l9mU/s
                    ',
    ),
  ),
  'validate.authnrequest' => false,
  'saml20.sign.assertion' => true,
);
?>
