<?php
foreach(array(
  "test-brian.geant.org",
  "uat-brian.geant.org",
  "prod-brian.geant.org",
  "brian.geant.org",
  "test-poller-ui01.geant.org",
  "test-poller-ui02.geant.org",
  "uat-poller-ui01.geant.org",
  "uat-poller-ui02.geant.org",
  "prod-poller-ui01.geant.org",
  "prod-poller-ui02.geant.org")
  as $fqdn) {
  $metadata["https://{$fqdn}/mellon/metadata"] = array (
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'entityid' => "https://{$fqdn}/mellon/metadata",
    'sign_in_url' => "https://{$fqdn}/",
    // These are to be used in the overview page.
    // See https://wiki/display/aai/Registering+services+with+the+GEANT+SAML+proxy
    'name' => "Poller UI ({$fqdn})",
    'url' => "https://{$fqdn}/",
    'description' => 'Poller UI is a user interface for Geant Poller. Intended audience: Networking teams. First set up in August 2020. Software type/version: Grafana',
    'contacts' => [
      [
        'contactType' => 'technical',
        'emailAddress' => [
          'swd@geant.org',
        ],
      ],
      [
        'contactType' => 'support',
        'emailAddress' => 'swd@geant.org',
      ],
    ],
    // Private attributes for internal use
    'status' => 'test',
    'monitoring' => true,
    'public' => false,
    // Bag of attributs
    // This should be standardised, and included from a template
   {{ saml_proxy_wayf_sp_snippet_1 }}
    'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
      60=> array(
        'class' => 'core:PHP',
        'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
      ),

      {% include 'metadata/grouper.php.j2' %},

      90 => array(
        'class' => 'core:AttributeLimit',
        'uid',
        'mail',
        'displayName',
        'isMemberOf',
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
        'Location' => "https://{$fqdn}/mellon/postResponse",
        'index' => 0,
        'isDefault' => true,
      ),
      1 =>
      array (
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
        'Location' => "https://{$fqdn}/mellon/artifactResponse",
        'index' => 1,
      ),
      2 =>
      array (
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
        'Location' => "https://{$fqdn}/mellon/paosResponse",
        'index' => 2,
      ),
    ),
    'SingleLogoutService' =>
    array (
      0 =>
      array (
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
        'Location' => "https://{$fqdn}/mellon/logout",
      ),
      1 =>
      array (
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        'Location' => "https://{$fqdn}/mellon/logout",
      ),
    ),
    'NameIDFormat' => 'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
    'keys' =>
    array (
      0 =>
      array (
        'encryption' => false,
        'signing' => true,
        'type' => 'X509Certificate',
        'X509Certificate' => 'MIICtDCCAZwCCQDzhrHdLFX4CjANBgkqhkiG9w0BAQsFADAcMRowGAYDVQQDDBF0ZXN0LXBvbGxlci1hZG1pbjAeFw0xOTEyMDkxNjEzMjhaFw0yOTEyMDgxNjEzMjhaMBwxGjAYBgNVBAMMEXRlc3QtcG9sbGVyLWFkbWluMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAvC++rPDY9BZ725HILWBKEL9CI8I2GIiucnhbW1ENOxrIRaQiSXf20cdiGaW32brftdts06EEpHQvhnhhZnCFm8ZwLObpyP/W/toeBJOXHI0xV0u1Oaanpkd/kcUJzc7cqS7tqz7K1BARYj6TtgANQESIkBBOa8mE4tnUBsRMR97C9csouW7esRSrpeMhDdzzkB4zmOMkyKBjFhy9L11TJFWNJkmb2YxWWoJVpC+3Y2Tuy8iEQBaLbKJXXpCjESEMExFm9qOUrYAD9ToBiR0RP1kl7o9qKi4ysWt7C8qX4JUsOZLsJcEo/rTd1MBSuhl0JRQ24QeSODlIfsFZs4M1RQIDAQABMA0GCSqGSIb3DQEBCwUAA4IBAQC2qVBMvzByDDIfDOw0Jjjp6L03t16Lzmrz77E946zihAb9pGYfTMAJ3XFtEquG0309o4M679VlWxNOKceFZ8U2aLLZx8k+g88gaGmQ9RTpM5mI6PhNvEEuR/5Gmmd7mq59J21eZdCLKSj+LRBG932q+VFvAi/6sfEN41wjMR61vSlDWHDFFGMobHQSX7vUEX7ZHXPJwSevN4LZB0j3kISshilY/0HbJY5tQa+sO6b3As4XAkXRpQyuWzHGS0q2QiYdqbhipMStxGDtQoO2OP2UOY08PFWfJBEdgEjJYb4ZHkmU3YHJW/AuX70ERqxc8okLyWpVggbF2ps5AqhjDCtQ',
      ),
      1 =>
      array (
        'encryption' => true,
        'signing' => false,
        'type' => 'X509Certificate',
        'X509Certificate' => 'MIICtDCCAZwCCQDzhrHdLFX4CjANBgkqhkiG9w0BAQsFADAcMRowGAYDVQQDDBF0ZXN0LXBvbGxlci1hZG1pbjAeFw0xOTEyMDkxNjEzMjhaFw0yOTEyMDgxNjEzMjhaMBwxGjAYBgNVBAMMEXRlc3QtcG9sbGVyLWFkbWluMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAvC++rPDY9BZ725HILWBKEL9CI8I2GIiucnhbW1ENOxrIRaQiSXf20cdiGaW32brftdts06EEpHQvhnhhZnCFm8ZwLObpyP/W/toeBJOXHI0xV0u1Oaanpkd/kcUJzc7cqS7tqz7K1BARYj6TtgANQESIkBBOa8mE4tnUBsRMR97C9csouW7esRSrpeMhDdzzkB4zmOMkyKBjFhy9L11TJFWNJkmb2YxWWoJVpC+3Y2Tuy8iEQBaLbKJXXpCjESEMExFm9qOUrYAD9ToBiR0RP1kl7o9qKi4ysWt7C8qX4JUsOZLsJcEo/rTd1MBSuhl0JRQ24QeSODlIfsFZs4M1RQIDAQABMA0GCSqGSIb3DQEBCwUAA4IBAQC2qVBMvzByDDIfDOw0Jjjp6L03t16Lzmrz77E946zihAb9pGYfTMAJ3XFtEquG0309o4M679VlWxNOKceFZ8U2aLLZx8k+g88gaGmQ9RTpM5mI6PhNvEEuR/5Gmmd7mq59J21eZdCLKSj+LRBG932q+VFvAi/6sfEN41wjMR61vSlDWHDFFGMobHQSX7vUEX7ZHXPJwSevN4LZB0j3kISshilY/0HbJY5tQa+sO6b3As4XAkXRpQyuWzHGS0q2QiYdqbhipMStxGDtQoO2OP2UOY08PFWfJBEdgEjJYb4ZHkmU3YHJW/AuX70ERqxc8okLyWpVggbF2ps5AqhjDCtQ',
      ),
    ),
    'validate.authnrequest' => true,
    'saml20.sign.assertion' => true,
  );
}
?>
