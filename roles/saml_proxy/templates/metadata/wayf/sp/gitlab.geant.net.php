<?php
foreach(array("uat-git", "gitlab") as $githostname) {
  $metadata["https://{$githostname}.geant.net"] = array (
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'entityid' => "https://{$githostname}.geant.net",
    'sign_in_url' => "https://{$githostname}.geant.net/users/sign_in",
    // These are to be used in the overview page.
    // See https://wiki.geant.org/display/aai/Registering+services+with+the+GEANT+SAML+proxy
    'name' => 'GEANT internal Gitlab instance',
    'url' => 'https://gitlab.geant.net/',
    'description' => 'Gitlab',
    'contacts' =>
    array (
      0 =>
      array (
        'contactType' => 'administrative',
        'givenName' => '',
        'surName' => 'Software Development Team, Geant',
        'emailAddress' =>
        array (
          0 => 'support@swd.geant.org',
        ),
      ),
      1 =>
        array (
        'contactType' => 'support',
        'givenName' => '',
        'surName' => 'Software Development Team, Geant',
        'emailAddress' =>
        array (
          0 => 'support@swd.geant.org',
        ),
      ),
    ),


   {{ saml_proxy_wayf_sp_snippet_1 }}
    "authproc" => array(
{{ saml_proxy_wayf_smartattrs }}
      60 => array(
        'class' => 'core:PHP',
        'code'  =>   'if ($attributes["mail"][0] == "invalid_email_needs_updating") {
        $attributes["mail"] = array("federated-user-" . $attributes["TAL:user_id"][0] . "@no-email-attribute-from-saml.org");
  }',
  ),

      {% include 'metadata/grouper.php.j2' %},

      85 => array(
        "class" => "core:AttributeMap",
        'displayName' => 'name',
        'sn' => 'last_name',
        'givenName' => 'first_name',
        'isMemberOf' => 'GrouperGroups'
      ),

      90 => array(
        "class" => "core:AttributeLimit",
        "TAL:user_id",
        "mail",
        "name",
        "last_name",
        "first_name",
        "GrouperGroups"

      ),

      195 => array(
        'class' => 'saml:AttributeNameID',
        'identifyingAttribute' => 'TAL:user_id',
        'Format' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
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
        'Location' => "https://{$githostname}.geant.net/users/auth/saml/callback",
        'index' => 0,
        'isDefault' => true,

        'SingleLogoutService' =>
        array (
        ),
        'NameIDFormat' => 'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
        'attributes' =>
        array (
          0 => 'email',
          1 => 'name',
          2 => 'first_name',
          3 => 'last_name',
        ),
        'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:basic',
        'name' =>
        array (
          'en' => 'Required attributes',
        ),
        'description' =>
        array (
        ),
        'keys' =>
        array (
          0 =>
          array (
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIDbjCCAlagAwIBAgIJAKwTT7A0CP1AMA0GCSqGSIb3DQEBCwUAMEwxCzAJBgNVBAYTAk5MMRIwEAYDVQQHDAlBbXN0ZXJkYW0xDjAMBgNVBAoMBUdFQU5UMRkwFwYDVQQDDBBnaXRsYWIuZ2VhbnQub3JnMB4XDTE4MDgyMTEwMTkxNFoXDTE4MDkyMDEwMTkxNFowTDELMAkGA1UEBhMCTkwxEjAQBgNVBAcMCUFtc3RlcmRhbTEOMAwGA1UECgwFR0VBTlQxGTAXBgNVBAMMEGdpdGxhYi5nZWFudC5vcmcwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQDBuCH2jIjS5zDQssYrq7p6yFCMebES3xqt7MvHjUJXvF8klqXWmv4vNGrOqP/uF8qlK3wWzPSV44nMTHTjPJLYprY0vYVWM96hqk9yl78z9Js0hH8aAJad0utcNS+/khrxXgysurfg+MFknkPkMB7ZUe/pBCGAAvic8CIvN/cYLN6yuXJH6sx6wyJNBnoycQdoMPiv5C7A6LOqgtQKxKlS6m6qu3sokaxMIgA3XXWYV2ChkTBvOUthdB46lXSDfnzno0yHcAUhrnp0ALpJnv1HwzRwYKus1fNUZuM1v77MPAyOUGqKoAjCTOBDBvAjDPzKElh2uDuAKlUzTseFaTSdAgMBAAGjUzBRMB0GA1UdDgQWBBSxLPwKuA2+sIKM+Irm9TgUfM8thTAfBgNVHSMEGDAWgBSxLPwKuA2+sIKM+Irm9TgUfM8thTAPBgNVHRMBAf8EBTADAQH/MA0GCSqGSIb3DQEBCwUAA4IBAQCEFWI+4lFdCaxnKgHOcR4eL2NnnwombWLMKaop7lly24A8pmN2wgtCuA4NB4BtoZo2HIYEgoWANBhRtHzouXPJtpPG1Bl63hGKTcX0TvAciBvR2cv3EjrnB0ltfrhDSHtczv1eRCI3PkVuEDPEt54CChfV3Ysv6QvL3ZKXV8ntTINSO0qQEkyhJRBASSvv+C8yZnI3CwQPe/s//dpULLbjoWGA4l/Ynr6lcijJN9l/vdpjHZ8AiF5dY2FtQH5LrRb3BvC1IhMDlgwFltbsr1/q7DCiXEx0LMuqkX8H3DB41Y8RZwxppQCZXuaB90EwBVTx3eStj8AyDJv+GhPOioUE',
          ),
        ),
        'validate.authnrequest' => true,
      )
    )
  );
}
?>
