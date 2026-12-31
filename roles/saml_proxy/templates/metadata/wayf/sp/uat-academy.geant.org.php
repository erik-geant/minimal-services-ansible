<?php

$metadata['https://uat-academy.geant.org/moodle/auth/saml2/sp/metadata.php'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://uat-academy.geant.org/moodle/auth/saml2/sp/metadata.php',
  'sign_in_url' => 'https://uat-academy.geant.org/moodle/login/index.php',
  'description' =>
  array (
    'en' => 'GÉANT eAcademy Testsite',
  ),
  'OrganizationName' =>
  array (
    'en' => 'GÉANT eAcademy Testsite',
  ),
  'name' =>
  array (
    'en' => 'GÉANT eAcademy Testsite',
  ),
  'OrganizationDisplayName' =>
  array (
    'en' => 'GÉANT eAcademy Testsite',
  ),
  'url' =>
  array (
    'en' => 'https://uat-academy.geant.org/moodle',
  ),
  'OrganizationURL' =>
  array (
    'en' => 'https://uat-academy.geant.org/moodle',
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
        0 => 'noreply@test-moodle01.geant.org',
      ),
    ),
  ),
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://uat-academy.geant.org/moodle/auth/saml2/sp/saml2-acs.php/uat-academy.geant.org',
      'index' => 0,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://uat-academy.geant.org/moodle/auth/saml2/sp/saml1-acs.php/uat-academy.geant.org',
      'index' => 1,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://uat-academy.geant.org/moodle/auth/saml2/sp/saml2-acs.php/uat-academy.geant.org',
      'index' => 2,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://uat-academy.geant.org/moodle/auth/saml2/sp/saml1-acs.php/uat-academy.geant.org',
      'index' => 3,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://uat-academy.geant.org/moodle/auth/saml2/sp/saml2-logout.php/uat-academy.geant.org',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID7jCCAtagAwIBAgIBADANBgkqhkiG9w0BAQsFADCBjzEPMA0GA1UEAwwGbW9vZGxlMQswCQYDVQQGEwJBVTEUMBIGA1UEBwwLbW9vZGxldmlsbGUxHTAbBgkqhkiG9w0BCQEWDmdsYWRAZ2VhbnQub3JnMRgwFgYDVQQKDA9Hw4lBTlQgZUFjYWRlbXkxDzANBgNVBAgMBm1vb2RsZTEPMA0GA1UECwwGbW9vZGxlMB4XDTI0MDIyMDIwNDI1OFoXDTM0MDIxNzIwNDI1OFowgY8xDzANBgNVBAMMBm1vb2RsZTELMAkGA1UEBhMCQVUxFDASBgNVBAcMC21vb2RsZXZpbGxlMR0wGwYJKoZIhvcNAQkBFg5nbGFkQGdlYW50Lm9yZzEYMBYGA1UECgwPR8OJQU5UIGVBY2FkZW15MQ8wDQYDVQQIDAZtb29kbGUxDzANBgNVBAsMBm1vb2RsZTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAMgRDIL3VfXbXvTgviWLDun/Emy0iL5drmo58h2TQQQDauxVDiQT9L3XoWPCbN/Iprer6qHEBh92aNFHJqfaGJRluy4GYUtC8NT2TOLfC2Ve3xGrAVgwqdNygFgr1jAauh4jAG9Cxha9eV7FsnkT4e486lVuNmaPw4dfqrClsNS6IRnCiNrsoVqMbfapLXQ4ayd5X85xuFwqVp+V9ePfyB+imEaJFPNhk1RhHyZH8ZoYj0WhCDbtjy152PVpliKRJlYiCuuQpRv2T0R/f5adCTgqXvZ2v4cFNW4AKyilkvbvXpxPB0ltAwJoubnkX5PtFN5wyhT9uKb2haV/AcVI5ysCAwEAAaNTMFEwHQYDVR0OBBYEFN0m1fduUI1T1TvEj7QwZMQ9mBnDMB8GA1UdIwQYMBaAFN0m1fduUI1T1TvEj7QwZMQ9mBnDMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBALLAhCBV2opInEo5U+JcpyycOI9qDbrx3EoVGxQblDwlehtZgpzAWn9fwF+55nPYwk6AeoY/Z1PK4NqjcBwU2bJZ5IF5U0LoVLXaHOyj0mNzN8WJ2myRuIQouQIcS37aWw32HAz83c5szd9u/Pqh95O+uX08yRjYfZep1Dp4XFuOa2Nm4uXHLN+VkQsAtYd/nCnV2/wB3oH6OkciOGgmIOp1yiSk81qgrAcKhfSBXnQK6fyeAMDjl4Zyktx1yZsqsSsOtTuKdDENpyC1KHtUF67WtozQHgdrHS+d8BUwZ/Vhx0xWZhm4PRp95atQcB4B6t130P4JLwuiSUpDrhFMC1k=',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID7jCCAtagAwIBAgIBADANBgkqhkiG9w0BAQsFADCBjzEPMA0GA1UEAwwGbW9vZGxlMQswCQYDVQQGEwJBVTEUMBIGA1UEBwwLbW9vZGxldmlsbGUxHTAbBgkqhkiG9w0BCQEWDmdsYWRAZ2VhbnQub3JnMRgwFgYDVQQKDA9Hw4lBTlQgZUFjYWRlbXkxDzANBgNVBAgMBm1vb2RsZTEPMA0GA1UECwwGbW9vZGxlMB4XDTI0MDIyMDIwNDI1OFoXDTM0MDIxNzIwNDI1OFowgY8xDzANBgNVBAMMBm1vb2RsZTELMAkGA1UEBhMCQVUxFDASBgNVBAcMC21vb2RsZXZpbGxlMR0wGwYJKoZIhvcNAQkBFg5nbGFkQGdlYW50Lm9yZzEYMBYGA1UECgwPR8OJQU5UIGVBY2FkZW15MQ8wDQYDVQQIDAZtb29kbGUxDzANBgNVBAsMBm1vb2RsZTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAMgRDIL3VfXbXvTgviWLDun/Emy0iL5drmo58h2TQQQDauxVDiQT9L3XoWPCbN/Iprer6qHEBh92aNFHJqfaGJRluy4GYUtC8NT2TOLfC2Ve3xGrAVgwqdNygFgr1jAauh4jAG9Cxha9eV7FsnkT4e486lVuNmaPw4dfqrClsNS6IRnCiNrsoVqMbfapLXQ4ayd5X85xuFwqVp+V9ePfyB+imEaJFPNhk1RhHyZH8ZoYj0WhCDbtjy152PVpliKRJlYiCuuQpRv2T0R/f5adCTgqXvZ2v4cFNW4AKyilkvbvXpxPB0ltAwJoubnkX5PtFN5wyhT9uKb2haV/AcVI5ysCAwEAAaNTMFEwHQYDVR0OBBYEFN0m1fduUI1T1TvEj7QwZMQ9mBnDMB8GA1UdIwQYMBaAFN0m1fduUI1T1TvEj7QwZMQ9mBnDMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBALLAhCBV2opInEo5U+JcpyycOI9qDbrx3EoVGxQblDwlehtZgpzAWn9fwF+55nPYwk6AeoY/Z1PK4NqjcBwU2bJZ5IF5U0LoVLXaHOyj0mNzN8WJ2myRuIQouQIcS37aWw32HAz83c5szd9u/Pqh95O+uX08yRjYfZep1Dp4XFuOa2Nm4uXHLN+VkQsAtYd/nCnV2/wB3oH6OkciOGgmIOp1yiSk81qgrAcKhfSBXnQK6fyeAMDjl4Zyktx1yZsqsSsOtTuKdDENpyC1KHtUF67WtozQHgdrHS+d8BUwZ/Vhx0xWZhm4PRp95atQcB4B6t130P4JLwuiSUpDrhFMC1k=',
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
