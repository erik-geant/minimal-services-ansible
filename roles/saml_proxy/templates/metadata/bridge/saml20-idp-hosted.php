<?php

$metadata = [

    'https://{{ saml_proxy_fqdns[0] }}/bridge/google' => [
        'host'        => '__DEFAULT__',
        'privatekey'  => 'server.key',
        'certificate' => 'server.crt',
        'auth'        => 'google',
        'authproc'    =>  [
            50  =>  [
                'class' =>  'core:AttributeMap',
                'authoauth2:oidc2name',
            ],
        ],
    ],

    # 2011-03-11
    'https://{{ saml_proxy_fqdns[0] }}/bridge/linkedin' => [
        'host'        => '__DEFAULT__',
        'privatekey'  => 'server.key',
        'certificate' => 'server.crt',
        'auth'        => 'linkedin',
        'authproc'    =>  [
            50  =>  [
                'class' =>  'core:AttributeMap',
                'authoauth2:linkedin2name',
            ],
        ],
    ],

    'https://{{ saml_proxy_fqdns[0] }}/bridge/bitbucket' => [
        'host'        => '__DEFAULT__',
        'privatekey'  => 'server.key',
        'certificate' => 'server.crt',
        'auth'        => 'bitbucket',
        'authproc'    => [
            50  => [
                'class' => 'core:AttributeMap',
                'authoauth2:bitbucket2name',
            ],
        ],
    ],
];
