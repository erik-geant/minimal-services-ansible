<?php

$metadata['https://bamboo.software.geant.org/plugins/servlet/samlsso'] = array (
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'sign_in_url' => 'https://bamboo.software.geant.org/plugins/servlet/samlsso?tracker=ES0TT&idp=1&redirectTo=%2Fstart.action',
    'entityid' => 'https://bamboo.software.geant.org/plugins/servlet/samlsso',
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


  'description' =>
  array (
    'invalid' => '',
  ),
  'OrganizationName' =>
  array (
    'invalid' => '',
  ),
  'name' =>
  array (
    'en-US' => 'PSNC',
  ),
  'OrganizationDisplayName' =>
  array (
    'en-US' => 'PSNC',
  ),
  'url' =>
  array (
    'en-US' => 'https://software.geant.org',
  ),
  'OrganizationURL' =>
  array (
    'en-US' => 'https://software.geant.org',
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
      'Location' => 'https://bamboo.software.geant.org/plugins/servlet/samlsso',
      'index' => 0,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://bamboo.software.geant.org/plugins/servlet/samlsso',
      'index' => 1,
    ),
  ),
  'SingleLogoutService' =>
  array (
  ),
  'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified',
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDGjCCAgKgAwIBAgIGAW5krNw8MA0GCSqGSIb3DQEBCwUAME4xTDBKBgNVBAMMQ1NBTUwgU2lu
Z2xlU2lnbk9uIGNlcnRpZmljYXRlIGZvciBodHRwczovL2JhbWJvby5zb2Z0d2FyZS5nZWFudC5v
cmcwHhcNMTkxMTEzMTIxMTIwWhcNMjkxMTEzMTIxMTIwWjBOMUwwSgYDVQQDDENTQU1MIFNpbmds
ZVNpZ25PbiBjZXJ0aWZpY2F0ZSBmb3IgaHR0cHM6Ly9iYW1ib28uc29mdHdhcmUuZ2VhbnQub3Jn
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAjUgY6pURMBbgQdRqtTI+xiIdH68m2iEj
6z6mDNgmNrl5lvAxs6T2+gFSSgqkD3yFTvXFWAOh7gkHoRzKG2g9rBicdVWP6AjT0lZjHHPz2+Me
II07KJ5VIlu0zoDy1QAawzuncqBTC+9BATgHxPK0tDqLEWq76sLWU4NtxUlZUomSB3cPW3ufuo4c
R1WCSbPm19P+GW+/TTxi2j4+kdiJuT+nnVvhS/IK8MJVfSpOG9FddYGUe8ayrDzwFd3oSqkNPLbA
4KtRD509BPJsI8cvhwJ5DijhDjlcYSv7Yz3CzurNeqAyCQYm5HapIT8eGTnq1W32tHXUSxQbUlgS
k60CxQIDAQABMA0GCSqGSIb3DQEBCwUAA4IBAQAr20mSrsYS8ZvwdgnE5fy1/dS7d/hNjkbXz0b2
KKtJbxwTeJTq4UwdDV/SOl6IfH1q/Hn8F5CyYBdRa4/2QiUVlkzTz1PidVJxBrdQKE+X0cDuxLsy
wLJvrUPMyJvwzQrUhXHk1XedKfJ2b5yF4csuHR6I5W0PG9UbhXQGOfVPKZgP4z8mG+rYyKRmlCZX
QsODUsnCtuYAc8b1xuupHDx2mpoyo/M7EhY5dv85C37En2f2dUmlQqzTI3Ce8Rz3kBrKq+GEfXZF
oayR4UHnqpovRomu+xdvvIXrwrDpMqRUOQEm2RFArAqS29vhVrFttxFZaKCqjRxl/n9jFdV5kM0p',
    ),
  ),
  'saml20.sign.assertion' => true,
);


?>
