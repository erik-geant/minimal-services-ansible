<?php
$metadata['https://eu1.getyooz.com/auth/realms/yooz'] = array (
    'entityid' => 'https://eu1.getyooz.com/auth/realms/yooz',
    'authproc' => array(
        80 => array(
          'class' => 'saml:AttributeNameID',
          'Format' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
          'identifyingAttribute' => 'mail',
        ),
        85 => array(
            'class' => 'core:AttributeLimit',
            # Dummy attribute to make sure we do not release any attributes
            'foobar',
            'uid',
        ),
    ),
    'contacts' =>
    array (
    ),
    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' =>
    array (
        0 =>
        array (
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://eu1.getyooz.com/auth/realms/yooz/broker/geant_rising_idp/endpoint',
            'index' => 1,
            'isDefault' => true,
        ),
    ),
    'SingleLogoutService' =>
    array (
        0 =>
        array (
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://eu1.getyooz.com/auth/realms/yooz/broker/geant_rising_idp/endpoint',
        ),
    ),
    // 'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
    'keys' =>
    array (
        0 =>
        array (
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIClzCCAX8CBgFXvUjOHjANBgkqhkiG9w0BAQsFADAPMQ0wCwYDVQQDDAR5b296MB4XDTE2MTAxMzA5MDIyN1oXDTI2MTAxMzA5MDQwN1owDzENMAsGA1UEAwwEeW9vejCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAJr+m8HX/a/AaKOrAmP/ffpaFVHcNO+28TiCC2ByDjRNR+i6Pgrz3NhPPEViNloViCck6ib7pD+NU/jbSqky/xEtIR+b2oDgJJGfxu9o/KAu0oClBRGjki+bmPSBNyCMuE73ww6WI60mxzFsXaSedBraKXMl0QT/Lpgsa0IYyHK6+ByXei9JSz19T+hYE/zyQymf6PGRckEnX9sPj45E/BZQt6xZXmLAFwytaBzqY6dFUD3RJ5SW1YvntxSDs9CTSvXDAPrQbDH+fvkOPKAPF6ssp2ZS37SzdL2ukUwgdpZD1OKQ+WmQwvNH3b1RqooMoOZZeOUsbqmP2jpvFsckJikCAwEAATANBgkqhkiG9w0BAQsFAAOCAQEAO/7IboZo2HAO8AWKMZWdrDTSg8Qd//ySF+YzGXYfDcD6KzDee1yx/nbh+/hspetgTVJ5/W09D/u+glWZIa8tvzz/0ttcSOsg55M1ykpFQuJRdnPO/qYuvOCW0DrwGCa2acCpE+AFu07lDaZZeM7jkt0qfroWgVyVutGlHSzwyRkeCpsAxpqE9pA1YXKn/5+cOaNbe6Gj9+qHNAP/yGd+KUpV5gCN+bL0TULza13EjoixSQevb4rcj9MSuzn7DoKw68mpoibxYVkBCUJcWLQxlJAXgqpK+F7MhH9ymHfv4cnwtBLEN9ZVxN6/774jWGwQ1NqPLomTDLofNgIhhDkIKA==',
        ),
    ),
    'validate.authnrequest' => false,
    'saml20.sign.assertion' => false,
);
