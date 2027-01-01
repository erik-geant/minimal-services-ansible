<?php

$metadata['https://geant.slack.com'] = array(
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://geant.slack.com/sso/saml',
      'index' => 0,
    ),
  ),

  // https://get.slack.help/hc/en-us/articles/205168057
  'authproc' => array(

    /*
     * Temporarily disable SFO (2FA with SURFconext) for Slack.
     *
    // Prepare SFO attribute
    24 => $sfo_step1,

    // Decide whether to do SFO
    25 => [
        'class' => 'cirrusgeneral:PhpConditionalAuthProcInserter',
        // Matrix of GEANT Staff IdP usernames and SPs for which to skip MFA.
        // This is configured through a YAML file.
        'condition' => '
        $skip_mfa_users_sps = yaml_parse_file("/etc/simplesamlphp/skip_mfa.yml");
        foreach($skip_mfa_users_sps as $combo) {
            if( in_array($attributes["sAMAccountName"][0], $combo["usernames"]) and
              in_array("https://geant.slack.com", $combo["sps"])) {
                return true;
            }
        }
        ;',
        'authproc' => [
            [
                'class' => 'core:PHP',
                'code' => '\SimpleSAML\Logger::info("Skipping SFO (Single Factor Only) for user " .
                    $attributes["sAMAccountName"][0] . " that accessed SP https://geant.slack.com");'
            ],
        ],
        // For all other users, trigger SFO
        'elseAuthproc' => [
            $sfo_step2,
        ]
    ],
     */

    80 => array(
      'class' => 'core:PHP',
        'code' => '
            if(isset($attributes["mail"])) {
                $parts = explode("@", $attributes["mail"][0]);
                \SimpleSAML\Logger::debug("Using local part of e-mail adress as Slack username: \'" . strtolower($parts[0]) ."\'");
                $attributes["User.Username"] = array(strtolower($parts[0]));
            }
            ',
        ),


  83 => array(
    'class' => 'saml:PersistentNameID',
    'identifyingAttribute' => 'uid',
  ),


  85 => array(
    'class' => 'core:AttributeMap',
    'mail' => 'User.Email',
    'givenName' => 'first_name',
    'sn' => 'last_name',
  ),

        90 => array(
    'class' => 'core:AttributeLimit',
    'User.Username',
    'User.Email',
    'first_name',
    'last_name',
    'uid',
        ),
    ),
    'simplesaml.nameidattribute' => 'User.Username',
            
);
