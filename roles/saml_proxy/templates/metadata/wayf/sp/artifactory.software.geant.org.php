<?php
$metadata['https://artifactory.software.geant.org'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'sign_in_url' => 'https://artifactory.software.geant.org/ui/login/',
  // These are to be used in the overview page.
  // See https://wiki.geant.org/display/aai/Registering+services+with+the+GEANT+SAML+proxy
  'name' => 'GÉANT Artifactory',
  'url' => 'https://artifactory.software.geant.org',
  'description' => 'JFrog Artifactory, set-up in July 2019 and maintained by the Poznan Supercomputing and Networking Center (PSNC). Intended for all GÉANT developers.',
  'contacts' => [
    [
      'contactType' => 'technical',
      'emailAddress' => [
        'psnc@software.geant.org',
      ],
    ],
    [
      'contactType' => 'support',
      'emailAddress' => [
        'psnc@software.geant.org',
      ],
    ],
  ],
  // Private attributes for internal use
  'status' => 'prod',
  'monitoring' => true,
  'public' => true,



  // Bag of attributs
  // This should be standardised, and included from a template
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),
    61 => array(
      'class' => 'saml:AttributeNameID',
      'identifyingAttribute' => 'uid',
      'Format' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
    ),

    {% include 'metadata/grouper.php.j2' %},

    90 => array(
      'class' => 'core:AttributeLimit',
      'uid',
      'mail',
      'displayName',
      'isMemberOf',
      'schacHomeOrganization',
    ),
    91 => array(
      'class' => 'core:AttributeMap',
      0 => 'name2oid',
    ),
  ),


  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://artifactory.software.geant.org/artifactory/webapp/saml/loginResponse',
      'index' => 1,
    ),
  ),
  'SingleLogoutService' =>
  array (
  ),
  'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
  'validate.authnrequest' => false,
  'saml20.sign.assertion' => true,
);
