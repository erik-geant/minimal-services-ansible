<?php

$metadata['https://e-academy.geant.org/moodle/auth/saml2/sp/metadata.php'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://e-academy.geant.org/moodle/auth/saml2/sp/metadata.php',
  'sign_in_url' => 'https://e-academy.geant.org/moodle/login/index.php',
  'description' =>
  array (
    'en' => 'GÉANT eAcademy',
  ),
  'OrganizationName' =>
  array (
    'en' => 'GÉANT eAcademy',
  ),
  'name' =>
  array (
    'en' => 'GÉANT eAcademy',
  ),
  'OrganizationDisplayName' =>
  array (
    'en' => 'GÉANT eAcademy',
  ),
  'url' =>
  array (
    'en' => 'https://e-academy.geant.org/moodle',
  ),
  'OrganizationURL' =>
  array (
    'en' => 'https://e-academy.geant.org/moodle',
  ),
  'contacts' =>
  array (
    0 =>
    array (
      'contactType' => 'technical',
      'givenName' => 'Admin',
      'surName' => 'User',
      'emailAddress' =>
      array (
        0 => 'noreply@e-academy.geant.org',
      ),
    ),
  ),
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://e-academy.geant.org/moodle/auth/saml2/sp/saml2-acs.php/e-academy.geant.org',
      'index' => 0,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://e-academy.geant.org/moodle/auth/saml2/sp/saml1-acs.php/e-academy.geant.org',
      'index' => 1,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://e-academy.geant.org/moodle/auth/saml2/sp/saml2-acs.php/e-academy.geant.org',
      'index' => 2,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://e-academy.geant.org/moodle/auth/saml2/sp/saml1-acs.php/e-academy.geant.org',
      'index' => 3,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://e-academy.geant.org/moodle/auth/saml2/sp/saml2-logout.php/e-academy.geant.org',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEBTCCAu2gAwIBAgIBADANBgkqhkiG9w0BAQsFADCBnDEPMA0GA1UEAwwGbW9vZGxlMQswCQYDVQQGEwJBVTEUMBIGA1UEBwwLbW9vZGxldmlsbGUxKjAoBgkqhkiG9w0BCQEWG25vcmVwbHlAZS1hY2FkZW15LmdlYW50Lm9yZzEYMBYGA1UECgwPR8OJQU5UIGVBY2FkZW15MQ8wDQYDVQQIDAZtb29kbGUxDzANBgNVBAsMBm1vb2RsZTAeFw0xNzA4MDgxNTMyMTlaFw0yNzA4MDYxNTMyMTlaMIGcMQ8wDQYDVQQDDAZtb29kbGUxCzAJBgNVBAYTAkFVMRQwEgYDVQQHDAttb29kbGV2aWxsZTEqMCgGCSqGSIb3DQEJARYbbm9yZXBseUBlLWFjYWRlbXkuZ2VhbnQub3JnMRgwFgYDVQQKDA9Hw4lBTlQgZUFjYWRlbXkxDzANBgNVBAgMBm1vb2RsZTEPMA0GA1UECwwGbW9vZGxlMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAx9F/a7Dqmui5mah1HSSWrZfY5pBhJKd1rW59ZlyP0AP9gPCX9RtTVrlFXcD7iumklFzeClXtQNXSB9ahWIJmcvqSnc3AH6t0g9fw6Px6Cmbb/2+TsqtKnvlbcpfsZTSnh8qg48bbH9QvtmVrDnK9OeK2tlnEGwvt/FC0SnnKzTOzgigJFqn8/ur8I62LH8lMGlIPJKAvZYhfOyqGIxKSHGrzi6GiNcnaj+Hora5TnbmxpetVdvctg/f5TSj9280aHZvj/ylmJsVNw5f//lb/QtC27FCTe4AejSgfm4nxfPtZl7sFKbpY10NksQFLU9NW7vHSCvLy1afPCc3oYh02pwIDAQABo1AwTjAdBgNVHQ4EFgQUwSHYvoOm9Yq9JrbLLOsoWDccxE8wHwYDVR0jBBgwFoAUwSHYvoOm9Yq9JrbLLOsoWDccxE8wDAYDVR0TBAUwAwEB/zANBgkqhkiG9w0BAQsFAAOCAQEAG3EEwTfAP0MlGostm06WTJ5Fb4UXwRIU12UrRJyENwlQ1tCtYVrhUsZG1/ePwxNfoWLZ5U8k5uXdkUVBa2ZnUvS5JpI7uYgEt3RbVUFdB8yOcEP8rTlps5tT6cErIqxm9s8O8Yz222NxcNTKAhNUdvE8EyXzRn/PKUMzA1jJNrau+MvBMDqTiRaKWODq1rDPO7+uyz9Z8cCn6cjBwSBfNP+kbkeUmwQlisQ95GqFRz0HZwumlRlPua7Q80aPaD/xy66xvWCu388Wv+d/qWBwoCWjRvN5qINCyU0hOyrtHpNg7AQSGWYkzOYIFzwtahTQgdrE+TPH5sAi1mKYlgXzGg==',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEBTCCAu2gAwIBAgIBADANBgkqhkiG9w0BAQsFADCBnDEPMA0GA1UEAwwGbW9vZGxlMQswCQYDVQQGEwJBVTEUMBIGA1UEBwwLbW9vZGxldmlsbGUxKjAoBgkqhkiG9w0BCQEWG25vcmVwbHlAZS1hY2FkZW15LmdlYW50Lm9yZzEYMBYGA1UECgwPR8OJQU5UIGVBY2FkZW15MQ8wDQYDVQQIDAZtb29kbGUxDzANBgNVBAsMBm1vb2RsZTAeFw0xNzA4MDgxNTMyMTlaFw0yNzA4MDYxNTMyMTlaMIGcMQ8wDQYDVQQDDAZtb29kbGUxCzAJBgNVBAYTAkFVMRQwEgYDVQQHDAttb29kbGV2aWxsZTEqMCgGCSqGSIb3DQEJARYbbm9yZXBseUBlLWFjYWRlbXkuZ2VhbnQub3JnMRgwFgYDVQQKDA9Hw4lBTlQgZUFjYWRlbXkxDzANBgNVBAgMBm1vb2RsZTEPMA0GA1UECwwGbW9vZGxlMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAx9F/a7Dqmui5mah1HSSWrZfY5pBhJKd1rW59ZlyP0AP9gPCX9RtTVrlFXcD7iumklFzeClXtQNXSB9ahWIJmcvqSnc3AH6t0g9fw6Px6Cmbb/2+TsqtKnvlbcpfsZTSnh8qg48bbH9QvtmVrDnK9OeK2tlnEGwvt/FC0SnnKzTOzgigJFqn8/ur8I62LH8lMGlIPJKAvZYhfOyqGIxKSHGrzi6GiNcnaj+Hora5TnbmxpetVdvctg/f5TSj9280aHZvj/ylmJsVNw5f//lb/QtC27FCTe4AejSgfm4nxfPtZl7sFKbpY10NksQFLU9NW7vHSCvLy1afPCc3oYh02pwIDAQABo1AwTjAdBgNVHQ4EFgQUwSHYvoOm9Yq9JrbLLOsoWDccxE8wHwYDVR0jBBgwFoAUwSHYvoOm9Yq9JrbLLOsoWDccxE8wDAYDVR0TBAUwAwEB/zANBgkqhkiG9w0BAQsFAAOCAQEAG3EEwTfAP0MlGostm06WTJ5Fb4UXwRIU12UrRJyENwlQ1tCtYVrhUsZG1/ePwxNfoWLZ5U8k5uXdkUVBa2ZnUvS5JpI7uYgEt3RbVUFdB8yOcEP8rTlps5tT6cErIqxm9s8O8Yz222NxcNTKAhNUdvE8EyXzRn/PKUMzA1jJNrau+MvBMDqTiRaKWODq1rDPO7+uyz9Z8cCn6cjBwSBfNP+kbkeUmwQlisQ95GqFRz0HZwumlRlPua7Q80aPaD/xy66xvWCu388Wv+d/qWBwoCWjRvN5qINCyU0hOyrtHpNg7AQSGWYkzOYIFzwtahTQgdrE+TPH5sAi1mKYlgXzGg==',
    ),
  ),
  'validate.authnrequest' => true,
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    // prepend 'federated-user-' to tal_id. 
    60 => array(
      'class' => 'core:PHP',
      'code' => '$attributes["TAL:user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),
  ),
);
