<?php
$metadata['https://test-fod-3.geant.net/shibboleth'] = [
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'entityid' => 'https://test-fod-3.geant.net/shibboleth',
    'sign_in_url' => 'https://test-fod-3.geant.net/login/',
    'contacts' => [],
    'metadata-set' => 'saml20-sp-remote',
    "name" => [
      "en" => "Firewall-on-Demand (test instance)",
    ],
   {{ saml_proxy_wayf_sp_snippet_1 }}
    "authproc" => [
{{ saml_proxy_wayf_smartattrs }}
      60 => [
        "class" => "core:PHP",
        "code" => '$attributes["uid"] = ["federated-user-" . $attributes["TAL:user_id"][0]];',
      ],

      90 => [
        "class" => "core:AttributeLimit",
        "uid",
        "mail",
        "eduPersonEntitlement",
        "givenName",
        "sn",
        "eduPersonTargetedID",
      ],

      91 => [
        "class" => "core:AttributeMap",
        0 => "name2oid",
      ],

    ],
    "attributes.NameFormat" => "urn:oasis:names:tc:SAML:2.0:attrname-format:uri",
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SAML2/POST',
            'index' => 1,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SAML2/POST-SimpleSign',
            'index' => 2,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SAML2/Artifact',
            'index' => 3,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SAML2/ECP',
            'index' => 4,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SAML/POST',
            'index' => 5,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SAML/Artifact',
            'index' => 6,
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SLO/SOAP',
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SLO/Redirect',
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SLO/POST',
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
            'Location' => 'https://test-fod-3.geant.net/Shibboleth.sso/SLO/Artifact',
        ],
    ],
    'keys' => [
        [
            'encryption' => true,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIC/TCCAeWgAwIBAgIJAIUT+jwVYRg8MA0GCSqGSIb3DQEBBQUAMB0xGzAZBgNVBAMTEnByb2QtZm9kLmdlYW50Lm5ldDAeFw0xNTA3MzAxMzIxMzVaFw0yNTA3MjcxMzIxMzVaMB0xGzAZBgNVBAMTEnByb2QtZm9kLmdlYW50Lm5ldDCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAL9Bf4NBzxInsY+7a0Pw7cnfv7pFYnuVzrNvVI4f0FNbnj+Kbuv3Nw9ZABbI91WhbjVpbE869vmmoIkoPJvOa5r7tT9ltLEF+4kjGdSRwxTNwirZKOjWTAW89urGu+9wYtg8A5TMfhWx0YvUpZw7KyS3DlhtvfoFEj4B7LevF1+rXHknnyWZFd632x3EF3DSzDiqWH09HgtDUi8QuK6h/jleFjbZ+jDc+6gV+SVcwj5BC0nhkdrpxWcc5nJ75INsDD6flcvcYdimqBZBzRkBst8r+hiyyU7VXSZ0RRAY+3bhpxVbjtyjcGVeQHoxnrpo6t4m9lqkmFmiJNpuKPrNOtsCAwEAAaNAMD4wHQYDVR0RBBYwFIIScHJvZC1mb2QuZ2VhbnQubmV0MB0GA1UdDgQWBBQAN3Y20+38vduLC6pmxbc3Me9p7DANBgkqhkiG9w0BAQUFAAOCAQEAu/XVWl0Fy2XEh1o973UNabW3kuDLHBLJTcxiG9sAKXmhx+lv2tswZEUw5uTE7MWfykzyWV+o7Yvv+WwQ+jRiivvBRHeOZaEWJBFNZS0fyr5eRaHuqKtSlJXNb4BkfFyu54tfkAtE5NV+YoiZ6atIOGu4Bu5aMRz6c4khBq3NodnyRlJ/IKXxoq8XCcXcZFTZDtfgDhildCmzgi1xXdth5X4+8Fp+3l2q47pybjAxgc8Fy6rhMd2UjH6c5tdPFt3V2nmoohp0B03DYlOD36cKxhG8zPzWDyg33sKXyYCpcwsnqENWpQ9tvha8VFkas4JtQpCqFznCcd3b7Kp86Q7SrQ==',
        ],
    ],
];

?>
