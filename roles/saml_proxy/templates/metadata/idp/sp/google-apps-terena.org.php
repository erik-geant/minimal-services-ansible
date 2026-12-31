<?php
$metadata['google.com/a/terena.org'] = [
    'AssertionConsumerService'   => [
        [
            'Binding' =>    'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' =>    'https://www.google.com/a/terena.org/acs',
            'index' =>  0,
        ],
    ],
    'NameIDFormat'               => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
    'authproc' => [
        61 => [
            'class' => 'saml:AttributeNameID',
            'identifyingAttribute' => 'mail',
            'Format' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
        ],
        85 => [
            'class' => 'core:AttributeLimit',
            'mail',
        ],
    ],
];
