<?php
// {{ ansible_managed }}

$metadata['https://{{ saml_proxy_fqdns[0] }}/bridge/google'] = [
    'metadata-set' => 'saml20-idp-hosted',
    'entityid' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/google',
    'tags' => [
        'all',
        'socialnet'
    ],
    'name' => [
        'en' => 'Google',
    ],
    'authproc' => [
        50 => [
            'class' => 'core:AttributeCopy',
            'uid' => 'eduPersonPrincipalName',
        ],
    ],
    'SingleSignOnService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            // 'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleSignOnService',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleSignOnService?entityID=https://{{ saml_proxy_fqdns[0] }}/bridge/google',
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleLogout',
        ],
    ],
    'NameIDFormat' => [
        'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
    ],
    'contacts' => [
        [
            'emailAddress' => 'mailto:aai@geant.org',
            'givenName' => 'GÉANT AAI team',
            'contactType' => 'technical',
        ],
    ],
    'certData' => 'MIICATCCAWoCCQDGAsjWOANSVDANBgkqhkiG9w0BAQUFADBFMQswCQYDVQQGEwJBVTETMBEGA1UECBMKU29tZS1TdGF0ZTEhMB8GA1UEChMYSW50ZXJuZXQgV2lkZ2l0cyBQdHkgTHRkMB4XDTEwMDkwODE3MjkyOFoXDTM4MDEyMzE3MjkyOFowRTELMAkGA1UEBhMCQVUxEzARBgNVBAgTClNvbWUtU3RhdGUxITAfBgNVBAoTGEludGVybmV0IFdpZGdpdHMgUHR5IEx0ZDCBnzANBgkqhkiG9w0BAQEFAAOBjQAwgYkCgYEA4Ozms2snGU2uN2mFRL98BZPfkNHdEhObdrfBK9Yle6N3HZAJlrXfkug2sjX2lT+MwPHsuLzHVnKU7cWPTgrCeFnchCaCDOIJypsvqliCju+LEj2sAH6I55MKzItCWZ7TBgR19dxj3QFGjwn1xHt8rP23va0bOJh1dYAPiaHh7VECAwEAATANBgkqhkiG9w0BAQUFAAOBgQCPS745YvMflNUq/xYmW/abABGU7kagtKsaGCsjtIE1tgdAZxlwGDdwMxkmv0Ebq/LBEx8dCEpCfkQ5FOsmXgU8G8hKVTejncqF/QeHNJm+0TbKJAnE0uGfblp4R4eoZ8fnuFwWyYW192g4X/lTraCGMw4IpN9uaef7O7gvdE8wxA==',
];

$metadata['https://{{ saml_proxy_fqdns[0] }}/bridge/linkedin'] = [
    'metadata-set' => 'saml20-idp-hosted',
    'entityid' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/linkedin',
    'tags' => [
        'all',
        'socialnet'
    ],
    'name' => [
        'en' => 'Linkedin',
    ],
    'authproc' => [
        50 => [
            'class' => 'core:AttributeCopy',
            'uid' => 'eduPersonPrincipalName',
        ],
    ],
    'SingleSignOnService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            // 'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleSignOnService',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleSignOnService?entityID=https://{{ saml_proxy_fqdns[0] }}/bridge/linkedin',
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleLogout',
        ],
    ],
    'NameIDFormat' => [
        'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
    ],
    'contacts' => [
        [
            'emailAddress' => 'mailto:aai@geant.org',
            'givenName' => 'GÉANT AAI team',
            'contactType' => 'technical',
        ],
    ],
    'certData' => 'MIICATCCAWoCCQDGAsjWOANSVDANBgkqhkiG9w0BAQUFADBFMQswCQYDVQQGEwJBVTETMBEGA1UECBMKU29tZS1TdGF0ZTEhMB8GA1UEChMYSW50ZXJuZXQgV2lkZ2l0cyBQdHkgTHRkMB4XDTEwMDkwODE3MjkyOFoXDTM4MDEyMzE3MjkyOFowRTELMAkGA1UEBhMCQVUxEzARBgNVBAgTClNvbWUtU3RhdGUxITAfBgNVBAoTGEludGVybmV0IFdpZGdpdHMgUHR5IEx0ZDCBnzANBgkqhkiG9w0BAQEFAAOBjQAwgYkCgYEA4Ozms2snGU2uN2mFRL98BZPfkNHdEhObdrfBK9Yle6N3HZAJlrXfkug2sjX2lT+MwPHsuLzHVnKU7cWPTgrCeFnchCaCDOIJypsvqliCju+LEj2sAH6I55MKzItCWZ7TBgR19dxj3QFGjwn1xHt8rP23va0bOJh1dYAPiaHh7VECAwEAATANBgkqhkiG9w0BAQUFAAOBgQCPS745YvMflNUq/xYmW/abABGU7kagtKsaGCsjtIE1tgdAZxlwGDdwMxkmv0Ebq/LBEx8dCEpCfkQ5FOsmXgU8G8hKVTejncqF/QeHNJm+0TbKJAnE0uGfblp4R4eoZ8fnuFwWyYW192g4X/lTraCGMw4IpN9uaef7O7gvdE8wxA==',
];


