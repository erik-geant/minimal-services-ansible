<?php
$metadata['urn:federation:MicrosoftOnline'] = array (
  'entityid' => 'urn:federation:MicrosoftOnline',
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  // These are to be used in the overview page.
  // See https://wiki.geant.org/display/aai/Registering+services+with+the+GEANT+SAML+proxy

  'description' => 'Microsoft Online - hooking Azure into GEANT infrastructure.',

  'url' => 'https://nexus.microsoftonline-p.com/federationmetadata/saml20/federationmetadata.xml',

  'contacts' =>
  array (
    0 =>
    array (
      'contactType' => 'technical',
      'givenName' => 'SWD',
      'emailAddress' =>
      array (
        0 => 'mailto:swd@geant.org',
      ),
    ),
  ),


  // Bag of attributs
  // This should be standardised, and included from a template
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    {% include 'metadata/grouper.php.j2' %},

    90 => array(
      'class' => 'core:AttributeLimit',
      'uid',
      'mail',
      'displayName',
      'isMemberOf',
    ),
    91 => array(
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
      'Location' => 'https://login.microsoftonline.com/login.srf',
      'index' => 0,
      'isDefault' => true,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://login.microsoftonline.com/login.srf',
      'index' => 1,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://login.microsoftonline.com/login.srf',
      'index' => 2,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://login.microsoftonline.com/login.srf',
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
      'X509Certificate' => 'MIIC/TCCAeWgAwIBAgIQF9xAVqfHt7dNSOnsMKYLDjANBgkqhkiG9w0BAQsFADApMScwJQYDVQQDEx5MaXZlIElEIFNUUyBTaWduaW5nIFB1YmxpYyBLZXkwHhcNMTkwNjE4MDAwMDAwWhcNMjEwNjE4MDAwMDAwWjApMScwJQYDVQQDEx5MaXZlIElEIFNUUyBTaWduaW5nIFB1YmxpYyBLZXkwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQDLwL+mOk+zhgjHPFiZuDaU7coCOMkYyJyWS2B2KWYx7BMmy+SBSlFvvDHIiMXeLnv9DiUnQXtjClZXNqEo2amM/KdXfnCUlwdnqGa89TbB8kM6aBQKCh5Up7vejD+KRpPcOK7DqxWnm037zNKH+6liwRMUD/+lkBODoG1/ThuBVM0Kr1Oowfnkb4JYeF5xZk+2+ThR2dcQzdsz8dBW1GpGopdoM5G1amVhoRPBeNlYUqf0JUPE36Dx0iCmeXX00HTR2gd+/DJFVe34l/VxL4cqufmRcqWHy7axonbpt8svjAervGgueF5W/BVGcO4eVwFzFfnAz7bSaH/zbsNnQkFtAgMBAAGjITAfMB0GA1UdDgQWBBQlxmu/Hj1qB2A306p0Sz9up711AjANBgkqhkiG9w0BAQsFAAOCAQEAEhb+i+J69DvzCTfmC0Mn+uSGzBaW0ksMZNjM8/p/RFueytNo8/DY6TUb9W8l/HSVON782iGG7hIsG68RUIZ5q+/WAB9iBvKkKv5aGZ0bK/eD5boHwBwMa3udTjU68Vkai0A7naISEh22h+lQPvKiftCEzK1x9j2FoAXEMhACnpTwRrrj3SsJXCsMaOKcVw7sCmM4/4wD5I1+dfMSe85rSEzzUCDcCMEg67sBKdO2CFK1GoH21ttrz1CV+xt8Pn9a488kgsp2ZyU+yixS59CrM7onEzt1R4miXWAJAtydNHAmmbgKrTxqf67fEXFcrlFAHexi6vvINZWZPD6+J+q6xg==',
    ),
    1 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDYDCCAkigAwIBAgIJAMkTRrgd+CoIMA0GCSqGSIb3DQEBCwUAMCkxJzAlBgNVBAMTHkxpdmUgSUQgU1RTIFNpZ25pbmcgUHVibGljIEtleTAeFw0xNjEyMDYyMjA2MjlaFw0yMTEyMDUyMjA2MjlaMCkxJzAlBgNVBAMTHkxpdmUgSUQgU1RTIFNpZ25pbmcgUHVibGljIEtleTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAN4SBAyO92gibTP+qXxrc/+OVG/kznAlMf4VW+jCakTjHYh3m+WzWa0HI0ZmQX1O7roZMTWGjLQFpSA8BaTnHPxYgdK48wkdVIMeCPDeqvgZfZsuPIP57MjJb/v0X6PlHU6X2L/SWfNCGVjWwbL+LdwWIPdVN9jhCuh99UHGHZ0Be5sZLqg2sBildMUwqKnj5V+Gv9w4ZqSaF5jz7SzSm5d+a9A9CrX70q1ynZSMsgtsLJ1+spscCJD+hfMVTL8hqDUQBxoPS5AvnPC9iSkUYDsyOzhm1pIpTgb6SrZ59IF/MKsGINM0hHRaRs7gxg+V0Sy4VA6gVLJlSM7JIKCHG/sCAwEAAaOBijCBhzAdBgNVHQ4EFgQUzSeR6iod/rh1A50s/s8c91qBYtYwWQYDVR0jBFIwUIAUzSeR6iod/rh1A50s/s8c91qBYtahLaQrMCkxJzAlBgNVBAMTHkxpdmUgSUQgU1RTIFNpZ25pbmcgUHVibGljIEtleYIJAMkTRrgd+CoIMAsGA1UdDwQEAwIBxjANBgkqhkiG9w0BAQsFAAOCAQEA0xjNKxnEDYiMoiUOqm1i3fjBEW348eTpkRbHmJizHrnnaLEQn+8JOqSmMntDRd9iuk+/GOR4ALJEJ6LuKvRUK5/cc79nN2Muq0cnGPHu6OhVsBLRG/UnPnrwtuLTwuxso5d9oZ3QckRE+yKlc8fYFhOWe43lGKb8PTlveZcZ7y0eJ5gFOMhM5AuwjWFvR/GiiQ3JTEvqM/MoCHE/+4+VvE6AYg5+AI/LF0kYFP8f9aazqoBjljDj40+IMkj6LGkdoSKqx2SnT0F9VgPX9E/ffrIOhyj+jwkA4M7sXaFoVs8cLdLurTVSjMuEvquO3lHbPunOXBPv029oTSEsV4ArsQ==',
    ),
  ),
  'saml20.sign.assertion' => true,
);


?>
