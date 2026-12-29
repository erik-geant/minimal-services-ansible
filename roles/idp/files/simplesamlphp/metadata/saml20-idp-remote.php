<?php
$metadata['https://sa-gw.surfconext.nl/second-factor-only/metadata'] = [
    # See https://wiki.surfnet.nl/display/SsID/SURFsecureID+Metadata+for+Service+Providers
    'certificate' => 'sa_production_saml_signing_certificate_2020_pem.crt',
    'metadata-set' => 'saml20-idp-remote',
    'signature.algorithm' => 'http://www.w3.org/2001/04/xmldsig-more#rsa-sha256',
    'SingleSignOnService' => [
        0 => [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://sa-gw.surfconext.nl/second-factor-only/single-sign-on',
        ]
    ],
    'redirect.sign' => true,
    // ssp has broken/fixed the fact that you could set this to null see #771
    //'NameIDPolicy' => null,
    // FIXME find out the correct URL to redirect users to
    // 'sfo:selfserviceUrl' => 'https://selfservice.pilot.stepup.surfconext.nl/',
];
