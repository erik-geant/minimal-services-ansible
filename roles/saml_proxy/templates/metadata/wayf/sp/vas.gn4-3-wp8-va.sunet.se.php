<?php
$metadata['https://vas.gn4-3-wp8-va.sunet.se/'] = [
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'entityid' => 'https://vas.gn4-3-wp8-va.sunet.se/',
    'sign_in_url' => 'https://vas.gn4-3-wp8-va.sunet.se/',
   {{ saml_proxy_wayf_sp_snippet_1 }}
    'authproc' => [
{{ saml_proxy_wayf_smartattrs }}
        60=> [
            'class' => 'core:PHP',
            'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
        ],

        {% include 'metadata/grouper.php.j2' %},

        90 => [
            'class' => 'core:AttributeLimit',
            'uid',
            'mail',
            'displayName',
            'isMemberOf'
        ],
    ],
    'description' => [
        'en-US' => 'Sunet',
    ],
    'OrganizationName' => [
        'en-US' => 'Sunet',
    ],
    'name' => [
        'en-US' => 'Sunet',
    ],
    'OrganizationDisplayName' => [
        'en-US' => 'Sunet',
    ],
    'url' => [
        'en-US' => 'https://www.sunet.se',
    ],
    'OrganizationURL' => [
        'en-US' => 'https://www.sunet.se',
    ],
    'contacts' => [],
    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://vas.gn4-3-wp8-va.sunet.se/?acs',
            'index' => 1,
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://vas.gn4-3-wp8-va.sunet.se/?sls',
        ],
    ],
    'keys' => [
        [
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIFOTCCBCGgAwIBAgISBGjHK6onUTD2cU95KxoLl5q8MA0GCSqGSIb3DQEBCwUAMDIxCzAJBgNVBAYTAlVTMRYwFAYDVQQKEw1MZXQncyBFbmNyeXB0MQswCQYDVQQDEwJSMzAeFw0yMjA0MDYwODAxMzJaFw0yMjA3MDUwODAxMzFaMCQxIjAgBgNVBAMTGXZhcy5nbjQtMy13cDgtdmEuc3VuZXQuc2UwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQDaI5sjuyhsMoQ/rv+ccg+3f/Doh3tKdZhrrO/HEo49Q/v3SxazCD7xUrsZE5pwOR1vlXPdC4c1KNWVjs2U7k7wz3381fkOp4NtNqcWp1tG3IK+ZAoUorecoAMpt9WqKRFPe96C6ppbId9T6HtVN3LTWiAE8qDMZtHnpGOm8a5wfU3dAAx7V4xgE6nB0Q9+eb5mLEYraPXNjjCallNpije0WG+j2P59NbBOKXcHOGMi9qgA7ENMJEvlFdJB5yT4yCLfF/f9TCeNTiI3wPos0lqKtjb1GbNzNBXPxIy85K85J9auZr8rMl8+ngB+JGo8TpCaJhZHABBMiYPWe2sihj9/AgMBAAGjggJVMIICUTAOBgNVHQ8BAf8EBAMCBaAwHQYDVR0lBBYwFAYIKwYBBQUHAwEGCCsGAQUFBwMCMAwGA1UdEwEB/wQCMAAwHQYDVR0OBBYEFNViq1R6IYGWR/lHPqyk1nMnTuobMB8GA1UdIwQYMBaAFBQusxe3WFbLrlAJQOYfr52LFMLGMFUGCCsGAQUFBwEBBEkwRzAhBggrBgEFBQcwAYYVaHR0cDovL3IzLm8ubGVuY3Iub3JnMCIGCCsGAQUFBzAChhZodHRwOi8vcjMuaS5sZW5jci5vcmcvMCQGA1UdEQQdMBuCGXZhcy5nbjQtMy13cDgtdmEuc3VuZXQuc2UwTAYDVR0gBEUwQzAIBgZngQwBAgEwNwYLKwYBBAGC3xMBAQEwKDAmBggrBgEFBQcCARYaaHR0cDovL2Nwcy5sZXRzZW5jcnlwdC5vcmcwggEFBgorBgEEAdZ5AgQCBIH2BIHzAPEAdwBByMqx3yJGShDGoToJQodeTjGLGwPr60vHaPCQYpYG9gAAAX/+G43bAAAEAwBIMEYCIQC8uXPnoKluchlhWF6IjJQ9v0jgkPV+TVQQkB7bF0rJ9AIhAIZFdXbnh3m0jD36n091dCS5bLrMdKs3kA1Ws1iaviUjAHYARqVV63X6kSAwtaKJafTzfREsQXS+/Um4havy/HD+bUcAAAF//huN+wAABAMARzBFAiBlx3uz+BOtzqJOuO6DydigyDMjh7JpIBY/tSmlowrjogIhAIhVSK+RvCO0XyG37k6fZBoM9DkanPjO9Zf2stcQa0bHMA0GCSqGSIb3DQEBCwUAA4IBAQCH4onTe0WctNDWZ0tQbIVJBgoxpSTDYrnWE5dGjYC3KI4dCkyiTNPItQxrGglzF5YOXYQI5e+5jEChHGFKpWCVsyqqEpnXOtwmntX0DcOIZrwxE4DkNkiMsGe/cjGX7u7rJw22bL5B6xVgIy1yAhziF1LpY888m7rHeJdCDyMU9DidAALvB0GQWlhUPp/Wu9aSHuPpBm4ykvK3kH4G0HeIJ8dTjxqEkt+ojI0N1kA+l/hlnefgvmzalQ9Bu+D3uE8rzDhCCvDSaLeEhuVv3fA1OKNHyeEvhY3Ci+e6YX89Rqi+GKp6g2ZUsAVJ657Q86+FPWSa3a9Xbg4fouzlJDK2',
        ],
    ],
    'validate.authnrequest' => true,
    'saml20.sign.assertion' => true,
];
