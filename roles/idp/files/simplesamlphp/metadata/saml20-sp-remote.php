<?php

// Define SFO (Second Factor Only) authproc filter steps, so we can easily
// include them in individual SP configurations.
// NOTE: they need to be added in order.

// Prepare the correct subject attribute
$sfo_step1 = [
    'class' => 'core:PHP',
    'code' => '$attributes["collabPersonId"] = ["urn:collab:person:geant.org:" . strtolower($attributes["sAMAccountName"][0]) ];',
];

// TODO: certificates are broken here.
// Do the actual SFO
$sfo_step2 = [
    'class' => 'stepupsfo:SFO',

    // Attribute to use as identifier to the SFO IdP
    'subjectattribute' => 'collabPersonId',

    // hosted sfo-sp metadata
    'entityID' => 'https://idp.geant.org/sfo-sp',
    // FIXME use dedicated key pair for this
    'certificate' => 'saml.crt',
    'privatekey' => 'saml.key',
    'signature.algorithm' => 'http://www.w3.org/2001/04/xmldsig-more#rsa-sha256',

    // EntityID as found in saml20-idp-remote.php
    'idpEntityid' => 'https://sa-gw.surfconext.nl/second-factor-only/metadata',

    // Desired minimum Level of Assurance
    // 2 = tiqr, 3 = yubi
    // See https://wiki.surfnet.nl/display/SsID/Using+Levels+of+Assurance+to+express+strength+of+authentication
    'loa' => 'http://surfconext.nl/assurance/sfo-level2',

    // optional: list of remote entityids/requesterids for which SFO
    // should NOT be performed, instead they will just pass through.
    // 'skipentities' => [],
];

// Ensure the AuthnContextClassRef is forwarded to the downstream SP
$sfo_step3 = [
    'class' => 'core:PHP',
    'code' => '
        $accr = \SAML2\Binding::getCurrentBinding()->receive()->getAssertions()[0]->getAuthnContextClassRef();
        $state["saml:AuthnContextClassRef"] = $accr;
    ',
];

// Add local metadata from each PHP file in the 'sp' directory
$directory = dirname(__FILE__).'/sp';
$files = scandir($directory);

foreach($files as $file) {
    if(preg_match('/^.*?\.php$/D', $file)) {
        $relfile = $directory . '/' . $file;
        if(is_readable($relfile)) {
            include($relfile);
        }
    }
}


?>