$metadata['https://{{ saml_proxy_fqdns[0] }}/bridge/bitbucket'] = [
    'metadata-set' => 'saml20-idp-hosted',
    'entityid' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/bitbucket',
    'tags' => [
        'all',
        'socialnet'
    ],
    'name' => [
        'en' => 'Bitbucket',
    ],
    'authproc' => [
        50 => [
            'class' => 'core:AttributeCopy',
            'uid' => 'eduPersonPrincipalName',
        ],
    ],
    'SingleSignOnService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            // 'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleSignOnService',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleSignOnService?entityID=https://{{ saml_proxy_fqdns[0] }}/bridge/bitbucket',
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/bridge/module.php/saml/idp/singleLogout',
        ],
    ],
    'NameIDFormat' => [
        'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
    ],
    'contacts' => [
        [
            'emailAddress' => 'mailto:aai@geant.org',
            'givenName' => 'GÉANT AAI team',
            'contactType' => 'technical',
        ],
    ],
    'certData' => 'MIICATCCAWoCCQDGAsjWOANSVDANBgkqhkiG9w0BAQUFADBFMQswCQYDVQQGEwJBVTETMBEGA1UECBMKU29tZS1TdGF0ZTEhMB8GA1UEChMYSW50ZXJuZXQgV2lkZ2l0cyBQdHkgTHRkMB4XDTEwMDkwODE3MjkyOFoXDTM4MDEyMzE3MjkyOFowRTELMAkGA1UEBhMCQVUxEzARBgNVBAgTClNvbWUtU3RhdGUxITAfBgNVBAoTGEludGVybmV0IFdpZGdpdHMgUHR5IEx0ZDCBnzANBgkqhkiG9w0BAQEFAAOBjQAwgYkCgYEA4Ozms2snGU2uN2mFRL98BZPfkNHdEhObdrfBK9Yle6N3HZAJlrXfkug2sjX2lT+MwPHsuLzHVnKU7cWPTgrCeFnchCaCDOIJypsvqliCju+LEj2sAH6I55MKzItCWZ7TBgR19dxj3QFGjwn1xHt8rP23va0bOJh1dYAPiaHh7VECAwEAATANBgkqhkiG9w0BAQUFAAOBgQCPS745YvMflNUq/xYmW/abABGU7kagtKsaGCsjtIE1tgdAZxlwGDdwMxkmv0Ebq/LBEx8dCEpCfkQ5FOsmXgU8G8hKVTejncqF/QeHNJm+0TbKJAnE0uGfblp4R4eoZ8fnuFwWyYW192g4X/lTraCGMw4IpN9uaef7O7gvdE8wxA==',
];

