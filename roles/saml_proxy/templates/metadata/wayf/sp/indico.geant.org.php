<?php
$metadata['https://indico.geant.org/shibboleth'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://indico.geant.org/shibboleth',
  'name' => array(
    'en' => 'Indico.geant.org (production)',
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
      #'TAL:federated_user_id', 'email', 'fname', 'lname', 'fullname', 'organisation', 'country',
      #'TAL:federated_user_id', 'urn:oid:1.3.6.1.4.1.5923.1.1.1.6',
      #'TAL:federated_user_id', 'eduPersonPrincipalName',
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
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SAML/POST',
      'index' => 5,
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SAML/Artifact',
      'index' => 6,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://indico.geant.org/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEHDCCAoSgAwIBAgIJAMIAgzyDJQTYMA0GCSqGSIb3DQEBCwUAMBsxGTAXBgNV
BAMTEGluZGljby5nZWFudC5vcmcwHhcNMTgxMDA4MTQ1NTU4WhcNMjExMDA3MTQ1
NTU4WjAbMRkwFwYDVQQDExBpbmRpY28uZ2VhbnQub3JnMIIBojANBgkqhkiG9w0B
AQEFAAOCAY8AMIIBigKCAYEA3MKggebK/mf338kZgLJVaKg0bOnEi47X2D9rZCco
QJNSxqmRjv3wrh+No/BzpNTV65C+v4eUZ7J1/NBAR9ktdVbPk3L/b/0tD7rtD9Vj
3GQp58IXRGsxFWEtr0LjJurQyy/9fZmZqshQnFwBIP/hQPwZsabYoKBBIinn4t0c
oYYf0W8LcYH8r+hsIFvnBMB32K5n4ifzM2DjSx9Cb3u4b7QCEQ0ThXSice5Ivq1J
7JCw8yhq/KYI3fsoBjollH+sNxrvUpHVXzwIOpI7UObIrh+CCdbQWqLOXyK5w0mU
BnajiGB+WIg5k2mQR5EheiGfPIixgE4tckBmEcpMJfZPz21PBMRRnBu7y4RBjBBx
Y40RDT29zFKbJRuJomc/r/Ls/MNXj7f0XswEFVAx5mKy2H2SEtxSMJNcYccfAgUP
m2qriSeSvJ5xGcj8/BSe6gXq/CN39t8VQYwjKhv1YgokT/jCqx5qxyvuvEgsyqLJ
qDdi2A11xmbtU3d9rRHLLQbJAgMBAAGjYzBhMEAGA1UdEQQ5MDeCEGluZGljby5n
ZWFudC5vcmeGI2h0dHBzOi8vaW5kaWNvLmdlYW50Lm9yZy9zaGliYm9sZXRoMB0G
A1UdDgQWBBQKkV6IWjSgVTtWUZ9K+v3bFu/b2DANBgkqhkiG9w0BAQsFAAOCAYEA
HYkYTFrjAW5diY1kSMjm24Rp+X1OoeKqUKQwGA1iGLecg1YuAjtiiv2vgukFvCf0
EakLKKuORj3NBomUBh3078F2bLkHZD7jj59LaO7i5edyAEeatRSEXfnCiVftZmHW
1RY4hQkk/Z7U0ZfRCUzb5jDR6oSu4Yxi7S3jHJ0UVSrh+/agqsq2z7FsxzQR5V1r
5Rxl17Jp/JVlDZcTYBzelCHgEUyC7gblpVgMS25Lt2iq71V6bC3WTxGVuoLwYYCF
hKescyB0EVdZYer6YGnN05z8jiGcSPTp27fq8m/BT1ToPBo0HfkLNzDTfz4CHlAy
fMBiL/Q0aPJLqVKK+zmVWSE6Ph6vaMxQRSqrmVJ3GREBncofYDo0LuZaQZ/yAD85
NQI9hHX84nChN/KFB1qp+6B9cZ6XFw9LWk/yN/nxaxeJlPuVv9stzbL5ICm0mIc4
QbBmd+hZHqZ5NGETDdQfcWrpUm+tI97X71ZT1BTQbZ4j2HozNoXF6Vpo56xPiIzA
',
    ),
  ),
);
