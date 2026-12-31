<?php
$metadata['https://jira.software.geant.org/plugins/servlet/samlsso'] = [
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://jira.software.geant.org/plugins/servlet/samlsso',
  'sign_in_url' => 'https://jira.software.geant.org/plugins/servlet/samlsso?tracker=7NWAJ&idp=1&redirectTo=%2F',  'contacts' =>
  [
    0 =>
    [
      'contactType' => 'technical',
      'emailAddress' => 'support@swd.geant.org',
      'displayName' => 'GEANT sofware team',
    ],
  ],
  'description' =>
  [
    'en-US' => 'Issue tracking system',
  ],
  'name' =>
  [
    'en-US' => 'GEANT JIRA',
  ],
  'url' =>
  [
    'en-US' => 'https://software.geant.org',
  ],
  'environment' =>
  [
    'test',
  ],
   {{ saml_proxy_wayf_sp_snippet_1 }}
  "authproc" => [
{{ saml_proxy_wayf_smartattrs }}
    60=> [
      "class" => "core:PHP",
      "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ],

    {% include 'metadata/grouper.php.j2' %},

    90 => [
      "class" => "core:AttributeLimit",
      "uid", "mail", "displayName", "isMemberOf"

    ],
  ],
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  [
    0 =>
    [
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://jira.software.geant.org/plugins/servlet/samlsso',
      'index' => 0,
    ],
    1 =>
    [
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://jira.software.geant.org/plugins/servlet/samlsso',
      'index' => 1,
    ],
  ],
  'SingleLogoutService' =>
  [
  ],
  'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified',
  'keys' =>
  [
    0 =>
    [
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDFjCCAf6gAwIBAgIGAWpYsuP9MA0GCSqGSIb3DQEBCwUAMEwxSjBIBgNVBAMMQVNBTUwgU2lu
Z2xlU2lnbk9uIGNlcnRpZmljYXRlIGZvciBodHRwczovL2ppcmEuc29mdHdhcmUuZ2VhbnQub3Jn
MB4XDTE5MDQyNjA4MTExOVoXDTI5MDQyNjA4MTExOVowTDFKMEgGA1UEAwxBU0FNTCBTaW5nbGVT
aWduT24gY2VydGlmaWNhdGUgZm9yIGh0dHBzOi8vamlyYS5zb2Z0d2FyZS5nZWFudC5vcmcwggEi
MA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQCXrXnzRgr3xDT2+GJs0yrtQzQn4UU351Y1lmN1
ZS+c3XSBktFScvK8pzBH0Xd+OTM9KMhYWGwr9cK0nCYtMGbuMz/pkfNgtbcqlO3OLF+bshWu2KcN
xjpc/NBwHHjOO+CnACD/4utkKIYMto/wsYLfsVuNxzk7bfb0gRc7/FIT5I91Tx6M6VcF7Mx8YKo+
tlSW13lXwO20BODcGbKeH6krPSBiKYBffeLnRN2JoAFA4BNd47h9kaQkOudktRmrhqePV1sVRfgw
AuUosAcvnRdrfMIAq22Gt4Usbwu6JELQw93LxY3N5e4kcGPbTjOKnBGbUZPOTIkyGQ9PHLqZKG1T
AgMBAAEwDQYJKoZIhvcNAQELBQADggEBAAUoBpmcGebYRQY2Tabg05O3bbo0Kf9KAlf4bn2+mMKj
0R/5LEs67JsJv7tJvSKLxNw8AbcpugAbt9V0C6ePz+lrGU85643XYFEJv3KLGytfVb+2RchRpFWe
3qkBUw7j7V2azo3byNJN+Sv9du0eKnNh7qQ8m+l4ghkrDSNyb2S417wIBXN5fglwfn/ohJUCC65A
zb2frbJQfHRcyd5dASG0VxVd5O6Kl1CvFkX8bqgDFJCl+bojpTbK4iqO9gaKuZQ+5bk8xh283XGR
3i8/R6xcxauO1dObC9P0la04ne2Omic92v1gYEulOOTk2MCMj6XFfDfyVPuuJ3xASNDfkyg=',
    ],
  ],
  'saml20.sign.assertion' => true,
];
