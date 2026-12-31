<?php
# New SAML SSO plugin 2022-02-23
# https://marketplace.atlassian.com/apps/1217045/saml-single-sign-on-saml-sso-bitbucket?hosting=server&tab=overview
$metadata['https://wiki.geant.org/plugins/servlet/samlsso'] = [
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'entityid' => 'https://wiki.geant.org/plugins/servlet/samlsso',
    'sign_in_url' => 'https://wiki.geant.org/plugins/servlet/samlsso?redirectTo=%2F',
    'contacts' => [],
    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://wiki.geant.org/plugins/servlet/samlsso',
            'index' => 0,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://wiki.geant.org/plugins/servlet/samlsso',
            'index' => 1,
        ],
    ],
    'SingleLogoutService' => [],
    'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified',
    'keys' => [
        [
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIDBDCCAeygAwIBAgIGAX8NmgtTMA0GCSqGSIb3DQEBCwUAMEMxQTA/BgNVBAMMOFNBTUwgU2luZ2xlU2lnbk9uIGNlcnRpZmljYXRlIGZvciBodHRwczovL3dpa2kuZ2VhbnQub3JnMB4XDTIyMDIxODE2MTExM1oXDTMyMDIxODE2MTExM1owQzFBMD8GA1UEAww4U0FNTCBTaW5nbGVTaWduT24gY2VydGlmaWNhdGUgZm9yIGh0dHBzOi8vd2lraS5nZWFudC5vcmcwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQCAAFjWwcFBtZCampUcsqvOpPneN4rFVeSgVeSaZ7bi5fWsxHLK2uq4VyLOty6HlioRTCTszPH2/O69JjMI7MKXV50sfw8kDaFslX700pIiI3wgJIR3Ukp/mXv0KwXLEIrxrNuTIQXcbyOngEH3OGkrU9e6krziWy/FRswjZZ0HGAKSN8FnCryG+U50EcV+1nhOAz2MGYkPOt6S0hHynh2QupArXZ7x/NoPn05OBECercCbbznMQOHXyVUzMKvPU/3Tgg3my2w92GeZ97lzPQnRczTKzW2/PLTA53qx+frZF6k22JDuqE0Ak+H3Q1rt61GyFNmAF7WgplxNOm9OrH9pAgMBAAEwDQYJKoZIhvcNAQELBQADggEBAHJ6D06pqh1SEHvkinvOCY7FRXqaJL8Tg45MHUJhaJmWXup9XI0vnxuDv6Rs/GHkZWuK4mo93jZySkRoKRTY9C9s7PvfIdM4LfjRiVCIWCPYGEFoSyQM4rDPjqwDVDLfhn7oaayzcWN/SveiZntdHQ3/hySIJBkkHP3dBEMjA0AqOJP9n57jhUB3iCgmcKuijav+lontFy8qKPBmGQQqurASzrq896SADehJY7efw5VFS2WD1YSy0cQ5lJtOCFjDcWuzJr5V2TI3aQfuhMuJqiI8tHlKLFU4539etKIeQK2WNH3OU9+8spqB6+/XFp/LNtsh/L+vJGuoOhWmxG90FQY=',
        ],
    ],
    'saml20.sign.assertion' => true,
   {{ saml_proxy_wayf_sp_snippet_1 }}
    'authproc' => [
{{ saml_proxy_wayf_smartattrs }}
        60 => [
            'class' => 'core:PHP',
            # We set the uid attribute to 'federated-user-12345'
            'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
        ],
        90 => [
            "class" => "core:AttributeLimit",
            "uid",
            "mail",
            "displayName"
        ],
    ],
];
