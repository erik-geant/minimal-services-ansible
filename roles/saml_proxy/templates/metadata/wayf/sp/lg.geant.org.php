<?php

$metadata['https://lg.geant.org/saml'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://lg.geant.org/saml',
  'sign_in_url' => 'https://lg.geant.org/authenticate',
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
        "class" => "core:PHP",
        "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
      ),

    {% include 'metadata/grouper.php.j2' %},

    90 => array(
        "class" => "core:AttributeLimit",
        "uid",
        "mail",
        "givenName",
        "sn",
        "isMemberOf",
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
      'Location' => 'https://lg.geant.org/saml/SSO',
      'index' => 0,
      'isDefault' => true,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://lg.geant.org/saml/SSO',
      'index' => 1,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://lg.geant.org/saml/SingleLogout',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://lg.geant.org/saml/SingleLogout',
    ),
  ),
  'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID4zCCAsugAwIBAgIUZwmpj0C/ZjAsq0IhghYsZ8aB8j0wDQYJKoZIhvcNAQEL
BQAwgYAxCzAJBgNVBAYTAlVLMRcwFQYDVQQIDA5DYW1icmlkZ2VzaGlyZTESMBAG
A1UEBwwJQ2FtYnJpZGdlMQ4wDAYDVQQKDAVHZWFudDEWMBQGA1UEAwwNbG9va2lu
Zy1nbGFzczEcMBoGCSqGSIb3DQEJARYNc3dkQGdlYW50Lm9yZzAeFw0xOTEyMTcx
MjMwMjVaFw0yOTEyMTQxMjMwMjVaMIGAMQswCQYDVQQGEwJVSzEXMBUGA1UECAwO
Q2FtYnJpZGdlc2hpcmUxEjAQBgNVBAcMCUNhbWJyaWRnZTEOMAwGA1UECgwFR2Vh
bnQxFjAUBgNVBAMMDWxvb2tpbmctZ2xhc3MxHDAaBgkqhkiG9w0BCQEWDXN3ZEBn
ZWFudC5vcmcwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQDPha0+S2dh
sQpfqldzYQKz0dqqcOBBHYpF0Uj+J5aYNkoZZm/iytakUXVcNWxfrqYR/1m8+8DZ
z165VuUDxNbdo0kDsmv6U2WdWDDepaL7tEuKjpMjj1qS7iUBiDplAI9rdyKD4Df/
YhIULRI8IysXh167ocBv5kjfLSP0xBhSNjtO+c+2csjIzIC1QyxOrZCoKllGTnf0
BUWnnIhETgi6w3z53UqYgFmv1GQuPyps3z0t+8ChNOFfnRxpPStzrJGKPqaGUNXD
D3gVsDdyYX3oGnYqOCZ1wjdaZ8AcnrrOfuFAJGHe7Hu8YzKJqHO7cGN2QJjP7luW
1/wuWgSaPaxNAgMBAAGjUzBRMB0GA1UdDgQWBBRnjR4ISNJ5J6oji9HPap75dDta
EDAfBgNVHSMEGDAWgBRnjR4ISNJ5J6oji9HPap75dDtaEDAPBgNVHRMBAf8EBTAD
AQH/MA0GCSqGSIb3DQEBCwUAA4IBAQA1KW15oXAD9Ce8GHVzdOavokuqbchJEMmN
ssD8Af19LCZixjQ93cg31n1AbKjwUuL0iqjC50/kriG+2beeU9DUf6L1T0gqRsu5
3yuOogb9vWn0dLWh9O3/jKP998BOlMsn6418MCpKJHxii3Ur+Kg3Ru8E2zjVYz0D
5krmI9AZ+uACLaxkUbUlLqrxeSqyZ4OJpgt2tdwluzwSU3XY/38niTRoCLlUX/53
kb16UGStkQtWvzWalf4K9a2MSPh9H2lBo1G57Y8VY7e4RlqCSPdkQN1rm/LLGBRe
v9g6W/w/gQBBiEV/WpSw4pZX9FS20KcCVb7ZvK3v7CWgeV/TJl+L',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID4zCCAsugAwIBAgIUZwmpj0C/ZjAsq0IhghYsZ8aB8j0wDQYJKoZIhvcNAQEL
BQAwgYAxCzAJBgNVBAYTAlVLMRcwFQYDVQQIDA5DYW1icmlkZ2VzaGlyZTESMBAG
A1UEBwwJQ2FtYnJpZGdlMQ4wDAYDVQQKDAVHZWFudDEWMBQGA1UEAwwNbG9va2lu
Zy1nbGFzczEcMBoGCSqGSIb3DQEJARYNc3dkQGdlYW50Lm9yZzAeFw0xOTEyMTcx
MjMwMjVaFw0yOTEyMTQxMjMwMjVaMIGAMQswCQYDVQQGEwJVSzEXMBUGA1UECAwO
Q2FtYnJpZGdlc2hpcmUxEjAQBgNVBAcMCUNhbWJyaWRnZTEOMAwGA1UECgwFR2Vh
bnQxFjAUBgNVBAMMDWxvb2tpbmctZ2xhc3MxHDAaBgkqhkiG9w0BCQEWDXN3ZEBn
ZWFudC5vcmcwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQDPha0+S2dh
sQpfqldzYQKz0dqqcOBBHYpF0Uj+J5aYNkoZZm/iytakUXVcNWxfrqYR/1m8+8DZ
z165VuUDxNbdo0kDsmv6U2WdWDDepaL7tEuKjpMjj1qS7iUBiDplAI9rdyKD4Df/
YhIULRI8IysXh167ocBv5kjfLSP0xBhSNjtO+c+2csjIzIC1QyxOrZCoKllGTnf0
BUWnnIhETgi6w3z53UqYgFmv1GQuPyps3z0t+8ChNOFfnRxpPStzrJGKPqaGUNXD
D3gVsDdyYX3oGnYqOCZ1wjdaZ8AcnrrOfuFAJGHe7Hu8YzKJqHO7cGN2QJjP7luW
1/wuWgSaPaxNAgMBAAGjUzBRMB0GA1UdDgQWBBRnjR4ISNJ5J6oji9HPap75dDta
EDAfBgNVHSMEGDAWgBRnjR4ISNJ5J6oji9HPap75dDtaEDAPBgNVHRMBAf8EBTAD
AQH/MA0GCSqGSIb3DQEBCwUAA4IBAQA1KW15oXAD9Ce8GHVzdOavokuqbchJEMmN
ssD8Af19LCZixjQ93cg31n1AbKjwUuL0iqjC50/kriG+2beeU9DUf6L1T0gqRsu5
3yuOogb9vWn0dLWh9O3/jKP998BOlMsn6418MCpKJHxii3Ur+Kg3Ru8E2zjVYz0D
5krmI9AZ+uACLaxkUbUlLqrxeSqyZ4OJpgt2tdwluzwSU3XY/38niTRoCLlUX/53
kb16UGStkQtWvzWalf4K9a2MSPh9H2lBo1G57Y8VY7e4RlqCSPdkQN1rm/LLGBRe
v9g6W/w/gQBBiEV/WpSw4pZX9FS20KcCVb7ZvK3v7CWgeV/TJl+L',
    ),
  ),
  'validate.authnrequest' => true,
  'saml20.sign.assertion' => true,
);

?>