{% if saml_proxy_environment == 'acc' %}
# This metadata can be found on {{ saml_proxy_guestidp_entity_id }}module.php/admin/federation
$metadata['{{ saml_proxy_guestidp_entity_id }}'] = [
    'metadata-set' => 'saml20-idp-hosted',
    'tags' => [
        'all',
        'guest'
    ],
    'SingleSignOnService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => '{{ saml_proxy_guestidp_entity_id }}module.php/saml/idp/singleSignOnService',
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => '{{ saml_proxy_guestidp_entity_id }}module.php/saml/idp/singleLogout',
        ],
    ],
    'NameIDFormat' => [
        'urn:oasis:names:tc:SAML:2.0:nameid-format:persistent',
        'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
    ],
    'UIInfo' => [
        'DisplayName' => [
            'en' => 'GÉANT AAI Guest IdP (acceptance)',
        ],
        'Description' => [
            'en' => 'Guest IdP for the GÉANT AAI acceptance environment',
        ],
       'Keywords' => [
            'en' => [
                0 => 'geant',
            ],
        ],
    ],
    'certData' => 'MIIDFTCCAf2gAwIBAgIUTsK3bLw/0514VHY1qV++3rWx0LQwDQYJKoZIhvcNAQELBQAwMzExMC8GA1UEAwwoR0VBTlQgQUFJIGFjY2VwdGFuY2UgR3Vlc3QgSWRQIFNBTUwgY2VydDAeFw0yNTAyMDQxNTMxNDhaFw0zODAxMTcxNTMxNDhaMDMxMTAvBgNVBAMMKEdFQU5UIEFBSSBhY2NlcHRhbmNlIEd1ZXN0IElkUCBTQU1MIGNlcnQwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQCq2aUB/7D9XfbrCS9ImzXLqLSueA/F715MFLE/hA9K86zNbckrnggwSP40wTq38OvX8C91Q5/cUKI/TkDbJJnzC308OGlLpGL6vjAA9XueAWakrRGSA/FUqQaITwCIZSrcZAiLsoD2xJQQE0W8VrYmcBAyAr/hICNfm1WkCRZJAVLGOWIG5E+O4OXye0Md+QbaFgOMJRbSyd1AGBIag/6Edhsk9lMRk5li/T4zABohETNAdrQfmPhll0sHlsuX1XeSxg4XTRwqlzO8p0hCZorkJUe51dfAnkS57UVh6KCLZl670Faa5QiWDI8aFDd/CmKJPay1EwrFiVqu5YCKseeBAgMBAAGjITAfMB0GA1UdDgQWBBRtKPBHtNsNuSQqO43b7o3P0bY9dDANBgkqhkiG9w0BAQsFAAOCAQEAMXGQ7KGnNewsBQQg5RAfJ6iy6CcM9Uip21qfXhns4w8sT9uwsIM7aymtysC1TRDiLezzDNiToHV7uFV35mPTIzUHLoXqmAIK6+TOp1tNF6xBmu9A2SBqZ8M+SrE65UqTFSTGZy8DJfQ56K2/N/Yu8xjlB2g7wH559P+cyDsPNH43lP/giAk+1N+D0fAp5py+ME4OHiHTCNxShGclO1UNP44f91x4FL+DKkNI5CxeO0Q/WvEisBGQEO4juRy1FKB9clWaM3TesYS/UgjP54qNDEwbRox2bEWaidzrmf0DC8fDsrTFx6joRPkrcCqZrJPXZMs2iGcZSSqrSAso3kKbXg==',
];
{% elif saml_proxy_environment == 'prod' %}
$metadata['{{ saml_proxy_guestidp_entity_id }}'] = [
    'metadata-set' => 'saml20-idp-hosted',
    'tags' => [
        'all',
        'guest'
    ],
    'entityid' => '{{ saml_proxy_guestidp_entity_id }}',
    'SingleSignOnService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => '{{ saml_proxy_guestidp_entity_id }}module.php/saml/idp/singleSignOnService',
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => '{{ saml_proxy_guestidp_entity_id }}module.php/saml/idp/singleLogout',
        ],
    ],
    'NameIDFormat' => [
        'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
    ],
    'UIInfo' => [
        'DisplayName' => [
            'en' => 'Guest IdP for GÉANT AAI Service',
        ],
        'Description' => [
            'en' => 'Guest IdP for GÉANT AAI Service',
        ],
        'Keywords' => [
            'en' => [
                0 => 'geant',
            ],
        ],
    ],
    'certData' => 'MIIDGzCCAgOgAwIBAgIUMMNYH3DeKX7alR1BARjHlHXHc9UwDQYJKoZIhvcNAQELBQAwNjE0MDIGA1UEAwwrR8ODwolBTlQgQUFJIHByb2R1Y3Rpb24gR3Vlc3QgSWRQIFNBTUwgY2VydDAeFw0yNTAyMTMwOTI4NDFaFw0zODAxMTcwOTI4NDFaMDYxNDAyBgNVBAMMK0fDg8KJQU5UIEFBSSBwcm9kdWN0aW9uIEd1ZXN0IElkUCBTQU1MIGNlcnQwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQCynIbfM42BtN8FVwkcKxGys9AagRGV7EeZFhAHffE7HhkfiaDd3XALCpGAkhJgY+ESPcYF0HOPuo8hvwOy4imFWVN0UjvlaoWkQONe0QLTPcBGCLKlXmGugXbEf++cHMAneZA3nKr3NF3t2AXPDXrf09Kx+Kul2jcQi8wwkmgeaDDZEFQlDOpNJ9DNdG8GX8TfpJIEWnCmwA50B6WtpS2tvtSYPeQs3HdF60VWBQtMYCIhxQoEb7C2vgiO3Arh4HdbR+WRh/a6/Udc7j1nwXGE2BzKHvatZ5dypyNvmxV6Jc9K1kLlpzpt8KoRYA5Jtyc5dawUDw1HxU4gu3frqeINAgMBAAGjITAfMB0GA1UdDgQWBBQofPHlSgL6grYskFHqB5TsGW4BWzANBgkqhkiG9w0BAQsFAAOCAQEAFpOF24DZ5gLfbFVkOG5ARPzqEIFe1qNiHXIreEi2Vtq3YddWecjhmij8eNDu+JSqfYwDIAyBkljQTDObffAxGxMOpPCsCilWLcFE7aEt0L0CxIBDoR7jue8OTZ6imAb6q7jpkX/g2Qt2YqRCeCATcd8E2hlLDjzVVriumCLwOw/DCMnxRu63euKMiLECTy7qT99BksML288xBHkqZjmukMcO9GLGC5/qhNubwJg98QIIVnu21ska31wDCoeNmJ8eDjIPIO9ajXuiPYoZiLf4EyeonCKKUcuYFB7qvl508cOSn+CMZ2sRVGIBtWj0Y20QX7MwnrHVDNNrEIq6yB0SGA==',
];
{% endif %}
