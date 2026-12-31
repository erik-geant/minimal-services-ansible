<?php
{% if saml_proxy_environment == 'prod' %}
$metadata['https://proxy.aai.geant.org/metadata/backend.xml'] = [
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

    # This comes from the SAML metadata conversion of https://proxy.aai.geant.org/metadata/saml2sp_0.xml
    # through any SSP metadata converter. For example
    # https://sp01.devtest.eduteams.org/simplesaml/admin/metadata-converter.php
    # Converted on 2025-01-31
    'description' => [
        'en' => 'geant_spproxy',
    ],
    'OrganizationName' => [
        'en' => 'geant_spproxy',
    ],
    'name' => [
        'en' => 'GÉANT AAI Service',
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
            'Location' => 'https://proxy.aai.geant.org/saml2sp/acs/post',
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
            'X509Certificate' => 'MIIDQzCCAiugAwIBAgIUXHJ1983eJE0mkhvOPqe/BA9VfDMwDQYJKoZIhvcNAQELBQAwMTEvMC0GA1UEAwwmZ2VhbnRfc3Bwcm94eSBwcm9kIHByb3h5IHNhbWwyX2JhY2tlbmQwHhcNMjAwNjAyMTI1MzA0WhcNMzAwNTMxMTI1MzA0WjAxMS8wLQYDVQQDDCZnZWFudF9zcHByb3h5IHByb2QgcHJveHkgc2FtbDJfYmFja2VuZDCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAMa+nQVWsQg/iTPoGIez8VRig0I8xBATP/dXSW0gClE6ucWDbNfUda7wHZLOsxylcQH0QQ0Vbukfks+s6Lc+/nYu9md6wprMoke0MD/KAGf90U2ExsT9L8J+RV3/oJXGQ/oWf5O/U0ZNUwj/I/obKc6i5cZF3G/sYqsAkpsaTfsMkEGA9WzCqhXV/gOQah6qMeryEh7Qi0QDVWq6T//6M3LtX/uFvYU2GKuxpChASlOiVu8uHGxHFYqGR+AOV3e6XWJOgVSp06WPHrYQPkUogNaN2+panjoQtvTXfdJKyW6hygzhwSAUgc80OlwA1S3bBvzucKrkLZH3dVBbFj45J98CAwEAAaNTMFEwHQYDVR0OBBYEFEOeLEuH0OE4QOHIUlOBw7+iWkceMB8GA1UdIwQYMBaAFEOeLEuH0OE4QOHIUlOBw7+iWkceMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBADdXNsLepZ3DqQiGCpkBF3BMILY//3pV8myvUkA/2DadEgUS1insCL1tYOtwaEc5rmHNANcqLl9NXQwnmJjQgRTD/TxCHSYrXKPIPm6NwOu8XUJw5ZV/K3vXtD7UCxG2DXwixoDHMXjyExs8+Bg3jwvxyh5DtQSBP6zBSP76zHf6zbtGcsHv2oSsgTiUM+gzAQt/qyWVEZLg/X5sysXyWRkWVrjzbq+1HxDMaNmLP5W7dtacCbCqboCxVq7Xec58LONecdxOyYlwZS87xu5eGaVvM56Ep1v3+ujBnKNhP2xpEbO/k/pJ1Xkvnkii70IhUeaw8tO4OtcSjSD1jL0A11U=',
        ],
        [
            'encryption' => true,
            'signing' => false,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIDQzCCAiugAwIBAgIUXHJ1983eJE0mkhvOPqe/BA9VfDMwDQYJKoZIhvcNAQELBQAwMTEvMC0GA1UEAwwmZ2VhbnRfc3Bwcm94eSBwcm9kIHByb3h5IHNhbWwyX2JhY2tlbmQwHhcNMjAwNjAyMTI1MzA0WhcNMzAwNTMxMTI1MzA0WjAxMS8wLQYDVQQDDCZnZWFudF9zcHByb3h5IHByb2QgcHJveHkgc2FtbDJfYmFja2VuZDCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAMa+nQVWsQg/iTPoGIez8VRig0I8xBATP/dXSW0gClE6ucWDbNfUda7wHZLOsxylcQH0QQ0Vbukfks+s6Lc+/nYu9md6wprMoke0MD/KAGf90U2ExsT9L8J+RV3/oJXGQ/oWf5O/U0ZNUwj/I/obKc6i5cZF3G/sYqsAkpsaTfsMkEGA9WzCqhXV/gOQah6qMeryEh7Qi0QDVWq6T//6M3LtX/uFvYU2GKuxpChASlOiVu8uHGxHFYqGR+AOV3e6XWJOgVSp06WPHrYQPkUogNaN2+panjoQtvTXfdJKyW6hygzhwSAUgc80OlwA1S3bBvzucKrkLZH3dVBbFj45J98CAwEAAaNTMFEwHQYDVR0OBBYEFEOeLEuH0OE4QOHIUlOBw7+iWkceMB8GA1UdIwQYMBaAFEOeLEuH0OE4QOHIUlOBw7+iWkceMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBADdXNsLepZ3DqQiGCpkBF3BMILY//3pV8myvUkA/2DadEgUS1insCL1tYOtwaEc5rmHNANcqLl9NXQwnmJjQgRTD/TxCHSYrXKPIPm6NwOu8XUJw5ZV/K3vXtD7UCxG2DXwixoDHMXjyExs8+Bg3jwvxyh5DtQSBP6zBSP76zHf6zbtGcsHv2oSsgTiUM+gzAQt/qyWVEZLg/X5sysXyWRkWVrjzbq+1HxDMaNmLP5W7dtacCbCqboCxVq7Xec58LONecdxOyYlwZS87xu5eGaVvM56Ep1v3+ujBnKNhP2xpEbO/k/pJ1Xkvnkii70IhUeaw8tO4OtcSjSD1jL0A11U=',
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
            'en' => 'GÉANT AAI Service',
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
                'url' => 'https://proxy.aai.geant.org/logos/geant_logo200x100.jpg',
                'height' => 100,
                'width' => 200,
            ],
        ],
    ],
];
{% else %}
// This file purposely does not have content on {{ saml_proxy_fqdns[0] }}
{% endif %}
