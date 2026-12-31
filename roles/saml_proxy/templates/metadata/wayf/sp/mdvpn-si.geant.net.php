<?php

$metadata['https://md-vpn-si.geant.net'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://md-vpn-si.geant.net',
  'sign_in_url' => 'https://md-vpn-si.geant.net',
  'name' => array(
    'en' => 'Multidomain VPN inventory (production)',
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
      'TAL:federated_user_id', 'eduPersonEntitlement', 'mail', 'givenName', 'sn', 'displayName',

    ),

    91 => array(
      'class' => 'core:AttributeMap',
        0 => 'name2oid',
    ),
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
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SAML/POST',
      'index' => 5,
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SAML/Artifact',
      'index' => 6,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://md-vpn-si.geant.net/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEADCCAmigAwIBAgIJAM1NOvlAVCZWMA0GCSqGSIb3DQEBCwUAMB4xHDAaBgNV
BAMTE21kLXZwbi1zaS5nZWFudC5uZXQwHhcNMTcxMTIxMTAxMDQyWhcNMjcxMTE5
MTAxMDQyWjAeMRwwGgYDVQQDExNtZC12cG4tc2kuZ2VhbnQubmV0MIIBojANBgkq
hkiG9w0BAQEFAAOCAY8AMIIBigKCAYEAwNtMcrbIYiiO6UQbvUHS9iGrK2zSU1bM
uCJuCbKlH+jVUL2q93ehBBWYMkDYdZyXlMxK+KraHe/LwAYYGKnV6TLlFqfrFnmu
dE5WA9RXhxlFyBr9O2u5l50/8w4u+8r8vUxrzSo5Yt480h/JUsG9xzAT1h4xqP2u
cnnDFdjL4sCrSY301TQxyY1p1LIEPAL5rYhrjBF5KlkRfsx9X2xo56qj/Cmbj/rr
5nIlhb6HEh/QEurmqb6wNU57oZvr+DAzuw4s4oPn59XvSFzdxgCIqOjtSqx+B4L7
8QcEe+dVTvPOvmD8L3erl9UILsRGzJN25hDiw5R6hXfKIxsvMNfFKrDQ+eLDCYVt
7TTpfS15F1kgQaLjWV90OtUtAwMJRaW0/5A+pf7vx3S+wKxZQLgOV+tjA2n/PdBv
7/HUj7citetvAU8fHRNEsNNYgYbNe5a9p+fdAFqBefYAEoh/P+8pcyyewJC64uwE
RuE3cTdeHTWBCYqWSs0G7HoLifgXwUuRAgMBAAGjQTA/MB4GA1UdEQQXMBWCE21k
LXZwbi1zaS5nZWFudC5uZXQwHQYDVR0OBBYEFI4Sg3OfjGcrSCdkEOpzmadq/Obe
MA0GCSqGSIb3DQEBCwUAA4IBgQCxfvFESNMz1ObpDGfxj1wnHm5KDcjbwzmqUgFT
YtbLyrg8dy5/9cI9CfvfA9GzRilOVCFAOA9X/w5JJhbyg0B4s3PXvECLz46saqn0
Nj95fR7z49RLNEbl5zcTylHPsjSal3wiJT0GRjzh2T4SLkwBJeDKDgmMIumcXclc
Zaebo4O0mgPmovwKppK+Ej88IF57jXHO2s/1PYk2SBQGOanxMV6ui1MLhuGbgYCK
ggKyB39yOXj5YZ9szQdh6lcpMgizAYrgjVt4fv20B5nXRluJlBz9shHGGEBAr5h5
ISkZDwuQVfmbmDhBrbr6wvFUJ6dMyoIdx1IkKayLzCr+f6OSCCFlkl9BKPkWUsfP
G8ryLfk9hJo3ovWxf1lLrxTekz/QNTOznEynIMgXjktgDxQ1I/myZYlQmGft5p12
eBnu3fUqdmWCQkYobzJ6mBG5SG8kklw+NVxS5+M8FI6zpHDPyLse7z4J3Z+BYR/F
fcUH9AVFWTdyTRk9AvlyHVBzM6M=
',
    ),
  ),
);
