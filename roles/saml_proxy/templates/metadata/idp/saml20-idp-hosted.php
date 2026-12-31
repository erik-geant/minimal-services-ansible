<?php
/**
 * SAML 2.0 IdP configuration for simpleSAMLphp.
 *
 * See: https://rnd.feide.no/content/idp-hosted-metadata-reference
 */

$metadata['https://{{ saml_proxy_fqdns[0] }}/idp/saml2/idp/metadata.php'] = [
    /*
     * The hostname of the server (VHOST) that will use this SAML entity.
     *
     * Can be '__DEFAULT__', to use this entry by default.
     */
    'host' => '__DEFAULT__',

    /* X.509 key and certificate. Relative to the cert directory. */

    'scope' => [
        'terena.org', 'terena.nl'
    ],

    'privatekey' => 'server.key',
    'certificate' => 'server.crt',
    'sign.logout' => TRUE,
    /*
     * Authentication source to use. Must be one that is configured in
     * 'config/authsources.php'.
     */
    'auth' => 'terena-ldap',

    'OrganizationName' => [
        'en'  =>  'TERENA',
    ],

    'OrganizationDisplayName'  => [
        'en'  =>  'TERENA Secretariat',
    ],

    'OrganizationURL'  => 'https://www.terena.org',


    'AttributeNameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
    'attributeencodings' => [
        'urn:mace:dir:attribute-def:eduPersonTargetedID' => 'raw',
    ],

    'SingleSignOnServiceBinding' => [
        'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
    ],
];
