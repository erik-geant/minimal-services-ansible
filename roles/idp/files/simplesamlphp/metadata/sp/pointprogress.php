<?php
$metadata['https://geant.meo-business.cloud'] = [
    'entityid' => 'https://geant.meo-business.cloud',
    'contacts' => [],
    'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
    'authproc' => [
        85 => [
            'class' => 'core:AttributeLimit',
            'mail',
            'displayName',
            'eduPersonPrincipalName',
            'uid',
        ],
        // This filter must be run after consent:Consent.
        105 => [
            'class' => 'core:AttributeMap',
            0 => 'name2oid',
        ],
    ],
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://geant.meo-business.cloud/login.aspx',
            'index' => 2,
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://geant.meo-business.cloud/login.aspx',
        ],
    ],
    // 'NameIDFormat' => 'urn:oasis:names:tc:SAML:2.0:nameid-format:entity',
    'keys' => [
        [
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIEJDCCAwygAwIBAgIJALXO68ZDXJ92MA0GCSqGSIb3DQEBCwUAMIGmMQswCQYDVQQGEwJVSzERMA8GA1UECAwIQ2hlc2hpcmUxETAPBgNVBAcMCE5hbnR3aWNoMRcwFQYDVQQKDA5Qb2ludCBQcm9ncmVzczELMAkGA1UECwwCUFAxGTAXBgNVBAMMEG15ZXhwZW5zZXNvbmxpbmUxMDAuBgkqhkiG9w0BCQEWIW1hdHRoZXcubW91bHRvbkBwb2ludHByb2dyZXNzLmNvbTAeFw0xNzEwMTYxMzAwMDVaFw0zNzEwMTExMzAwMDVaMIGmMQswCQYDVQQGEwJVSzERMA8GA1UECAwIQ2hlc2hpcmUxETAPBgNVBAcMCE5hbnR3aWNoMRcwFQYDVQQKDA5Qb2ludCBQcm9ncmVzczELMAkGA1UECwwCUFAxGTAXBgNVBAMMEG15ZXhwZW5zZXNvbmxpbmUxMDAuBgkqhkiG9w0BCQEWIW1hdHRoZXcubW91bHRvbkBwb2ludHByb2dyZXNzLmNvbTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAKehht1VNOUdq8qKc5l+LhyOswufyuutqUQAzTE7vBuqtRe4UA2Eb//C2y/Z/5I7YS/6UhOXTkMLzxteyVhaRXedYNEfjivaPMMN9qWKbpBcKTPV6VnmAH0H8ObSk4Vr/jEPSkqCfzO8DdAw3boJ/EWqI1r6JJrlrtRsDtjiKP8NWj7Mf2F6BgN8A274qaXypqXy9w//dLBtBeuEUk8EVcx2E4pD0QY9p0B7j/Oj6TRLUpg1Pq/i6QN2u4mzeoHkONYz7McarvJNI4x2TeS+Ni5xb00LEoXUnAlfDHnZ9VnWl8Yuv0L60D/NuAneOB7LlckdzLC/vd3NB6V3ewbjZXMCAwEAAaNTMFEwHQYDVR0OBBYEFF2PyVinnkP/nYdNJrOko/Mgc22QMB8GA1UdIwQYMBaAFF2PyVinnkP/nYdNJrOko/Mgc22QMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBAEilYCoSCQCPa0lOIIbmYwDCUWTx/U4JVqBP/vblx6ZoTyOh+HcpcjFEkjAT6vQG2DKGxvCu+v7v/Yq+B+NRmbdwUg3IGlqSbOqGoksqqiZFZhRFA3jXm5Lgh/U/LScItfk8KEz+rAdviU5FshN1x6Ga0PuejGoGdYrf6Nnf9/x9vkG8Bb/pgap6Sr0j5Ize7IL0pSigA8UazrbtInVXyK7f+hClUjS1Da969wXnOHYStb1NGxUBq9NlhCV4NLyUdzFzBSN8xm/iTbHGCD5uj0XlWh2PLUXzKlF9y/70eJrUk3p2QAggM4MH8e/ffwNp7IK9qDI78U5AeZcgF+Ccd0g=',
        ],
        [
            'encryption' => true,
            'signing' => false,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIEJDCCAwygAwIBAgIJALXO68ZDXJ92MA0GCSqGSIb3DQEBCwUAMIGmMQswCQYDVQQGEwJVSzERMA8GA1UECAwIQ2hlc2hpcmUxETAPBgNVBAcMCE5hbnR3aWNoMRcwFQYDVQQKDA5Qb2ludCBQcm9ncmVzczELMAkGA1UECwwCUFAxGTAXBgNVBAMMEG15ZXhwZW5zZXNvbmxpbmUxMDAuBgkqhkiG9w0BCQEWIW1hdHRoZXcubW91bHRvbkBwb2ludHByb2dyZXNzLmNvbTAeFw0xNzEwMTYxMzAwMDVaFw0zNzEwMTExMzAwMDVaMIGmMQswCQYDVQQGEwJVSzERMA8GA1UECAwIQ2hlc2hpcmUxETAPBgNVBAcMCE5hbnR3aWNoMRcwFQYDVQQKDA5Qb2ludCBQcm9ncmVzczELMAkGA1UECwwCUFAxGTAXBgNVBAMMEG15ZXhwZW5zZXNvbmxpbmUxMDAuBgkqhkiG9w0BCQEWIW1hdHRoZXcubW91bHRvbkBwb2ludHByb2dyZXNzLmNvbTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAKehht1VNOUdq8qKc5l+LhyOswufyuutqUQAzTE7vBuqtRe4UA2Eb//C2y/Z/5I7YS/6UhOXTkMLzxteyVhaRXedYNEfjivaPMMN9qWKbpBcKTPV6VnmAH0H8ObSk4Vr/jEPSkqCfzO8DdAw3boJ/EWqI1r6JJrlrtRsDtjiKP8NWj7Mf2F6BgN8A274qaXypqXy9w//dLBtBeuEUk8EVcx2E4pD0QY9p0B7j/Oj6TRLUpg1Pq/i6QN2u4mzeoHkONYz7McarvJNI4x2TeS+Ni5xb00LEoXUnAlfDHnZ9VnWl8Yuv0L60D/NuAneOB7LlckdzLC/vd3NB6V3ewbjZXMCAwEAAaNTMFEwHQYDVR0OBBYEFF2PyVinnkP/nYdNJrOko/Mgc22QMB8GA1UdIwQYMBaAFF2PyVinnkP/nYdNJrOko/Mgc22QMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBAEilYCoSCQCPa0lOIIbmYwDCUWTx/U4JVqBP/vblx6ZoTyOh+HcpcjFEkjAT6vQG2DKGxvCu+v7v/Yq+B+NRmbdwUg3IGlqSbOqGoksqqiZFZhRFA3jXm5Lgh/U/LScItfk8KEz+rAdviU5FshN1x6Ga0PuejGoGdYrf6Nnf9/x9vkG8Bb/pgap6Sr0j5Ize7IL0pSigA8UazrbtInVXyK7f+hClUjS1Da969wXnOHYStb1NGxUBq9NlhCV4NLyUdzFzBSN8xm/iTbHGCD5uj0XlWh2PLUXzKlF9y/70eJrUk3p2QAggM4MH8e/ffwNp7IK9qDI78U5AeZcgF+Ccd0g=',
        ],
    ],
    'validate.authnrequest' => false,
    'saml20.sign.assertion' => true,
];
