<?php

$metadata['https://ccs-mgmt.geant.net'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://ccs-mgmt.geant.net',
  'sign_in_url' => 'https://ccs-mgmt.geant.net/en/user/login/',
  'description' =>
  array (
    'en' => 'GEANT Connection Service (GCS) provides fully transparent Ethernet
circuits over the GEANT network using specific software tools for
automated provisioning. User of the GCS can be anyone (or anything - in
case of other system like GTS) who (which) needs a connection between
two defined termination points. For the moment the service is in the
testing phase but it is planned to be production and operated by the
GEANT OC team. The GCS consists of several different SW tools which
together provides features like:
- Automated service delivery
- Self service portal
- Open interface (API) for use with 3rd party automated systems and
orchestrators
- Central logging
- Automated monitoring and service inventory
- Multi-domain services
The tools in GCS are:
- OpenNSA introduced by Nordunet and further developed by GN4-2 JRA2 T1
and GN4-3 WP7 T2
- Self-Service Portal with the Orchestration and Automation Framework
developed within GN4-2 JRA2 T2 and GN4-3 WP6 T2
- OpenNSA Cenral Logging service developed within GN4-2 JRA2 T1 and
GN4-3 WP7 T2
- OpsDB and CACTI: Monitoring and inventory tools used by Geant Ops',
  ),
  // Bag of attributes
  // TODO standardise this, and included from a template
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    // Sets the 'uid' attribute to 'federated-user-xxxx'
    60 => array(
      'class' => 'core:PHP',
      'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    {% include 'metadata/grouper.php.j2' %},

    // Limits the attributes
    90 => array(
      'class' => 'core:AttributeLimit',
      'uid',
      'mail',
      'displayName',
      'isMemberOf',
    ),
    // Sends attributes as OID
    91 => array(
      'class' => 'core:AttributeMap',
      0 => 'name2oid',
    ),
  ),
  'OrganizationName' =>
  array (
    'en' => 'WP6T2',
  ),
  'name' =>
  array (
    'en' => 'WP6T2',
  ),
  'OrganizationDisplayName' =>
  array (
    'en' => 'WP6T2',
  ),
  'url' =>
  array (
    'en' => 'https://ccs-mgmt.geant.net',
  ),
  'OrganizationURL' =>
  array (
    'en' => 'https://ccs-mgmt.geant.net',
  ),
  'contacts' => array (),
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://ccs-mgmt.geant.net/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://ccs-mgmt.geant.net/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://ccs-mgmt.geant.net/Shibboleth.sso/SAML2/ECP',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://ccs-mgmt.geant.net/Shibboleth.sso/SAML/POST',
      'index' => 4,
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://ccs-mgmt.geant.net/SAML2/POST',
      'index' => 5,
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://ccs-mgmt.geant.net/SAML2/POST-SimpleSign',
      'index' => 6,
    ),
    6 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://ccs-mgmt.geant.net/SAML2/Artifact',
      'index' => 7,
    ),
    7 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://ccs-mgmt.geant.net/SAML2/ECP',
      'index' => 8,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://ccs-mgmt.geant.net/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://ccs-mgmt.geant.net/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://ccs-mgmt.geant.net/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://ccs-mgmt.geant.net/SLO/SOAP',
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://ccs-mgmt.geant.net/SLO/Redirect',
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://ccs-mgmt.geant.net/SLO/POST',
    ),
    6 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://ccs-mgmt.geant.net/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => '
