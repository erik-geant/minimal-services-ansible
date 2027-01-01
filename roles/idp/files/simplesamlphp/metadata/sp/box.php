<?php
$metadata['box.net'] = [
    'entityID' => 'box.net',
    'authproc' => [

        /*
         * Temporarily disable SFO (2FA with SURFconext) for Box.
         *
        // Prepare SFO attribute
        24 => $sfo_step1,


        // Decide whether to do SFO
        25 => [
            'class' => 'cirrusgeneral:PhpConditionalAuthProcInserter',
            // Matrix of GEANT Staff IdP usernames and SPs for which to skip MFA.
            // This is configured through a YAML file.
            'condition' => '
            $skip_mfa_users_sps = yaml_parse_file("/etc/simplesamlphp/skip_mfa.yml");
            foreach($skip_mfa_users_sps as $combo) {
                if( in_array($attributes["sAMAccountName"][0], $combo["usernames"]) and
                  in_array("box.net", $combo["sps"])) {
                    return true;
                }
            }
            ;',
            'authproc' => [
                [
                    'class' => 'core:PHP',
                    'code' => '\SimpleSAML\Logger::info("Skipping SFO (Single Factor Only) for user " .
                        $attributes["sAMAccountName"][0] . " that accessed SP box.net");'
                ],
            ],
            // For all other users, trigger SFO
            'elseAuthproc' => [
                $sfo_step2,
            ]
        ],

        // We do not need step3 (the forwarding of the AuthnContextClassRef), because
        // this SP does not need/use this information.
        // 26 => $sfo_step3,
         */

        80 => [
            'class' => 'core:PHP',
            'code' => '
            if(isset($attributes["groups"])) {
                $attributes["boxGroups"] = [];
                foreach($attributes["groups"] as $group) {
                    if(preg_match(\'/^CN=GNT-([^,]*),/\', $group, $matches)) {
                        \SimpleSAML\Logger::debug("Box group detected: " . $matches[1]);
                        $attributes["boxGroups"][] = $matches[1];
                    }
                }
            }',
        ],

        85 => [
            'class' => 'core:AttributeLimit',
            'mail',
            'givenName',
            'sn',
            'boxGroups',
            'uid',
        ],
    ],
    'contacts' =>
    [
        0 =>
        [
            'contactType' => 'administrative',
            'company' => 'Box.net',
            'givenName' => 'Box',
            'surName' => 'Support',
            'emailAddress' =>
            [
                0 => 'business-support@box.com',
            ],
        ],
    ],
    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' =>
    [
        0 =>
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://sso.services.box.net/sp/ACS.saml2',
            'index' => 0,
            'isDefault' => true,
        ],
        1 =>
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
            'Location' => 'https://sso.services.box.net/sp/ACS.saml2',
            'index' => 1,
        ],
        2 =>
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
            'Location' => 'https://sso.services.box.net/sp/ACS.saml2',
            'index' => 2,
        ],
    ],
    'SingleLogoutService' =>
    [
        0 =>
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://sso.services.box.net/sp/SLO.saml2',
        ],
        1 =>
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://sso.services.box.net/sp/SLO.saml2',
        ],
        2 =>
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
            'Location' => 'https://sso.services.box.net/sp/SLO.saml2',
        ],
        3 =>
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
            'Location' => 'https://sso.services.box.net/sp/SLO.ssaml2',
        ],
    ],
    'keys' =>
    [
        0 =>
        [
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIDFDCCAfygAwIBAgIGAT9isgqtMA0GCSqGSIb3DQEBBQUAMEoxCzAJBgNVBAYTAlVTMQswCQYDVQQIEwJDQTESMBAGA1UEBxMJTG9zIEFsdG9zMQwwCgYDVQQKEwNCb3gxDDAKBgNVBAMTA0JveDAgFw0xMzA2MjAxNzQ2NDJaGA8yMDUzMDYxMDE3NDY0MlowSjELMAkGA1UEBhMCVVMxCzAJBgNVBAgTAkNBMRIwEAYDVQQHEwlMb3MgQWx0b3MxDDAKBgNVBAoTA0JveDEMMAoGA1UEAxMDQm94MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAslc1cDScqOy32qc4zDJN7Bkjvb3EnAFpS5AuU16Iw3NmtwJfTWJwx7qnyWd+MBzsOEypI7PaA/2KXELFN1qXwdfSVKegv0tJ/sKCQKBJS/7MVHvTpv3Oy9GxMU0RsJud1KdjZk3Z1NFY/BAEx4lisnkD9X84dIjBHjH4Gm4iApcHVeIOE1hVr3rn3X4b4qNB6RTCdCw5DkSieIjru/rzWr7lDR1xNLZh742bzNM5cktKM0hn8u9xJN+voY5t1/YHpFUSM221/p+11V8e/CGX/wBEAJWcOFpPycaEnfuep5ccA1xxYek5o0VI7y4jjVdgxgVV7EERS1G6XEkxrxudawIDAQABMA0GCSqGSIb3DQEBBQUAA4IBAQCBBXHaruJu/R9NaBKWMskliaR0KtrLFT41C6FUw7XXznvmnNGfY6eyMeAt/BkqXFqBfAPt86GtJUk2W/RfeKQEs1kABkicxxw8GiujXZffi8qFz4jdt1rX6m7nA2ZJojj3E4hhsTjNF5scvnSfs5UxyoWvg4YNSa0DcoWoCQnFD7KpYow29BaTc/Jbyasx5XnMdFAEYTi0JjNtt/LHQ3cfWYj0PZ7+3gmwNfbRsh3wMUU+Ia2yUBZhP0wfkTMR70lt7RIFCE2Gp/CL7mmatHTkd5yqEcRtkbjvCJcpqsD3ri7WBIg2dGEphsf2gqSUEgTDyfBNnBpGWAIwlHrfpJBu',
        ],
    ],
];

