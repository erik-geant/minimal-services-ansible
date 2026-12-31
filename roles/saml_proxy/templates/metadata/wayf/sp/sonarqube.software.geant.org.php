<?php
$metadata['https://sonarqube.software.geant.org/spmellon/metadata'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://sonarqube.software.geant.org/spmellon/metadata',
  'sign_in_url' => 'https://sonarqube.software.geant.org/spownapi/loginstart',  // These are to be used in the overview page.
  // See https://wiki.geant.org/display/aai/Registering+services+with+the+GEANT+SAML+proxy

  'description' => 'Automatic code review tool to detect bugs, vulnerabilities and code smells.
Intended audience: GÉANT developers. Software: Sonarqube. Went into production in 2014.',
  // Private attributes for internal use
  'status' => 'production',
  'monitoring' => true,
  'public' => true,

  'url' => 'https://sonarqube.software.geant.org/',


  'contacts' =>
  array (
    0 =>
    array (
      'contactType' => 'technical',
      'givenName' => 'Help Team',
      'emailAddress' =>
      array (
        0 => 'mailto:help@software.geant.org',
      ),
    ),
  ),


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
      'Location' => 'https://sonarqube.software.geant.org/spmellon/postResponse',
      'index' => 0,
      'isDefault' => true,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://sonarqube.software.geant.org/spmellon/artifactResponse',
      'index' => 1,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://sonarqube.software.geant.org/spmellon/paosResponse',
      'index' => 2,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://sonarqube.software.geant.org/spownapi/logout',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://sonarqube.software.geant.org/spownapi/logout',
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
      'X509Certificate' => 'MIICyjCCAbICCQDo3snpzvom6zANBgkqhkiG9w0BAQsFADAnMSUwIwYDVQQDDBxz
b25hcnF1YmUuc29mdHdhcmUuZ2VhbnQub3JnMB4XDTIwMDMwOTEzMjgyNloXDTMw
MDMwOTEzMjgyNlowJzElMCMGA1UEAwwcc29uYXJxdWJlLnNvZnR3YXJlLmdlYW50
Lm9yZzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBANuIoYNQnl2/zCVz
EERvAdhaY/YLU1odRrTIQoDBGLPIOLAX/fmuLWZKDnT94ddjlY8JJT3AxRW4P8jR
UqGC7/wbIrhW/cHFFSHcAqCbm6s7PbenUFxX6bmBHPTuFfCYzH1zGHZ4kqtxJU0+
W9Ikax2qeitgmcVwyLeQP1Z6OgcJoCf9mSm3FKcf4TmimksL9ruxYjtKjG00tUlB
ob3+J+dsjZKB/7qDHZpfBh+FjjlbLxwpiuE6nX5MDmPAX9sM7RvdbTjiFDMrWPdP
Q+SSkHmD91YzNNQPA9CtKln53qLfdtsQnuEagbXd8s1Hk+SfWdeLpPdDqNo0FsG4
jp2rHCMCAwEAATANBgkqhkiG9w0BAQsFAAOCAQEAa6phZ4ljiUZAZqJwK/Vcy2+v
3/oJbBuCqEVRguPBxzq8TuVPjAKjgpY09/t13EiLgCrnZnZrlIdmmzouc/6i0OZE
nXXp3smxXcWr/UHFKqz5el9w93I9omiisE1nDIA+5kM4IX37NJQQ2uUR/fIcphMD
pByK7Obzrlif91VQiLXrMbxuhwzhx00GhuO36hDobpP+r2OPmYfz/dEdjdK4n55j
0zIgT62apQi72aXVtlo3w1YSOuytAeTmklr03rQsyC7c3QjJzP8gEmbAaO0Jo96T
DrbFG/6FJBa3bEv3pgd6VbAYLOGhjjDosGuhtjZbIdnIqJsozA3Z71mEzgDmFg==',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIICyjCCAbICCQDo3snpzvom6zANBgkqhkiG9w0BAQsFADAnMSUwIwYDVQQDDBxz
b25hcnF1YmUuc29mdHdhcmUuZ2VhbnQub3JnMB4XDTIwMDMwOTEzMjgyNloXDTMw
MDMwOTEzMjgyNlowJzElMCMGA1UEAwwcc29uYXJxdWJlLnNvZnR3YXJlLmdlYW50
Lm9yZzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBANuIoYNQnl2/zCVz
EERvAdhaY/YLU1odRrTIQoDBGLPIOLAX/fmuLWZKDnT94ddjlY8JJT3AxRW4P8jR
UqGC7/wbIrhW/cHFFSHcAqCbm6s7PbenUFxX6bmBHPTuFfCYzH1zGHZ4kqtxJU0+
W9Ikax2qeitgmcVwyLeQP1Z6OgcJoCf9mSm3FKcf4TmimksL9ruxYjtKjG00tUlB
ob3+J+dsjZKB/7qDHZpfBh+FjjlbLxwpiuE6nX5MDmPAX9sM7RvdbTjiFDMrWPdP
Q+SSkHmD91YzNNQPA9CtKln53qLfdtsQnuEagbXd8s1Hk+SfWdeLpPdDqNo0FsG4
jp2rHCMCAwEAATANBgkqhkiG9w0BAQsFAAOCAQEAa6phZ4ljiUZAZqJwK/Vcy2+v
3/oJbBuCqEVRguPBxzq8TuVPjAKjgpY09/t13EiLgCrnZnZrlIdmmzouc/6i0OZE
nXXp3smxXcWr/UHFKqz5el9w93I9omiisE1nDIA+5kM4IX37NJQQ2uUR/fIcphMD
pByK7Obzrlif91VQiLXrMbxuhwzhx00GhuO36hDobpP+r2OPmYfz/dEdjdK4n55j
0zIgT62apQi72aXVtlo3w1YSOuytAeTmklr03rQsyC7c3QjJzP8gEmbAaO0Jo96T
DrbFG/6FJBa3bEv3pgd6VbAYLOGhjjDosGuhtjZbIdnIqJsozA3Z71mEzgDmFg==',
    ),
  ),
  'validate.authnrequest' => true,
  'saml20.sign.assertion' => true,
);
