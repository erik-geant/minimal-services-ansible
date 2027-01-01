<?php
$metadata['https://geant.zoom.us'] = array (
    'entityid' => 'https://geant.zoom.us',
    'authproc' => array(

        /*
         * Temporarily disable SFO (2FA with SURFconext) for Zoom.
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
                    in_array("https://geant.zoom.us", $combo["sps"])) {
                    return true;
                }
            }
            ;',
            'authproc' => [
                [
                    'class' => 'core:PHP',
                    'code' => '\SimpleSAML\Logger::info("Skipping SFO (Single Factor Only) for user " .
                    $attributes["sAMAccountName"][0] . " that accessed SP https://geant.zoom.us");'
                ],
            ],
            // For all other users, trigger SFO
            'elseAuthproc' => [
                $sfo_step2,
            ]
        ],
         */

        85 => array(
            'class' => 'core:AttributeLimit',
            'mail',
            'givenName',
            'sn',
            'uid',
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
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://geant.zoom.us/saml/SSO',
            'index' => 0,
            'isDefault' => true,
        ),
        1 => 
        array (
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://geant.zoom.us/saml/SSO',
            'index' => 1,
        ),
    ),
    'SingleLogoutService' => 
    array (
        0 => 
        array (
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://geant.zoom.us/saml/SingleLogout',
            'ResponseLocation' => 'https://geant.zoom.us/saml/SingleLogout',
        ),
        1 => 
        array (
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://geant.zoom.us/saml/SingleLogout',
            'ResponseLocation' => 'https://geant.zoom.us/saml/SingleLogout',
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
            'X509Certificate' => 'MIIGpDCCBYygAwIBAgIJALgK+WmiSbIHMA0GCSqGSIb3DQEBCwUAMIG0MQswCQYD
VQQGEwJVUzEQMA4GA1UECBMHQXJpem9uYTETMBEGA1UEBxMKU2NvdHRzZGFsZTEa
MBgGA1UEChMRR29EYWRkeS5jb20sIEluYy4xLTArBgNVBAsTJGh0dHA6Ly9jZXJ0
cy5nb2RhZGR5LmNvbS9yZXBvc2l0b3J5LzEzMDEGA1UEAxMqR28gRGFkZHkgU2Vj
dXJlIENlcnRpZmljYXRlIEF1dGhvcml0eSAtIEcyMB4XDTE5MDMyNTE5Mzg0MloX
DTIxMDMyNTE5Mzg0MlowNzEhMB8GA1UECxMYRG9tYWluIENvbnRyb2wgVmFsaWRh
dGVkMRIwEAYDVQQDDAkqLnpvb20udXMwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAw
ggEKAoIBAQC2sXxppFTslNAJAAGO5AohvfYwRiIflXQzoGmyMYGe8E/CCw6lNjH7
RYE2pZAbZ5YsdZwfwNt5WU971mC5nYgK0l1WZI46YxwEQVVWAFIq+zgIXq/9KneE
WR7EStG3UXeNDXSri2+oXuUz3gjwqPJg7iuNYGTPQpED3iWr/0WqML3zrWIsKdz7
eSb6Zpiwj5GLvvkYR/Cyn7LgIar/Ztsb+sGrtwtBv+gntM97N2j2wOhytlXLW659
dmTYnpLVCNuYkoiVttf32HGO9t8dIQae7UT2TXTEh2d3uEJM4131BshCv+rRmskh
I/sr0mHeQ1DdIsxM/igbQsfeYNI6dG/TAgMBAAGjggMzMIIDLzAMBgNVHRMBAf8E
AjAAMB0GA1UdJQQWMBQGCCsGAQUFBwMBBggrBgEFBQcDAjAOBgNVHQ8BAf8EBAMC
BaAwOAYDVR0fBDEwLzAtoCugKYYnaHR0cDovL2NybC5nb2RhZGR5LmNvbS9nZGln
MnMxLTEwMTEuY3JsMF0GA1UdIARWMFQwSAYLYIZIAYb9bQEHFwEwOTA3BggrBgEF
BQcCARYraHR0cDovL2NlcnRpZmljYXRlcy5nb2RhZGR5LmNvbS9yZXBvc2l0b3J5
LzAIBgZngQwBAgEwdgYIKwYBBQUHAQEEajBoMCQGCCsGAQUFBzABhhhodHRwOi8v
b2NzcC5nb2RhZGR5LmNvbS8wQAYIKwYBBQUHMAKGNGh0dHA6Ly9jZXJ0aWZpY2F0
ZXMuZ29kYWRkeS5jb20vcmVwb3NpdG9yeS9nZGlnMi5jcnQwHwYDVR0jBBgwFoAU
QMK9J47MNIMwojPX+2yz8LQsgM4wHQYDVR0RBBYwFIIJKi56b29tLnVzggd6b29t
LnVzMB0GA1UdDgQWBBSv/wPnqh51TQY+090kkRO4ts7X2DCCAX4GCisGAQQB1nkC
BAIEggFuBIIBagFoAHYApLkJkLQYWBSHuxOizGdwCjw1mAT5G9+443fNDsgN3BAA
AAFptlzCdAAABAMARzBFAiBgcYt7UA/BO/4uUltz7kjljrTA625pTrgEFPlUnoFF
1wIhALedU/g5XY1ovBJKuN/nGYVE5gnHguW4Kgtx1lGsnmg+AHYA7ku9t3XOYLrh
Qmkfq+GeZqMPfl+wctiDAMR7iXqo/csAAAFptlzE8QAABAMARzBFAiAohCLxEtpu
fB6q3ZNc+g/1QwQFj2ev+1y5neCV1pJrxgIhAK2bKX+Zb/900tXGKjBCiohTDwml
I5d/VyKQgmzzADQUAHYARJRlLrDuzq/EQAfYqP4owNrmgr7YyzG1P9MzlrW2gagA
AAFptlzHuQAABAMARzBFAiAmQa2CvhhrVUnR5N2/FR7Kw5umo0OfM9TuwXRKhwl8
tgIhAJ+gGFm/D5kOyIWDWx4COIAjN+xk+GJ1PeycsnYR7OkoMA0GCSqGSIb3DQEB
CwUAA4IBAQC5t18b5gMRtyJFHR0/ioNxnZntc66hAZjJuynq8UqNOJgDvsKjROwb
ZjJbpWh2fWeLMgpaHnTNcfeia0N7dG6K7kAIZzpb55rxQX7qIbvaJ3C5205r/uds
uj581XFN+sxPvf5gUUDfINuV4tvT/acBM4LgmPnnAUc0yuodEpeExa5Ic61KhniC
wWpCeQlkT2EYPjlOqoBVRu5DVnqs1dZZiZdHqRt3Tt22k0sDdvtQWnVISyGVqqSz
Pxq8YrLDVTA380eaXiYDbxoO1SN+13WucVeJj33PrwkVCAjnLjP1PXcz2E11J8qR
hBUlzoYrtYOIweAwR6ZqmmkMYQtiJbDs',
        ),
    ),
    'validate.authnrequest' => true,
    'saml20.sign.assertion' => true,
);


