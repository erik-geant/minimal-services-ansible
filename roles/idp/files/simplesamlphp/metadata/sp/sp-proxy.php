<?php
$metadata['https://terena.org/sp'] = array (
  'SingleLogoutService' => [
    [
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://login.terena.org/wayf/module.php/saml/sp/saml2-logout.php/default-sp',
    ],
  ],

  'authproc' => array(

    10 => [
      'class' => 'core:AttributeAdd',
      'schacHomeOrganization' => 'geant.org',
      'eduPersonAffiliation' => [
        'staff',
        'member',
      ],
      'eduPersonScopedAffiliation' => [
        'staff@geant.org',
        'member@geant.org',
      ],
    ],

    20 => [
        'class' => 'core:PHP',
        'code' => '
            \SimpleSAML\Logger::debug("SP that was tried to access: " . $state[\'saml:RequesterID\'][0]);
        ',
    ],
    // Second Factor Only
    24 => $sfo_step1,

    // Decide whether to do SFO
    // 25 => [
    //     'class' => 'cirrusgeneral:PhpConditionalAuthProcInserter',
    //     // Matrix of GEANT Staff IdP usernames and SPs for which to skip MFA.
    //     // This is configured through a YAML file.
    //     'condition' => '
    //         $skip_mfa_users_sps = yaml_parse_file("/etc/simplesamlphp/skip_mfa.yml");
    //         foreach($skip_mfa_users_sps as $combo) {
    //             if( in_array($attributes["sAMAccountName"][0], $combo["usernames"]) and
    //               in_array($state["saml:RequesterID"][0], $combo["sps"])) {
    //                 return true;
    //             }
    //         }
    //         ;',
    //     'authproc' => [
    //         [
    //             'class' => 'core:PHP',
    //             'code' => '\SimpleSAML\Logger::info("Skipping SFO (Single Factor Only) for user " .
    //                 $attributes["sAMAccountName"][0] . " that accessed SP " .
    //                 $state[\'saml:RequesterID\'][0]);'
    //         ],
    //     ],
    //     // For all other users, trigger SFO
    //     'elseAuthproc' => [
    //         $sfo_step2,
    //         $sfo_step3,
    //     ]
    // ],



    // Important: do NOT send ePTID because that will screw up the AccountLinker on SP Proxy
    // I.e. generating new TAL_ID's - which we do not want
    88 => array(
      'class' => 'core:AttributeLimit',
      'displayName',
      'mail',
      'givenName',
      'sn',
      'description',
      'o',
      'l',
      'uid',
      'eduPersonPrincipalName',
      'eduPersonTargetedID',
      'eduPersonEntitlement',
      'eduPersonAffiliation',
      'eduPersonScopedAffiliation',
    ),
  ),

  'AssertionConsumerService' => [
    [
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
        'Location' => 'https://login.terena.org/wayf/module.php/saml/sp/saml2-acs.php/default-sp',
        'index' => 0,
    ],
    [
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
        'Location' => 'https://login.terena.org/wayf/module.php/saml/sp/saml2-acs.php/default-sp',
        'index' => 1,
    ],
    [
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
        'Location' => 'https://proxy.aai.geant.org/geant/acs/post',
        'index' => 2,
    ],
    [
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
        'Location' => 'https://proxy.acc.aai.geant.org/geant/acs/post',
        'index' => 3,
    ],
  ],

  'name' =>
  array (
    'en' => 'GÉANT Service Provider Proxy',
  ),
/*  'attributes' =>
  array (
    0 => 'urn:oid:1.3.6.1.4.1.5923.1.1.1.10',
    1 => 'urn:oid:1.3.6.1.4.1.5923.1.1.1.6',
    2 => 'urn:oid:1.3.6.1.4.1.5923.1.1.1.1',
    3 => 'urn:oid:0.9.2342.19200300.100.1.3',
    4 => 'urn:oid:2.16.840.1.113730.3.1.241',
    5 => 'urn:oid:2.5.4.4',
    6 => 'urn:oid:2.5.4.42',
),*/
  'description' =>
  array (
    'en' => 'A service provider proxy for all GÉANT federated services',
  ),
  'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
  'OrganizationName' =>
  array (
    'en' => 'GÉANT',
  ),
  'OrganizationDisplayName' =>
  array (
    'en' => 'GÉANT',
  ),
  'OrganizationURL' =>
  array (
    'en' => 'https://www.geant.org/',
  ),
  'contacts' =>
  array (
    0 =>
    array (
      'emailAddress' => 'mailto:aai@geant.org',
      'contactType' => 'technical',
      'givenName' => 'GÉANT AAI team',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'type' => 'X509Certificate',
      'signing' => true,
      'encryption' => true,
      'X509Certificate' => 'MIIDEzCCAfugAwIBAgIUVK+F82GwtN8PMz9RPxdfnRx5O0MwDQYJKoZIhvcNAQELBQAwGTEXMBUGA1UEAwwOR0VBTlQgU1AgcHJveHkwHhcNMjEwMTI1MTczNDEwWhcNMzgwMTE3MTczNDEwWjAZMRcwFQYDVQQDDA5HRUFOVCBTUCBwcm94eTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBALLFNuKX40TSSlY44noROm9q/8Xlxio9EB/7cjR4R9qN/ctsDO+1+Y3cwlo+n5ZHUMubt030xPg/BhPLILY59j+LKePiD8mwdRWTAD9rbRkayBIH+S5Y+mUHkXV41APU9yBzm/72rYx9hjXim8IykJ14ktfpZIDC32xj0ER3V97+rxG8+1HeEdJ/7+NxdSgZ/ueTZzRZjTYvKt6VGNeE4DAG78cF9//ImSr/w26LnoR8WJ0IZPNZPiozgd6/m7zKT8tdV+W72qXtu71oruqOa/QEzMGIhoZWrPV7gbCVw73meyFAPdsN/x8r2E7cYwbEDGeql4rHKfy/TUgG+vPTAQECAwEAAaNTMFEwHQYDVR0OBBYEFL8uwsQZeF1XcPKk0VpKv9xTrOzWMB8GA1UdIwQYMBaAFL8uwsQZeF1XcPKk0VpKv9xTrOzWMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBAHKPB7zlO8D8Hqjsq118QltKDAcWVGWuK9bHSejXSG/qP+pWIiirF5+uVkClr1cPYPBn6P6RDRrOTXCfRRooZBhHijSHwK8qXHn2I6JytWWFeKUmXatSiW1pkiH/6PLRqc4cGRFd+YiwhWJ16QOEm2f4dC7cK6FSeq2yh+6uIRfxvRchkVunVlwd0Nyf2ZVJo6wjeuNgB2gkPx7ddLjMWQ0zHDncI9EJ6rBUZKDw/57R/ZsZmrx/2dDRn/wEuI4naEZ+Zx7D3Q5JuaHlUSLVh4w1IfMGy+jFdppOZoWFvNKK7QLLqOENDjOfLsKi6bt37zZFZKiO3O5WRm7iWvDIaf4=',
    ),
    1 =>
    array (
      'type' => 'X509Certificate',
      'signing' => true,
      'encryption' => false,
      'X509Certificate' => 'MIIEkjCCA3qgAwIBAgIJAL90CxMEVb/kMA0GCSqGSIb3DQEBBQUAMIGMMQswCQYDVQQGEwJOTDELMAkGA1UECBMCTkgxEjAQBgNVBAcTCUFtc3RlcmRhbTEPMA0GA1UEChMGVEVSRU5BMQwwCgYDVQQLEwNJVFMxHjAcBgNVBAMTFWh0dHBzOi8vdGVyZW5hLm9yZy9zcDEdMBsGCSqGSIb3DQEJARYOYWFpQHRlcmVuYS5vcmcwHhcNMTEwMTEyMTUyNjM4WhcNMjEwMTExMTUyNjM4WjCBjDELMAkGA1UEBhMCTkwxCzAJBgNVBAgTAk5IMRIwEAYDVQQHEwlBbXN0ZXJkYW0xDzANBgNVBAoTBlRFUkVOQTEMMAoGA1UECxMDSVRTMR4wHAYDVQQDExVodHRwczovL3RlcmVuYS5vcmcvc3AxHTAbBgkqhkiG9w0BCQEWDmFhaUB0ZXJlbmEub3JnMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAwTxx8JBWSpBJiZgdvGOJDXLwaE29Opx1CBbIrYHm47Oy4btsf0BzCmfdSPDlydDm6//355hsQU8BgIh/waEwFZZCg/XyzrJEXCDTZBm1H210aT7FNp356azqKOO1bYWcku0xpFOWWf3jCIkjtOiTkbl12Tw7Y+zJRhV2+jleC5td3JxZ6k1qotgN+1cGwZ2Tv2HhSNeMC4QsGOyBqeP+7B1CLFqFZSiLWGVqcZi0fGkXf+SrTSEH/kLzdciEg2EePyQPcLCKNz9RiIhSmsLE/Rr1ksOvZGmyWFe7YsPyJOLsNyYcZTufDVwpl9fDuJdYy2GdMT1kSNNOpZXZ7QcgYwIDAQABo4H0MIHxMB0GA1UdDgQWBBQ6tVqjpKC8+30XF/qWlaZ3fUKTvDCBwQYDVR0jBIG5MIG2gBQ6tVqjpKC8+30XF/qWlaZ3fUKTvKGBkqSBjzCBjDELMAkGA1UEBhMCTkwxCzAJBgNVBAgTAk5IMRIwEAYDVQQHEwlBbXN0ZXJkYW0xDzANBgNVBAoTBlRFUkVOQTEMMAoGA1UECxMDSVRTMR4wHAYDVQQDExVodHRwczovL3RlcmVuYS5vcmcvc3AxHTAbBgkqhkiG9w0BCQEWDmFhaUB0ZXJlbmEub3JnggkAv3QLEwRVv+QwDAYDVR0TBAUwAwEB/zANBgkqhkiG9w0BAQUFAAOCAQEAn+06i7zZE7MjuB68gCaNvnCkrgfumi4PWiP6kaE6+LU2MTbxdFyoSAoKh6Ft9TDi+8ANAsn5jRQ5xLUE4YoVbub/KufMwdlX0zO9i+Q//npDTFESnWsiMi7DHg/av1LtzrYYZvE2E1e5c/7wo/axx8Bk7qsE9YXFRs372vDkDwOGSkLbRtgwdCUX47CE/fXvccPDHH217XMed2cVOGFjQgidsFZlJbSfSvQjWYw5LIE0wo9RtsEu5I3WAIar8Wr6/nhVOgIBUStpcw94GwlPxLywfij5CJ9HT+sN2SOj4YmKPBtcwHI75uNZp7XRy85jRjrvhahg5baIQ0u3aL8aMA==',
    ),
  ),
  'redirect.validate' => true,
);

?>
