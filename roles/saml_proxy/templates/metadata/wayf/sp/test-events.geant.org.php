<?php

$metadata['https://test-events.geant.org/shibboleth'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://test-events.geant.org/shibboleth',
  'sign_in_url' => 'https://test-events.geant.org/login/',
  'name' => array(
    'en' => 'Events (test)',
  ),
  'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["TAL:federated_user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    90 => array(
      'class' => 'core:AttributeLimit',
      'TAL:federated_user_id', 'eduPersonEntitlement', 'mail', 'givenName', 'sn', 'eduPersonPrincipalName', 'eduPersonTargetedID', 'o', 'telephoneNumber',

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
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SAML/POST',
      'index' => 5,
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SAML/Artifact',
      'index' => 6,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://test-events.geant.org/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID7jCCAlagAwIBAgIJAN7j/a2xDM1IMA0GCSqGSIb3DQEBCwUAMBgxFjAUBgNV
BAMTDXRlc3QtZXZlbnRzMDEwHhcNMTkwMjI2MTIwMjQ5WhcNMjkwMjIzMTIwMjQ5
WjAYMRYwFAYDVQQDEw10ZXN0LWV2ZW50czAxMIIBojANBgkqhkiG9w0BAQEFAAOC
AY8AMIIBigKCAYEAvt2fRS7G/mRlm2NGpi+DQbb3xy+BN42HgZbq27woGOXYCIAK
BYpp3DtiNr5Sce5wE6y9RyNAH8qHgeVtVf+IvbvUju85LTejoN08xcNVWKoup3sV
rV5HEoKBqpHGpZNbVQvF4ZA4tIS5ZSdk4U0rEQ9b8/Qf1LJ0/HqNohlmEKij0Wq0
F9BHE+N+QW5OqT1pXK/EC0YWzuF+b3WKk+Tst+HqZ+4hnwWXQzFRRILFZwy3L2oP
fZEW5KKN/oSYRI04anhhFKaSmn3GFY2JHcFBDWkmG2Irs1jXr22X5r3q4PKtBHeF
rqk/vEagY3ZF3oC1uwtqON4+2LT/h0kyWqMBcERCA5a96Xl3lcd/SCwHGVa2y5rb
/sqZjovRdmDuPcF9hHpQ/hYoSM8w4qj1wmEB6HZCVHmNmec8ybp2o0uj60pukJIk
rSrXDNx9owhDNsRg/6cdu5IKPqSirCRnnPBhuxezuqqETOWaBx5uumJOPbHy0QPy
O4G+cukTiL+uzy3LAgMBAAGjOzA5MBgGA1UdEQQRMA+CDXRlc3QtZXZlbnRzMDEw
HQYDVR0OBBYEFF5nv+iPfaCLJe1UQPiwhI16p/kPMA0GCSqGSIb3DQEBCwUAA4IB
gQABP6Ruya4SuJDSiiZkRDHZ9FTmyCQdXkyAVT5myL5L8GyMvhyGYA/UQgtdqoz0
zycBslhUvUGJdojrPgWChvgRAGEqnYoDycFMsQHZsnF7KcR8/lEr7reXM9yfNMUY
ZvdyKAyQ6yTtMfdNbwHRGmGMZf98hFbri2xH8L+/j/1CQ/iFr19cvfbXeWr+yjHT
0z3Eg2z3iRFQCsAyp8sqIMEb1IKbsWg7w7Mp840Zba+ASrKKt7gEaPiFs1H6jmlh
FHMxqCy0AbC9P1OJlsNB0mhjJcPLEuHl4YnmRuz2OG0z2OUnTUiY56s16cmcKnEJ
9ff4IT3KTkufTNpgg7v56fqJtvkVGp7NsWeG2CtkbfUs5SXHEK/Rrm9ectHwFy5U
S91enoKbMpYXxPUYjJpKj9W4JrAWNAfaplcvYE/NAQIUjiDohu5ESAKlzfcKsWQa
f/ZJf5LF9P4TzZV7EiIetenpfRhlFyPck6ZJFE2cLohDdaU9AjX2AF7Gdcn/KYp8
fBk=',
    ),
  ),
);
