<?php

$metadata['https://test-academy.geant.org/moodle/auth/saml2/sp/metadata.php'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://test-academy.geant.org/moodle/auth/saml2/sp/metadata.php',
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
    'en' => 'https://test-academy.geant.org/moodle',
  ),
  'OrganizationURL' =>
  array (
    'en' => 'https://test-academy.geant.org/moodle',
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
      'Location' => 'https://test-academy.geant.org/moodle/auth/saml2/sp/saml2-acs.php/test-academy.geant.org',
      'index' => 0,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://test-academy.geant.org/moodle/auth/saml2/sp/saml1-acs.php/test-academy.geant.org',
      'index' => 1,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://test-academy.geant.org/moodle/auth/saml2/sp/saml2-acs.php/test-academy.geant.org',
      'index' => 2,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://test-academy.geant.org/moodle/auth/saml2/sp/saml1-acs.php/test-academy.geant.org',
      'index' => 3,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://test-academy.geant.org/moodle/auth/saml2/sp/saml2-logout.php/test-academy.geant.org',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID7jCCAtagAwIBAgIBADANBgkqhkiG9w0BAQsFADCBjzEPMA0GA1UEAwwGbW9vZGxlMQswCQYDVQQGEwJBVTEUMBIGA1UEBwwLbW9vZGxldmlsbGUxHTAbBgkqhkiG9w0BCQEWDmdsYWRAZ2VhbnQub3JnMRgwFgYDVQQKDA9Hw4lBTlQgZUFjYWRlbXkxDzANBgNVBAgMBm1vb2RsZTEPMA0GA1UECwwGbW9vZGxlMB4XDTIzMDIwMTE0MDkxNFoXDTMzMDEyOTE0MDkxNFowgY8xDzANBgNVBAMMBm1vb2RsZTELMAkGA1UEBhMCQVUxFDASBgNVBAcMC21vb2RsZXZpbGxlMR0wGwYJKoZIhvcNAQkBFg5nbGFkQGdlYW50Lm9yZzEYMBYGA1UECgwPR8OJQU5UIGVBY2FkZW15MQ8wDQYDVQQIDAZtb29kbGUxDzANBgNVBAsMBm1vb2RsZTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBANmXFcByUxfwlNpkg4I4DNqi29KFb/oF9bjm4UprhUtJfDjupK1MgUnvNsAkK0l617KD7z3tooaqACjRV+nAXBYDlionshSHvPP9teYZSCokHO/L01OIJCZSdhyvyiJURA9CkyTH42aBY1u7d8suOIFftvkdeY88+qn836tArXoPAZvB4XhSIBEGJHhAzb0VBwXKAyL4q1vBko2WBc8yR4bdC3GryTXL+DlWAN3nyY8JgQr/B0nTJn1v7O3dDrKA+qgqOpt4TDU1xIT3oXEy0dF45dzP8t7A/23vlPWVHC5BJA387fWburadKTqV3H5bLel1FQzRWbqA1xVF5MFD5wsCAwEAAaNTMFEwHQYDVR0OBBYEFCMDw1rCgzxPhbXE2dX2JzhvPIlWMB8GA1UdIwQYMBaAFCMDw1rCgzxPhbXE2dX2JzhvPIlWMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBAD07y/iWH1QIQBykQX7cmO744kFtDObW9MiEVWYLlRGu7c8+hQRSu0xXRP3lMy/wLsQF//0R9BMKiD2Q//I7csYifJNjFbkSm+Z1oSqSDkd5h0LLhKtEzVkgdkd0MrPpS9wOlaT67Jku05l3ky3UgPrTZy0S5G/kU2nSv63RNiJguJlSh6+tcZWRDTDGv3TrWH5EH/zdu3MuiCMMj8F3nwDmUAcCBYBW/wRXxXexusqG5VBH6an9k8DVCro8TlYdKcapt2C49KldQtxKaFE3mxdx8sCjO67L5EYHiqFovU5PGGOv1OeqiP2hWw1QytpBlyOnlgt1cI2wJUUf6jk+flA=',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID7jCCAtagAwIBAgIBADANBgkqhkiG9w0BAQsFADCBjzEPMA0GA1UEAwwGbW9vZGxlMQswCQYDVQQGEwJBVTEUMBIGA1UEBwwLbW9vZGxldmlsbGUxHTAbBgkqhkiG9w0BCQEWDmdsYWRAZ2VhbnQub3JnMRgwFgYDVQQKDA9Hw4lBTlQgZUFjYWRlbXkxDzANBgNVBAgMBm1vb2RsZTEPMA0GA1UECwwGbW9vZGxlMB4XDTIzMDIwMTE0MDkxNFoXDTMzMDEyOTE0MDkxNFowgY8xDzANBgNVBAMMBm1vb2RsZTELMAkGA1UEBhMCQVUxFDASBgNVBAcMC21vb2RsZXZpbGxlMR0wGwYJKoZIhvcNAQkBFg5nbGFkQGdlYW50Lm9yZzEYMBYGA1UECgwPR8OJQU5UIGVBY2FkZW15MQ8wDQYDVQQIDAZtb29kbGUxDzANBgNVBAsMBm1vb2RsZTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBANmXFcByUxfwlNpkg4I4DNqi29KFb/oF9bjm4UprhUtJfDjupK1MgUnvNsAkK0l617KD7z3tooaqACjRV+nAXBYDlionshSHvPP9teYZSCokHO/L01OIJCZSdhyvyiJURA9CkyTH42aBY1u7d8suOIFftvkdeY88+qn836tArXoPAZvB4XhSIBEGJHhAzb0VBwXKAyL4q1vBko2WBc8yR4bdC3GryTXL+DlWAN3nyY8JgQr/B0nTJn1v7O3dDrKA+qgqOpt4TDU1xIT3oXEy0dF45dzP8t7A/23vlPWVHC5BJA387fWburadKTqV3H5bLel1FQzRWbqA1xVF5MFD5wsCAwEAAaNTMFEwHQYDVR0OBBYEFCMDw1rCgzxPhbXE2dX2JzhvPIlWMB8GA1UdIwQYMBaAFCMDw1rCgzxPhbXE2dX2JzhvPIlWMA8GA1UdEwEB/wQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBAD07y/iWH1QIQBykQX7cmO744kFtDObW9MiEVWYLlRGu7c8+hQRSu0xXRP3lMy/wLsQF//0R9BMKiD2Q//I7csYifJNjFbkSm+Z1oSqSDkd5h0LLhKtEzVkgdkd0MrPpS9wOlaT67Jku05l3ky3UgPrTZy0S5G/kU2nSv63RNiJguJlSh6+tcZWRDTDGv3TrWH5EH/zdu3MuiCMMj8F3nwDmUAcCBYBW/wRXxXexusqG5VBH6an9k8DVCro8TlYdKcapt2C49KldQtxKaFE3mxdx8sCjO67L5EYHiqFovU5PGGOv1OeqiP2hWw1QytpBlyOnlgt1cI2wJUUf6jk+flA=',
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