MIIEJDCCAoygAwIBAgIURh97PdxHlE6hrb/kQ+EuL52GVR4wDQYJKoZIhvcNAQEL
BQAwHTEbMBkGA1UEAxMSY2NzLW1nbXQuZ2VhbnQubmV0MB4XDTIxMDQxMzEzMTIz
MVoXDTI0MDQxMjEzMTIzMVowHTEbMBkGA1UEAxMSY2NzLW1nbXQuZ2VhbnQubmV0
MIIBojANBgkqhkiG9w0BAQEFAAOCAY8AMIIBigKCAYEAwYchiXcI59InMn1J+gF6
e8/3guLTm+vEt8qnEb9gA7/WUhAgl7HDLWfUKFQnHNzDsZRto5aa7GdhsLmWdTZS
wkQQ87V7Ewmlaak8Zj6XmLph1/q+QdyaoCG+HcgaEzratkZPmfKATwjydurcqySQ
GM6KAJM+wMaS8S88YBgxM4UGpOjI020t6TDY7o7KBknn/AFkszgamXYW20b++tGT
2B2cAfCxMOzxySohLRA3G7vPCeNFVwPQeOJC5Q9PYS1bO3aF2eJCrIt44bykdBTK
pZo3RHI1/tFs7wNMjqTGcVWU7tysp/LVQrcyJ+0DT9MZeJoUvjgqHoR5RF9eHBfz
XwKG4rHuWIxGbdwDkUPWOl2oH3d63zKA0sBt5o93Nbtn49zrMkaz8Jbbm9M9MZdk
t6a0FIHk9/WSem2R45JWMjZmmdfvugyLRoF3gw4LD+AkHEaa11ka3zVfkNXVRjvS
o5cFNKqqXN6dh19G5s0oWdU7emoFznJD8XIz8TYZqGXpAgMBAAGjXDBaMDkGA1Ud
EQQyMDCCEmNjcy1tZ210LmdlYW50Lm5ldIYaaHR0cHM6Ly9jY3MtbWdtdC5nZWFu
dC5uZXQwHQYDVR0OBBYEFNTe2GIzskVCxKGZlzEyi4sTPCtVMA0GCSqGSIb3DQEB
CwUAA4IBgQC6+odgrI2m/ira0O0MzhcME2CcPmr8EtGcPSi2re7bxwDS1P/iJfjI
4ZTO2fquN+hEEx98FSEqjL5nheDZFJXE9Bha+Du79lIZK5qeTeWjpt2gVHGCj0+7
VndLXSgiHn05LDQqyY0wlpCoszI5XC9ZuPQRTM3tfuxFdYFB8tZwe3eQXaxByLnu
IL3OB7npTIfswTf3ylysFOj9KBWysbDOVbEiI0sjF0j1tOqftc+YE1s8C+YXYPv7
LqSrFdqwNWBkfeOoYF8MJ5/EnqiTVYQIbUYkYKEyPYCCViHo4fwIF66JTl6w4JCU
xQmPJ/kwLzfD/GCxcgAQBZ4ueXTZv8VI4dvgsGApOKH+N3c3qsRNIvy+TiGDT717
dsNWzb9Q07qoolGN6BQo9bTKgfwsUw87KoWR768C//Dq5qnRRReF9IOdkTeYrMLT
h3/x/E549Twx8TFZRO5N16Kflzcg+4chg0W8alocciA2x2TGbBsbbl6r0du4cp4z
Db9z53qYmOs=
          ',
    ),
    1 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEJDCCAoygAwIBAgIURh97PdxHlE6hrb/kQ+EuL52GVR4wDQYJKoZIhvcNAQEL
BQAwHTEbMBkGA1UEAxMSY2NzLW1nbXQuZ2VhbnQubmV0MB4XDTIxMDQxMzEzMTIz
MVoXDTI0MDQxMjEzMTIzMVowHTEbMBkGA1UEAxMSY2NzLW1nbXQuZ2VhbnQubmV0
MIIBojANBgkqhkiG9w0BAQEFAAOCAY8AMIIBigKCAYEAwYchiXcI59InMn1J+gF6
e8/3guLTm+vEt8qnEb9gA7/WUhAgl7HDLWfUKFQnHNzDsZRto5aa7GdhsLmWdTZS
wkQQ87V7Ewmlaak8Zj6XmLph1/q+QdyaoCG+HcgaEzratkZPmfKATwjydurcqySQ
GM6KAJM+wMaS8S88YBgxM4UGpOjI020t6TDY7o7KBknn/AFkszgamXYW20b++tGT
2B2cAfCxMOzxySohLRA3G7vPCeNFVwPQeOJC5Q9PYS1bO3aF2eJCrIt44bykdBTK
pZo3RHI1/tFs7wNMjqTGcVWU7tysp/LVQrcyJ+0DT9MZeJoUvjgqHoR5RF9eHBfz
XwKG4rHuWIxGbdwDkUPWOl2oH3d63zKA0sBt5o93Nbtn49zrMkaz8Jbbm9M9MZdk
t6a0FIHk9/WSem2R45JWMjZmmdfvugyLRoF3gw4LD+AkHEaa11ka3zVfkNXVRjvS
o5cFNKqqXN6dh19G5s0oWdU7emoFznJD8XIz8TYZqGXpAgMBAAGjXDBaMDkGA1Ud
EQQyMDCCEmNjcy1tZ210LmdlYW50Lm5ldIYaaHR0cHM6Ly9jY3MtbWdtdC5nZWFu
dC5uZXQwHQYDVR0OBBYEFNTe2GIzskVCxKGZlzEyi4sTPCtVMA0GCSqGSIb3DQEB
CwUAA4IBgQC6+odgrI2m/ira0O0MzhcME2CcPmr8EtGcPSi2re7bxwDS1P/iJfjI
4ZTO2fquN+hEEx98FSEqjL5nheDZFJXE9Bha+Du79lIZK5qeTeWjpt2gVHGCj0+7
VndLXSgiHn05LDQqyY0wlpCoszI5XC9ZuPQRTM3tfuxFdYFB8tZwe3eQXaxByLnu
IL3OB7npTIfswTf3ylysFOj9KBWysbDOVbEiI0sjF0j1tOqftc+YE1s8C+YXYPv7
LqSrFdqwNWBkfeOoYF8MJ5/EnqiTVYQIbUYkYKEyPYCCViHo4fwIF66JTl6w4JCU
xQmPJ/kwLzfD/GCxcgAQBZ4ueXTZv8VI4dvgsGApOKH+N3c3qsRNIvy+TiGDT717
dsNWzb9Q07qoolGN6BQo9bTKgfwsUw87KoWR768C//Dq5qnRRReF9IOdkTeYrMLT
h3/x/E549Twx8TFZRO5N16Kflzcg+4chg0W8alocciA2x2TGbBsbbl6r0du4cp4z
Db9z53qYmOs=
',
    ),
    2 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEJDCCAoygAwIBAgIURh97PdxHlE6hrb/kQ+EuL52GVR4wDQYJKoZIhvcNAQEL
