<?php
// {{ ansible_managed }}
$metadata['https://terena.org/sp'] = [
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/wayf/module.php/saml/sp/saml2-logout.php/default-sp',
        ],
    ],
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/wayf/module.php/saml/sp/saml2-acs.php/default-sp',
            'index' => 0,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
            'Location' => 'https://{{ saml_proxy_fqdns[0] }}/wayf/module.php/saml/sp/saml2-acs.php/default-sp',
            'index' => 1,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://proxy.aai.geant.org/geant/acs/post',
            'index' => 2,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://proxy.acc.aai.geant.org/geant/acs/post',
            'index' => 3,
        ],
    ],
    'name' => [
        'en' => 'GÉANT Service Provider Proxy',
    ],
    'attributes' => [
        'urn:oid:1.3.6.1.4.1.5923.1.1.1.10',
        'urn:oid:1.3.6.1.4.1.5923.1.1.1.6',
        'urn:oid:1.3.6.1.4.1.5923.1.1.1.1',
        'urn:oid:0.9.2342.19200300.100.1.3',
        'urn:oid:2.16.840.1.113730.3.1.241',
        'urn:oid:2.5.4.4',
        'urn:oid:2.5.4.42',
    ],
    'attributes.required' => [
        'urn:oid:1.3.6.1.4.1.5923.1.1.1.10',
        'urn:oid:1.3.6.1.4.1.5923.1.1.1.6',
        'urn:oid:0.9.2342.19200300.100.1.3',
    ],
    'description' => [
        'en' => 'A service provider proxy for all GÉANT federated services',
    ],
    'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
    'OrganizationName' => [
        'en' => 'GÉANT',
    ],
    'OrganizationDisplayName' => [
        'en' => 'GÉANT',
    ],
    'OrganizationURL' => [
        'en' => 'http://www.geant.org/',
    ],
    'contacts' => [
        [
            'emailAddress' => 'mailto:aai@geant.org',
            'givenName' => 'GÉANT AAI team',
            'contactType' => 'technical',
        ],
    ],
    'EntityAttributes' => [
        'http://macedir.org/entity-category' => [
            'http://refeds.org/category/research-and-scholarship',
            'http://www.geant.net/uri/dataprotection-code-of-conduct/v1',
        ],
    ],
    'redirect.validate' => true,
    'certData' => 'MIIDUTCCAjmgAwIBAgIUabDruMUzhUIpbz/u6u4IWVhd1YYwDQYJKoZIhvcNAQELBQAwODE2MDQGA1UEAwwtR0VBTlQgU1AgUHJveHkgKFNBTUwgU1Agc2lnbmluZyAmIGVuY3J5cHRpb24pMB4XDTIxMDEyNjAwMTgyM1oXDTM4MDExODAwMTgyM1owODE2MDQGA1UEAwwtR0VBTlQgU1AgUHJveHkgKFNBTUwgU1Agc2lnbmluZyAmIGVuY3J5cHRpb24pMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAssU24pfjRNJKVjjiehE6b2r/xeXGKj0QH/tyNHhH2o39y2wM77X5jdzCWj6flkdQy5u3TfTE+D8GE8sgtjn2P4sp4+IPybB1FZMAP2ttGRrIEgf5Llj6ZQeRdXjUA9T3IHOb/vatjH2GNeKbwjKQnXiS1+lkgMLfbGPQRHdX3v6vEbz7Ud4R0n/v43F1KBn+55NnNFmNNi8q3pUY14TgMAbvxwX3/8iZKv/DbouehHxYnQhk81k+KjOB3r+bvMpPy11X5bvape27vWiu6o5r9ATMwYiGhlas9XuBsJXDveZ7IUA92w3/HyvYTtxjBsQMZ6qXiscp/L9NSAb689MBAQIDAQABo1MwUTAdBgNVHQ4EFgQUvy7CxBl4XVdw8qTRWkq/3FOs7NYwHwYDVR0jBBgwFoAUvy7CxBl4XVdw8qTRWkq/3FOs7NYwDwYDVR0TAQH/BAUwAwEB/zANBgkqhkiG9w0BAQsFAAOCAQEAEYajlpU+qrs1yD90S12sdMbu19OdcEptbb29emJ4+ZxB/5rMGMnZwRuroOFxvODe2lYJaaYEBEhFlFgq2JxvduhStRMGrWzPleBPqJj97vrlYeaz7F45E6hrHjhoeK8s6AnynU2alct8UAkGk8a6vPCwJKZrDAZ/4gBI28uGT1Q0Ghe1Uxc8Et10zmCeXUrnuhGP1QabovhHVMtMwEWTUEiel+9edDJ6G5M/scYgHhNAngziMyhO2+a1QS+ytK70wYgWE+8r7O07VyIVaiqusIjZDiQtaxa7lzZ00R2kVkFzxE2MYGWc1anlIC5Yw3UKmhYeQikaSGolTKu3Dzt+TQ==',
];
