<?php
$metadata['https://heimdall.geant.org/saml'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://heimdall.geant.org/saml',

   {{ saml_proxy_wayf_sp_snippet_1 }}
  "authproc" => array(
{{ saml_proxy_wayf_smartattrs }}

    60=> array(
      "class" => "core:PHP",
      "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    {% include 'metadata/grouper.php.j2' %},

    90 => array(
      "class" => "core:AttributeLimit",
      "uid",
      "displayName",
      "mail",
      "isMemberOf",
    ),
  ),


  'name'        => 'AWS SAML To JWT Entity',
  'url'         => 'https://heimdall.geant.org/saml',
  'description' => 'Performs SAML Authentication and converts the response to JWT for stateless/serverless applications. The service is a stopgap for service-catalogue until eduteams is ready',

  'contacts' =>
  array (
    0 =>
    array (
      'contactType' => 'administrative',
      'givenName' => '',
      'surName' => 'GEANT SWD',
      'emailAddress' =>
      array (
        0 => 'help@geant.org',
      ),
   ),
    1 =>
    array (
      'contactType' => 'support',
      'givenName' => '',
      'surName' => 'GEANT SWD',
      'emailAddress' =>
      array (
        0 => 'help@geant.org',
      ),
    ),
  ),


  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://heimdall.geant.org/saml/SSO',
      'index' => 0,
      'isDefault' => true,
    ),
  ),
  'SingleLogoutService' =>
  array (
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'RSAKeyValue',
      'Modulus' => 'vhzp9Tk7zQC+q5cpS36FMaaX3uQp6Sksnh+EnFtKFKeR4lKPmmgCSmVZkFdkgd7cE/vfFBInrQdb
2rvLZrICdQbyLDuhQJUyqZHK52nbtP5FNcRN7V9LjpBB3CsUznenQoJLrpdPogSMDlSPjeLTaeB6
97EdZTt7IAmWDQmWWb8=',
      'Exponent' => 'AQAB',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'RSAKeyValue',
      'Modulus' => 'vhzp9Tk7zQC+q5cpS36FMaaX3uQp6Sksnh+EnFtKFKeR4lKPmmgCSmVZkFdkgd7cE/vfFBInrQdb
2rvLZrICdQbyLDuhQJUyqZHK52nbtP5FNcRN7V9LjpBB3CsUznenQoJLrpdPogSMDlSPjeLTaeB6
97EdZTt7IAmWDQmWWb8=',
      'Exponent' => 'AQAB',
    ),
  ),
  'validate.authnrequest' => false,
  'saml20.sign.assertion' => true,
);
?>