BQAwHTEbMBkGA1UEAxMSY2NzLW1nbXQuZ2VhbnQubmV0MB4XDTIxMDQxMzEzMTIz
MVoXDTI0MDQxMjEzMTIzMVowHTEbMBkGA1UEAxMSY2NzLW1nbXQuZ2VhbnQubmV0
MIIBojANBgkqhkiG9w0BAQEFAAOCAY8AMIIBigKCAYEAwYchiXcI59InMn1J+gF6
e8/3guLTm+vEt8qnEb9gA7/WUhAgl7HDLWfUKFQnHNzDsZRto5aa7GdhsLmWdTZS
wkQQ87V7Ewmlaak8Zj6XmLph1/q+QdyaoCG+HcgaEzratkZPmfKATwjydurcqySQ
GM6KAJM+wMaS8S88YBgxM4UGpOjI020t6TDY7o7KBknn/AFkszgamXYW20b++tGT
2B2cAfCxMOzxySohLRA3G7vPCeNFVwPQeOJC5Q9PYS1bO3aF2eJCrIt44bykdBTK
pZo3RHI1/tFs7wNMjqTGcVWU7tysp/LVQrcyJ+0DT9MZeJoUvjgqHoR5RF9eHBfz
XwKG4rHuWIxGbdwDkUPWOl2oH3d63zKA0sBt5o93Nbtn49zrMkaz8Jbbm9M9MZdk
t6a0FIHk9/WSem2R45JWMjZmmdfvugyLRoF3gw4LD+AkHEaa11ka3zVfkNXVRjvS
o5cFNKqqXN6dh19G5s0oWdU7emoFznJD8XIz8TYZqGXpAgMBAAGjXDBaMDkGA1Ud
EQQyMDCCEmNjcy1tZ210LmdlYW50Lm5ldIYaaHR0cHM6Ly9jY3MtbWdtdC5nZWFu
dC5uZXQwHQYDVR0OBBYEFNTe2GIzskVCxKGZlzEyi4sTPCtVMA0GCSqGSIb3DQEB
CwUAA4IBgQC6+odgrI2m/ira0O0MzhcME2CcPmr8EtGcPSi2re7bxwDS1P/iJfjI
4ZTO2fquN+hEEx98FSEqjL5nheDZFJXE9Bha+Du79lIZK5qeTeWjpt2gVHGCj0+7
VndLXSgiHn05LDQqyY0wlpCoszI5XC9ZuPQRTM3tfuxFdYFB8tZwe3eQXaxByLnu
IL3OB7npTIfswTf3ylysFOj9KBWysbDOVbEiI0sjF0j1tOqftc+YE1s8C+YXYPv7
LqSrFdqwNWBkfeOoYF8MJ5/EnqiTVYQIbUYkYKEyPYCCViHo4fwIF66JTl6w4JCU
xQmPJ/kwLzfD/GCxcgAQBZ4ueXTZv8VI4dvgsGApOKH+N3c3qsRNIvy+TiGDT717
dsNWzb9Q07qoolGN6BQo9bTKgfwsUw87KoWR768C//Dq5qnRRReF9IOdkTeYrMLT
h3/x/E549Twx8TFZRO5N16Kflzcg+4chg0W8alocciA2x2TGbBsbbl6r0du4cp4z
Db9z53qYmOs=
',
    ),
  ),
);

?>
