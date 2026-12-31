<?php
$metadata['https://hosted.geant.org/authentication/saml2/1/metadata/'] = [
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://hosted.geant.org/authentication/saml2/1/metadata/',
  'sign_in_url' => 'https://hosted.geant.org/authentication/saml2/1/login/?next=/',

   {{ saml_proxy_wayf_sp_snippet_1 }}
    "authproc" => [
{{ saml_proxy_wayf_smartattrs }}
      60 => [
        "class" => "core:PHP",
        "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
      ],

      90 => [
        "class" => "core:AttributeLimit",
        "uid", "mail", "givenName", "sn", "displayName",

      ],

      91 => [
      "class" => "core:AttributeMap",
          0 => "name2urn",
      ],
    ],


    'OrganizationName' => [
      'en' => 'GEANT CloudBolt',
    ],
    'name' => [
      'en' => 'GEANT CloudBolt',
    ],

    'OrganizationName' => [
        'en' => 'GÉANT',
    ],
    'OrganizationDisplayName' => [
        'en' => 'GÉANT',
    ],
    'url' => [
        'en' => 'https://www.geant.org',
    ],
    'OrganizationURL' => [
        'en' => 'https://www.geant.org',
    ],
    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://hosted.geant.org/authentication/saml2/1/acs/',
            'index' => 1,
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://hosted.geant.org/authentication/saml2/1/slo/',
        ],
    ],
    'NameIDFormat' => 'urn:oasis:names:tc:SAML:2.0:nameid-format:entity',
    'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
    'keys' => [
        [
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIDYDCCAkgCCQC+piwbbyvWhTANBgkqhkiG9w0BAQUFADByMQswCQYDVQQGEwJVSzEXMBUGA1UECAwOQ2FtYnJpZGdlc2hpcmUxEjAQBgNVBAcMCUNhbWJyaWRnZTEOMAwGA1UECgwFR0VBTlQxCzAJBgNVBAsMAklUMRkwFwYDVQQDDBBob3N0ZWQuZ2VhbnQub3JnMB4XDTE4MDczMDE1NTIwOFoXDTE4MDgyOTE1NTIwOFowcjELMAkGA1UEBhMCVUsxFzAVBgNVBAgMDkNhbWJyaWRnZXNoaXJlMRIwEAYDVQQHDAlDYW1icmlkZ2UxDjAMBgNVBAoMBUdFQU5UMQswCQYDVQQLDAJJVDEZMBcGA1UEAwwQaG9zdGVkLmdlYW50Lm9yZzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBANkfN9MXlkwUopp92GWAswR1NS/6MkFpDmhjdTREvpVZNeOGwg82KfH/mVzON0Q6GvwwPDpoVDt5haySJZipS1O3bHJ0V6ZWwMw8ZyCgJZjhIylZSJ5NmqJqWpmfKdCOIalZ1qoPWMCSB4Qu2EG4I2rEZiO3qtZV8bQP4hjh6hp35kI6U7AmU4kIvw2TTvBAz8+FXLqpCNyTDoIfUP8Gw84GkY2PdMJmbTIWdHSMSYGAXIL3s+XNIAYz0zyTLK1UCCO2K5/ex4jGy6ELc3gSrkl/FmMw+VJfsPVk3qIZSt4HIrOCILbUlG4X+gv1x9VNcDjAE2Qd29wJsKbiIG5FcCMCAwEAATANBgkqhkiG9w0BAQUFAAOCAQEAbcQYCKcdkdoBXFTvyywqM9QGC0sEQxxigoPEvta7wAD3EnCeJqLwlla2+9WKzLXUdNj5jBHwgKbHlBH9UtKEJNpqCEaqirped0rsq3RfRnXO9fPmMloCHtZUmmtwlVb+SoaZ/p3av2SgtbikKEWXm2t3MfKwTzJy6oRhwY7X4HYulo4wQi316WmegaaLhKdQpVh1SXDUV/s/nwv/hciOUhkNXWUoVFoe5/uZJTlvR2Opwb+7YXrVln7A+qjE4vWeCrvnMijH99xXMg4zm0X3Tns1dKECFTx7EMnPWK6dHImpjEOWFY8HLH5GPPULiBf6CE/Gm4+e4A/Mv7BeADrK+w==',
        ],
        [
            'encryption' => true,
            'signing' => false,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIE1DCCArygAwIBAgIUBhO3p1goH0r/1O+y04F8wMgG1qkwDQYJKoZIhvcNAQELBQAwETEPMA0GA1UECgwGR8OJQU5UMB4XDTIyMDIwMjExNTYyMloXDTIzMDIwMjExNTYyMlowETEPMA0GA1UECgwGR8OJQU5UMIICIjANBgkqhkiG9w0BAQEFAAOCAg8AMIICCgKCAgEApRnj0Uf2UCtRkzKatkTQILRRDEzP5T7PisFBAWo49lRxMY0DBtAHp7Do93gGwwb9qwMC0ysi01PNQAAyC9omp2281CsRvsGSHmq16sIqCPtXFDUTr5NALLUj0sjDKsMB7ygNACSEyA5NP+iznBvV5yZN9M5rb6qRUO+gantz+4kJTLwPqzuU8NZiFdDbs5pBsCrt9t0QeTxPfND6cyj+qBjJBJU8rKYCEiNXAFkpqqGgOgtXnHbh4q8YlCVupBId2f88orgt2ycChLTu0v6gyKozQzh4NHo6CNC2+qkeM6YGAJJDA9I2x/XATbTVrWryImGSk846fM+q+9SLUHd0FlMUvnsM/tp+D04wZGlsf3/qdPZEJCNV/HgxD4bq7QRlp8NpxK7wS+6OmO7uEK8PiGntIfEEPzf+yqe+7Wm6GSf/MFurbO3Lc/9R1C/GvcJ27E9GUQSSBdoDH7JAWdqA4QBk3bI0gYMNNu/HniOmc9m7xY3IYYRUkmYL5oc9RlqTeYP1Hi9GE692ZlA3HY80ru8feBd8asoVS/Y9M56kf6B6oLaojs0V/vsRLzwnf8C+AqKJm7yx3MSySs4yS/mQcWeawLq4p/YDdbVnNgqXxUj6ckHeGDMeVrF71wZtMxQk5PRVtj+19XVsOGFvVDx3WZU8LjUy5G6TjusLqZ3IktsCAwEAAaMkMCIwIAYDVR0RBBkwF4IVaHR0cHM6Ly93d3cuZ2VhbnQub3JnMA0GCSqGSIb3DQEBCwUAA4ICAQA7KSYGaElTpUH7JM+wRJj3b+Fa///nPThcyyyo9hqc/ztYkCRRcKM+Mnp75nTtMEcbaqpr6gh58FCBqgMvC+GSK7k1ktiEeJOgZ5ncJSMUf3EGvBaZM58/afDjbwPlGn+r/wKP8y6GJgpBNgTFHcRiYe76wXn4dn/VoZjuq9zQxWw6oAGpbFz9YuGO7BlJoY0uDuJAl2MWGOat86E3uiMl6D+a2ROSka57uB9pDv3TXCzsgH4kb5eECY20967lRCJ7+odCzuL2iXxRyv7CUnTDusuDw9bvmiLvJydIvEKk+11wAPi4/Fm4NCenstjhuKCHFT70OWbLDf1nTECDHTjgfqZJreDzm1VjyQjYm2on0qemDyyn0/VVKitHawNOkKmdSKCSH0pwbcXrGCVtl5K8iqTiZoLOTjnl2boGqYWO0UOqVcLqDnWuPU5+gje1D/ACAujFRQGSp78ZAY/hQih51U9/FvW7WZQa8oJM9uRnWudIx2EViizPB1YAJEzEkt4cvhDGxJsqq3Gj09gROm2i9nRB+zkvscNNNIxcGJjRhJDjAkETzy1+aLu/c66UUZRWMNt+L3iRyP2OBBaJtibCjseWA1SLCw3iOGlS78aFvxe9hcOhB4yus/M0Pw1ewggHj3uYpsOEvTup/iEgohCofqRk86d84Zs6syQxruMBcA==',
        ],
    ],
];
