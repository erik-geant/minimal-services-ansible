<?php

# Iterate over the 3 environments
foreach(array("", "uat-", "test-") as $v) {
  $metadata["https://{$v}tools.geant.org"] = array (
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    "entityid" => "https://{$v}tools.geant.org",
    "sign_in_url" => "https://{$v}tools.geant.org/portal/protected.jsp",
    "name" => array(
      "en" => "GÉANT Tools portal" . (empty($v)) ? "" : " (" . substr(ucfirst($v), 0, -1) . ")" ,
    ),
    "attributes.NameFormat" => "urn:oasis:names:tc:SAML:2.0:attrname-format:uri",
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
        "givenName",
        "isMemberOf",
      ),

      91 => array(
        "class" => "core:AttributeMap",
          0 => "name2oid",
        ),

    ),

    "contacts" =>
    array (
    ),
    "metadata-set" => "saml20-sp-remote",
    "AssertionConsumerService" =>
    array (
      0 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST",
        "Location" => "https://{$v}tools.geant.org/portal/saml/SSO",
        "index" => 0,
        "isDefault" => true,
      ),
      1 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact",
        "Location" => "https://{$v}tools.geant.org/portal/saml/SSO",
        "index" => 1,
      ),
    ),
    "SingleLogoutService" =>
    array (
      0 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST",
        "Location" => "https://{$v}tools.geant.org/portal/saml/SingleLogout",
      ),
      1 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect",
        "Location" => "https://{$v}tools.geant.org/portal/saml/SingleLogout",
      ),
    ),
    "NameIDFormat" => "urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress",
    "name" =>
    array (
      "en" => "GÉANT Web Presence",
    ),
    "description" =>
    array (
      "en" => "Suite of websites and web applications for GÉANT Project.",
    ),
    "keys" =>
    array (
      0 =>
      array (
        "encryption" => false,
        "signing" => true,
        "type" => "X509Certificate",
        "X509Certificate" => "MIIDsjCCApoCCQCaWIBm8KYntzANBgkqhkiG9w0BAQUFADCBmjELMAkGA1UEBhMCVUsxFzAVBgNV
  BAgMDkNhbWJyaWRnZXNoaXJlMRIwEAYDVQQHDAlDYW1icmlkZ2UxEjAQBgNVBAoMCUdlYW50IEx0
  ZDEMMAoGA1UECwwDU1dEMR4wHAYDVQQDDBV0b29sLXBvcnRhbC5nZWFudC5uZXQxHDAaBgkqhkiG
  9w0BCQEWDXN5c0BnZWFudC5vcmcwHhcNMTUwOTE4MTMyODE1WhcNMjAwOTE2MTMyODE1WjCBmjEL
  MAkGA1UEBhMCVUsxFzAVBgNVBAgMDkNhbWJyaWRnZXNoaXJlMRIwEAYDVQQHDAlDYW1icmlkZ2Ux
  EjAQBgNVBAoMCUdlYW50IEx0ZDEMMAoGA1UECwwDU1dEMR4wHAYDVQQDDBV0b29sLXBvcnRhbC5n
  ZWFudC5uZXQxHDAaBgkqhkiG9w0BCQEWDXN5c0BnZWFudC5vcmcwggEiMA0GCSqGSIb3DQEBAQUA
  A4IBDwAwggEKAoIBAQCw04AihVD4/f2UvPhIPjEz3rdWwPrwZJ5V9nT8oOx1y52Hz09XAy87/wri
  31op37/CAWkMRB1YEbBbU+TrM/QXf8I/7ChCtOBuGy01wqTdkUqWGZGtthwyflKFHhAmhfDpRlak
  EEozL7N8wt6rGJhVIFdJSDege46nzDJkYXHpCKHh02inNqBV4/nQNqtlK2Mbyl4WspPc5mPrEHh6
  xXFG357DprpiQuC8vA1X9dD4M/4IwClBSby9o9Tw8vcJbgxlpksS/lL/GpeRfIe0zcbYALfNpIg/
  ieLhyvOYznJL+YWaDliSLEDydZsLrZ92tySpJiOCDWfqJDrOnuLZTCEpAgMBAAEwDQYJKoZIhvcN
  AQEFBQADggEBAC4j4KiPLrEF7a5A6SQfkTi4sCKrW6BY8RYZaZRMpClsGbqWLKV1gGx2sI64b63Q
  EFSZQr0cuKCr5BBhSUiFzliw7Ak27zot1dHn/1Hah4lzlNXSIdUB+xIVfsyZnq1cF4FfLG1BzXUk
  hh6SjzFPfCwKhNOc7nObqiytHZi2w1JrffFubt9DgcoK7+CfVCGKcrChdbLSPt/rrqMSyJZWk//w
  K8w10EFwAQ2qb8wz5LQe1seyFjVpp7zGkzON521z4V55DFJ+e4zE2k7VgNH501/wHk0hT39za5+Q
  Rl1WQSx8GC69gZHqFbzWsmWyZwrqLiAyUS7b0cWZFTgVDRS27Kc=",
      ),
      1 =>
      array (
        "encryption" => true,
        "signing" => false,
        "type" => "X509Certificate",
        "X509Certificate" => "MIIDsjCCApoCCQCaWIBm8KYntzANBgkqhkiG9w0BAQUFADCBmjELMAkGA1UEBhMCVUsxFzAVBgNV
  BAgMDkNhbWJyaWRnZXNoaXJlMRIwEAYDVQQHDAlDYW1icmlkZ2UxEjAQBgNVBAoMCUdlYW50IEx0
  ZDEMMAoGA1UECwwDU1dEMR4wHAYDVQQDDBV0b29sLXBvcnRhbC5nZWFudC5uZXQxHDAaBgkqhkiG
  9w0BCQEWDXN5c0BnZWFudC5vcmcwHhcNMTUwOTE4MTMyODE1WhcNMjAwOTE2MTMyODE1WjCBmjEL
  MAkGA1UEBhMCVUsxFzAVBgNVBAgMDkNhbWJyaWRnZXNoaXJlMRIwEAYDVQQHDAlDYW1icmlkZ2Ux
  EjAQBgNVBAoMCUdlYW50IEx0ZDEMMAoGA1UECwwDU1dEMR4wHAYDVQQDDBV0b29sLXBvcnRhbC5n
  ZWFudC5uZXQxHDAaBgkqhkiG9w0BCQEWDXN5c0BnZWFudC5vcmcwggEiMA0GCSqGSIb3DQEBAQUA
  A4IBDwAwggEKAoIBAQCw04AihVD4/f2UvPhIPjEz3rdWwPrwZJ5V9nT8oOx1y52Hz09XAy87/wri
  31op37/CAWkMRB1YEbBbU+TrM/QXf8I/7ChCtOBuGy01wqTdkUqWGZGtthwyflKFHhAmhfDpRlak
  EEozL7N8wt6rGJhVIFdJSDege46nzDJkYXHpCKHh02inNqBV4/nQNqtlK2Mbyl4WspPc5mPrEHh6
  xXFG357DprpiQuC8vA1X9dD4M/4IwClBSby9o9Tw8vcJbgxlpksS/lL/GpeRfIe0zcbYALfNpIg/
  ieLhyvOYznJL+YWaDliSLEDydZsLrZ92tySpJiOCDWfqJDrOnuLZTCEpAgMBAAEwDQYJKoZIhvcN
  AQEFBQADggEBAC4j4KiPLrEF7a5A6SQfkTi4sCKrW6BY8RYZaZRMpClsGbqWLKV1gGx2sI64b63Q
  EFSZQr0cuKCr5BBhSUiFzliw7Ak27zot1dHn/1Hah4lzlNXSIdUB+xIVfsyZnq1cF4FfLG1BzXUk
  hh6SjzFPfCwKhNOc7nObqiytHZi2w1JrffFubt9DgcoK7+CfVCGKcrChdbLSPt/rrqMSyJZWk//w
  K8w10EFwAQ2qb8wz5LQe1seyFjVpp7zGkzON521z4V55DFJ+e4zE2k7VgNH501/wHk0hT39za5+Q
  Rl1WQSx8GC69gZHqFbzWsmWyZwrqLiAyUS7b0cWZFTgVDRS27Kc=",
      ),
    ),
    "validate.authnrequest" => true,
    "saml20.sign.assertion" => true,
  );
}
?>
