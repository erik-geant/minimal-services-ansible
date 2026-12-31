<?php

$metadata['https://test-authz.geant.org/shibboleth.sp'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://test-authz.geant.org/shibboleth.sp',
  'sign_in_url' => 'https://test-authz.geant.org/',
  'description' =>
  array (
    'en' => 'GEANT',
  ),
  'OrganizationName' =>
  array (
    'en' => 'GEANT',
  ),
  'name' =>
  array (
    'en' => 'GEANT CAMS test',
  ),
  'OrganizationDisplayName' =>
  array (
    'en' => 'GEANT',
  ),
  'url' =>
  array (
    'en' => 'http://geant.org',
  ),
  'OrganizationURL' =>
  array (
    'en' => 'http://geant.org',
  ),
  'contacts' =>
  array (
    0 =>
    array (
      'contactType' => 'support',
      'givenName' => 'GEANT support team',
      'emailAddress' =>
      array (
        0 => 'mailto:support@it.geant.org',
      ),
    ),
    1 =>
    array (
      'contactType' => 'technical',
      'givenName' => 'GEANT support team',
      'emailAddress' =>
      array (
        0 => 'mailto:support@it.geant.org',
      ),
    ),
    2 =>
    array (
      'contactType' => 'administrative',
      'givenName' => 'GEANT support team',
      'emailAddress' =>
      array (
        0 => 'mailto:support@it.geant.org',
      ),
    ),
  ),
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' =>
  array(
      {{ saml_proxy_wayf_smartattrs }}
   // Duplicate to other name
   60=> array(
     'class' => 'core:PHP',
     'code' => '$attributes["TAL:federated_user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
   ),    91 => array(
     'class' => 'core:AttributeMap',
       0 => 'name2oid',
   ),
  ),
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://test-authz.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://test-authz.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://test-authz.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://test-authz.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
  ),
  'SingleLogoutService' =>
  array (
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => '
MIIELzCCApegAwIBAgIJAIl0uTp2ojGIMA0GCSqGSIb3DQEBCwUAMB8xHTAbBgNV
BAMTFHRlc3QtYXV0aHouZ2VhbnQub3JnMB4XDTE4MDgwMjExMzg0MVoXDTI4MDcz
MDExMzg0MVowHzEdMBsGA1UEAxMUdGVzdC1hdXRoei5nZWFudC5vcmcwggGiMA0G
CSqGSIb3DQEBAQUAA4IBjwAwggGKAoIBgQCsm33WMKHM/V7BJ6nABqydkV19uYVk
agmY/5hVMj1sdb2N8C28P8HNxM7dDZuiE1QqbrnU2cy1v7YMDCDvnPfbVBx6IlKQ
Jnxy+o7k6OGCZ9I/ALV3pJbvNILo3UEK6ZRVj+4vSxbuR3aXHHLrjow+6vtJPhCp
yxhdAFR98yfYovFycG6nc9pCGSK7xoY2dANCgcC20NVe30RZvJ07D8oPUEV4AdHF
qvOv65H/2eN0dY5TDxpwFbv4/n2U5HAkBXOlZHsDh8T/gRHSC5kCcmP6AqklGBcY
s2Bmp6LkFsiLwzxmnZKa6yFsoO0TtoRzUepLMxzTykIZ4K3Dygi6eLDn5xGi7tTk
o3Hw+UYpyWw+qG2dtsikgas8SAutB0xMKrC8dQhiWj631tvPwpkmtmrutFy9fGFi
Q3EzbvzswKysrpOqaRNXxPDb2NYcGPR/bQypcbt8+y0mysrDKEhBFgXLzaHTFiy7
tqpX9mPqwsRK/cgtRW8R9l+ipDLS/24xEXECAwEAAaNuMGwwSwYDVR0RBEQwQoIU
dGVzdC1hdXRoei5nZWFudC5vcmeGKmh0dHBzOi8vdGVzdC1hdXRoei5nZWFudC5v
cmcvc2hpYmJvbGV0aC5zcDAdBgNVHQ4EFgQUETaZ20gtNGDt6aBXEI3vFMY6Kiww
DQYJKoZIhvcNAQELBQADggGBAD8B+sfLQj5rXNG2gVwycohFDZwG844HdFtnUtY5
S5wDExobcE2ySj0Dl8PDhW3X2yiP1Lf7FQylaSEUo2/i93DEDLhUHOHfaM4H1Yoo
CxggVd2/jZTdrrJt65OLEGIknRWPluw8HRYavH3PvlB828xSCJFv5ckuPVQ2eZPO
OAdzj9FIYOY8457f540e1Y2kvrN3yM/QwSbqdRagKtXI1af2UQqHXseEbsVoUCoz
c0tGJwiO4SPK0qJRUWnJLsZIkSxOT20QNOXUg8VC4hHsML4Nht8Y//8TRYcEvIf2
CZgperGAdBSQwcqXkH5kbE/l0iwaRQvyVRPp7jKytTIQM0Lf1eV+E7aFiRXb11HD
q1DECUsiI08+8OuR1sgryLqzVMX1J2jyUC0BFeZ5gpo44N6OEh7C7JCp1OWTU+ko
wr4pjDYyrvaBzR8O2m0L2wdbNIaNlh/Vqd/MkEdYZKTXIvGMe1w+j90UvdCYXmfu
fOCWHwiv4lCXfAIM/ofQKh+xnA==
                        ',
    ),
  ),
  'UIInfo' =>
  array (
    'DisplayName' =>
    array (
      'en' => 'GEANT CAMS test',
    ),
    'Description' =>
    array (
      'en' => 'GEANT CAMS test deployment',
    ),
    'InformationURL' =>
    array (
    ),
    'PrivacyStatementURL' =>
    array (
    ),
  ),
);

