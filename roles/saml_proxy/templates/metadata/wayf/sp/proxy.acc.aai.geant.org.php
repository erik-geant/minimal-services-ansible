<?php
{% if saml_proxy_environment == 'acc' %}
$metadata['https://proxy.acc.aai.geant.org/metadata/backend.xml'] = [

    # Custom properties
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'sign_in_url' => 'https://www.eduteams.org/',
    'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',

    // Custom discopower filtering to include relevant Guest IdP
    'discopower.filter' => [
        'tags.include' => [
            'all'
        ],
        'entities.include' => [
            '{{ saml_proxy_guestidp_entity_id }}',
        ],
    ],

    'authproc' => [
        60 => [
            'class' => 'core:PHP',
            'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
        ],

        89 => [
            'class' => 'saml:PersistentNameID2TargetedID',
            'attribute' => 'schacPersonalUniqueCode',
            'nameId' => TRUE,
        ],

        91 => [
            'class' => 'core:AttributeMap',
            0 => 'name2oid',
        ],
    ],

    # This comes from the SAML metadata conversion of https://proxy.acc.aai.geant.org/metadata/saml2sp_0.xml
    # through any SSP metadata converter. For example
    # https://sp01.devtest.eduteams.org/simplesaml/admin/metadata-converter.php
    # Converted on 2025-01-15
    'description' => [
        'en' => 'geant_spproxy',
    ],
    'OrganizationName' => [
        'en' => 'geant_spproxy',
    ],
    'name' => [
        'en' => 'GÉANT AAI Service (acc environment)',
    ],
    'OrganizationDisplayName' => [
        'en' => 'GÉANT AAI Service',
    ],
    'url' => [
        'en' => 'https://www.geant.org',
    ],
    'OrganizationURL' => [
        'en' => 'https://www.geant.org',
    ],
    'contacts' => [
        [
            'contactType' => 'technical',
            'givenName' => 'GÉANT Helpdesk',
            'emailAddress' => [
                'help@geant.org',
            ],
        ],
        [
            'contactType' => 'administrative',
            'givenName' => 'GÉANT Helpdesk',
            'emailAddress' => [
                'help@geant.org',
            ],
        ],
        [
            'contactType' => 'support',
            'givenName' => 'GÉANT Helpdesk',
            'emailAddress' => [
                'help@geant.org',
            ],
        ],
        [
            'contactType' => 'other',
            'givenName' => 'GÉANT Helpdesk',
            'emailAddress' => [
                'help@geant.org',
            ],
        ],
    ],
    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://proxy.acc.aai.geant.org/saml2sp/acs/post',
            'index' => 1,
        ],
    ],
    'SingleLogoutService' => [],
    'NameIDFormat' => 'urn:oasis:names:tc:SAML:2.0:nameid-format:persistent',
    'keys' => [
        [
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIDQTCCAimgAwIBAgIUZ6j8kqiq35POGQuVK7E5L7KT27owDQYJKoZIhvcNAQELBQAwMDEuMCwGA1UEAwwlZ2VhbnRfc3Bwcm94eSBhY2MgcHJveHkgc2FtbDJfYmFja2VuZDAeFw0yMDA2MDIxMjUzMDVaFw0zMDA1MzExMjUzMDVaMDAxLjAsBgNVBAMMJWdlYW50X3NwcHJveHkgYWNjIHByb3h5IHNhbWwyX2JhY2tlbmQwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQDTXOXFuQJ7Te9MmGCDFydxPzddiEfyEmz5lRBdTMOwbQ21zYR19hEm3scanddvs/kFrIqXe2SvZqFRR+f5UwK7f4m+5+XBETC24iChuIdpa1l9TD2LwY+Msofke1uRjYlbHioum95N+tossGQwAJ1Vti2fzSTn36ngysBoA9eTcLvn60wEqBUfK1vZij72Bvy7Y2x4PhMt/YKZe0R2nBBOXQn4V+y0FOj3gbABgwTK8Mil3B7rfmzxM5PDm/kL1hHZWaCLvGSPGE72IHLgQLrI7aMqpZ+PA9AG1FC7g+vpvhWMxZTOPohCSSXElmgL0WkEiB1VT2NshJeYFUuOUo8rAgMBAAGjUzBRMB0GA1UdDgQWBBTRhgbHNsTUKyjqQaTqMzT/dr0i7jAfBgNVHSMEGDAWgBTRhgbHNsTUKyjqQaTqMzT/dr0i7jAPBgNVHRMBAf8EBTADAQH/MA0GCSqGSIb3DQEBCwUAA4IBAQCzgv3s6H4lMajIml8qKzHV9/BJKDVEzcBq6Drs4bK51acJ641nYoH7/VVsvtK2DRGBHs2sAYX4eYD/8N5J/s/mZgQ7ByBCRTY6VIkVZUoq8NDOyTVG9yJ34eZr+8/fGRTcBwWtRsyrPlgchzvvVqhWpN3vbDbWWOG5BLhNXQso7NZHoRB8uXQdKDZwi4z/W+rO2FfK8bqwBclSl4zL49sg16cC4Z00a7Zj1irSoNb+56sdcDXlTNAYT0/cs6VPo5k3eGl8yl/cxlcO0r4au+Ia4dWkDRhnKPuN0TetjdajNdqzMW71Ej4ATRmkESMvZ9AjxMesfWLBK5vd/dJsUKYK',
        ],
        [
            'encryption' => true,
            'signing' => false,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIDQTCCAimgAwIBAgIUZ6j8kqiq35POGQuVK7E5L7KT27owDQYJKoZIhvcNAQELBQAwMDEuMCwGA1UEAwwlZ2VhbnRfc3Bwcm94eSBhY2MgcHJveHkgc2FtbDJfYmFja2VuZDAeFw0yMDA2MDIxMjUzMDVaFw0zMDA1MzExMjUzMDVaMDAxLjAsBgNVBAMMJWdlYW50X3NwcHJveHkgYWNjIHByb3h5IHNhbWwyX2JhY2tlbmQwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQDTXOXFuQJ7Te9MmGCDFydxPzddiEfyEmz5lRBdTMOwbQ21zYR19hEm3scanddvs/kFrIqXe2SvZqFRR+f5UwK7f4m+5+XBETC24iChuIdpa1l9TD2LwY+Msofke1uRjYlbHioum95N+tossGQwAJ1Vti2fzSTn36ngysBoA9eTcLvn60wEqBUfK1vZij72Bvy7Y2x4PhMt/YKZe0R2nBBOXQn4V+y0FOj3gbABgwTK8Mil3B7rfmzxM5PDm/kL1hHZWaCLvGSPGE72IHLgQLrI7aMqpZ+PA9AG1FC7g+vpvhWMxZTOPohCSSXElmgL0WkEiB1VT2NshJeYFUuOUo8rAgMBAAGjUzBRMB0GA1UdDgQWBBTRhgbHNsTUKyjqQaTqMzT/dr0i7jAfBgNVHSMEGDAWgBTRhgbHNsTUKyjqQaTqMzT/dr0i7jAPBgNVHRMBAf8EBTADAQH/MA0GCSqGSIb3DQEBCwUAA4IBAQCzgv3s6H4lMajIml8qKzHV9/BJKDVEzcBq6Drs4bK51acJ641nYoH7/VVsvtK2DRGBHs2sAYX4eYD/8N5J/s/mZgQ7ByBCRTY6VIkVZUoq8NDOyTVG9yJ34eZr+8/fGRTcBwWtRsyrPlgchzvvVqhWpN3vbDbWWOG5BLhNXQso7NZHoRB8uXQdKDZwi4z/W+rO2FfK8bqwBclSl4zL49sg16cC4Z00a7Zj1irSoNb+56sdcDXlTNAYT0/cs6VPo5k3eGl8yl/cxlcO0r4au+Ia4dWkDRhnKPuN0TetjdajNdqzMW71Ej4ATRmkESMvZ9AjxMesfWLBK5vd/dJsUKYK',
        ],
    ],
    'validate.authnrequest' => false,
    'saml20.sign.assertion' => false,
    'EntityAttributes' => [
        'urn:oasis:names:tc:SAML:profiles:subject-id:req' => [
            'any',
        ],
        'urn:oasis:names:tc:SAML:attribute:assurance-certification' => [
            'https://refeds.org/sirtfi',
        ],
        'http://macedir.org/entity-category' => [
            'http://www.geant.net/uri/dataprotection-code-of-conduct/v1',
            'http://refeds.org/category/research-and-scholarship',
        ],
    ],
    'UIInfo' => [
        'DisplayName' => [
            'en' => 'GÉANT AAI Service (acc environment)',
        ],
        'Description' => [
            'en' => 'The GÉANT AAI Service enables members of the research and education community to create and manage virtual teams and securely access and share common resources and services using federated identities from eduGAIN and trusted Identity Providers.',
        ],
        'InformationURL' => [
            'en' => 'https://wiki.geant.org/display/GSPP',
        ],
        'PrivacyStatementURL' => [
            'en' => 'https://wiki.geant.org/display/GSPP/Privacy+Notice',
        ],
        'Logo' => [
            [
                'url' => 'https://{{ saml_proxy_fqdns[0] }}/wayf/module.php/terena/gfx/New_GEANT_logo.jpg',
                'height' => 73,
                'width' => 175,
            ],
            [
                'url' => 'https://www.eduteams.org/img/logo_small.png',
                'height' => 16,
                'width' => 16,
            ],
            [
                'url' => 'https://proxy.acc.aai.geant.org/logos/geant_logo200x100.jpg',
                'height' => 100,
                'width' => 200,
            ],
        ],
    ],
];
{% else %}
// This file purposely does not have content on {{ saml_proxy_fqdns[0] }}
{% endif %}
