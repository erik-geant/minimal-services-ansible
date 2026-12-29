<?php
// The Googles :-)
$metadata['google.com/a/geant.org'] = array(
    'AssertionConsumerService'   =>
    array (
        0 =>
        array (
          'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
          'Location' => 'https://www.google.com/a/geant.org/acs',
          'index' => 0,
        ),
      ),
    'NameIDFormat'               => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
    'authproc' => array(
        85 => array(
            'class' => 'core:AttributeLimit',
            'mail',
            'uid',
        ),
        95 => array(
            'class' => 'saml:AttributeNameID',
            'identifyingAttribute' => 'mail',
            'Format' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
        ),
    ),
);
