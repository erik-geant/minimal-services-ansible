<?php
$metadata['https://test-academy-01.geant.org/auth/saml2/sp/metadata.php'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://test-academy-01.geant.org/auth/saml2/sp/metadata.php',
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
    'en' => 'https://test-academy-01.geant.org',
  ),
  'OrganizationURL' =>
  array (
    'en' => 'https://test-academy-01.geant.org',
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
      'Location' => 'https://test-academy-01.geant.org/auth/saml2/sp/saml2-acs.php/test-academy-01.geant.org',
      'index' => 0,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://test-academy-01.geant.org/auth/saml2/sp/saml1-acs.php/test-academy-01.geant.org',
      'index' => 1,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://test-academy-01.geant.org/auth/saml2/sp/saml2-acs.php/test-academy-01.geant.org',
      'index' => 2,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://test-academy-01.geant.org/auth/saml2/sp/saml1-acs.php/test-academy-01.geant.org',
      'index' => 3,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://test-academy-01.geant.org/auth/saml2/sp/saml2-logout.php/test-academy-01.geant.org',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEFzCCAv+gAwIBAgIBADANBgkqhkiG9w0BAQsFADCBpTEdMBsGA1UEAwwUdWF0LW1vb2RsZS5nZWFudC5vcmcxCzAJBgNVBAYTAk5MMRswGQYJKoZIhvcNAQkBFgxpdEBnZWFudC5vcmcxEjAQBgNVBAcMCUFtc3RlcmRhbTEhMB8GA1UECgwYR8OJQU5UIGVBY2FkZW15IFVBVCBzaXRlMRYwFAYDVQQIDA1Ob29yZC1Ib2xsYW5kMQswCQYDVQQLDAJJVDAeFw0yMjAzMjQxNTUwMzNaFw0zMjAzMjExNTUwMzNaMIGlMR0wGwYDVQQDDBR1YXQtbW9vZGxlLmdlYW50Lm9yZzELMAkGA1UEBhMCTkwxGzAZBgkqhkiG9w0BCQEWDGl0QGdlYW50Lm9yZzESMBAGA1UEBwwJQW1zdGVyZGFtMSEwHwYDVQQKDBhHw4lBTlQgZUFjYWRlbXkgVUFUIHNpdGUxFjAUBgNVBAgMDU5vb3JkLUhvbGxhbmQxCzAJBgNVBAsMAklUMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAsIQtGHaVkOcfGNq5bKlyjkofCF9GtJTp3GZAMyakorFsWOtUTLM5FLPs/eSNerWnycHkP/wzHTzzTDcpWTWf8XsntV+HRNkWojg++/p8GEPebzZNk2+VXznptKACxa5+fs61MRuBN3/u+adAdOjdz9wUpJq9GRY6YMmXjwCbsPwPXRfEV4FX70rspWD05lmjlpiKK/hE+sn9nF2HGFFghg2IfIziyohd0pmR1WUr7I8Q8FtJWOAWRoW4W1RPD09H68fIIwCdM0UTEGQcz3PKgznX4WFx0bAOz4Wxq+kKljLdGA0+DLeodOAXbqGm9xQtw4gfJcJRNn5G9IAyudiYqwIDAQABo1AwTjAdBgNVHQ4EFgQUl5wq/IiORv+8AuG8TpdvXiVRA+EwHwYDVR0jBBgwFoAUl5wq/IiORv+8AuG8TpdvXiVRA+EwDAYDVR0TBAUwAwEB/zANBgkqhkiG9w0BAQsFAAOCAQEAi/j1kBeeNzAj+ZC03SvAEsuoPQn/PfTvg8vEmE1fJdTsf9JvNahqPMOkGisngfqn7d+5PPuiQnX0F9UaSxmym+eKF9y84G1ryeS+gjXBTvYMHxAf8ulD519PSPO5mzuj5vyiKN2GewCR2Vj9Wj6sBRF9XWn29U9paROzcUy3ScFSPPccaMf9hORgl48TOQBOtJNXZepPWm2oWTQFJM9shZzr6Rloz2dHTCr+BHjQG0GtmgFKspBkzQTk6z7Fv1eylZVHsOf6uV7in6TfqB6bQk/g4PloP6x/NQjIbMwaUxk7JFBzZSaFKICESJrFTGKXYPe/bzhpb94v9XEiL+PMiQ==',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEFzCCAv+gAwIBAgIBADANBgkqhkiG9w0BAQsFADCBpTEdMBsGA1UEAwwUdWF0LW1vb2RsZS5nZWFudC5vcmcxCzAJBgNVBAYTAk5MMRswGQYJKoZIhvcNAQkBFgxpdEBnZWFudC5vcmcxEjAQBgNVBAcMCUFtc3RlcmRhbTEhMB8GA1UECgwYR8OJQU5UIGVBY2FkZW15IFVBVCBzaXRlMRYwFAYDVQQIDA1Ob29yZC1Ib2xsYW5kMQswCQYDVQQLDAJJVDAeFw0yMjAzMjQxNTUwMzNaFw0zMjAzMjExNTUwMzNaMIGlMR0wGwYDVQQDDBR1YXQtbW9vZGxlLmdlYW50Lm9yZzELMAkGA1UEBhMCTkwxGzAZBgkqhkiG9w0BCQEWDGl0QGdlYW50Lm9yZzESMBAGA1UEBwwJQW1zdGVyZGFtMSEwHwYDVQQKDBhHw4lBTlQgZUFjYWRlbXkgVUFUIHNpdGUxFjAUBgNVBAgMDU5vb3JkLUhvbGxhbmQxCzAJBgNVBAsMAklUMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAsIQtGHaVkOcfGNq5bKlyjkofCF9GtJTp3GZAMyakorFsWOtUTLM5FLPs/eSNerWnycHkP/wzHTzzTDcpWTWf8XsntV+HRNkWojg++/p8GEPebzZNk2+VXznptKACxa5+fs61MRuBN3/u+adAdOjdz9wUpJq9GRY6YMmXjwCbsPwPXRfEV4FX70rspWD05lmjlpiKK/hE+sn9nF2HGFFghg2IfIziyohd0pmR1WUr7I8Q8FtJWOAWRoW4W1RPD09H68fIIwCdM0UTEGQcz3PKgznX4WFx0bAOz4Wxq+kKljLdGA0+DLeodOAXbqGm9xQtw4gfJcJRNn5G9IAyudiYqwIDAQABo1AwTjAdBgNVHQ4EFgQUl5wq/IiORv+8AuG8TpdvXiVRA+EwHwYDVR0jBBgwFoAUl5wq/IiORv+8AuG8TpdvXiVRA+EwDAYDVR0TBAUwAwEB/zANBgkqhkiG9w0BAQsFAAOCAQEAi/j1kBeeNzAj+ZC03SvAEsuoPQn/PfTvg8vEmE1fJdTsf9JvNahqPMOkGisngfqn7d+5PPuiQnX0F9UaSxmym+eKF9y84G1ryeS+gjXBTvYMHxAf8ulD519PSPO5mzuj5vyiKN2GewCR2Vj9Wj6sBRF9XWn29U9paROzcUy3ScFSPPccaMf9hORgl48TOQBOtJNXZepPWm2oWTQFJM9shZzr6Rloz2dHTCr+BHjQG0GtmgFKspBkzQTk6z7Fv1eylZVHsOf6uV7in6TfqB6bQk/g4PloP6x/NQjIbMwaUxk7JFBzZSaFKICESJrFTGKXYPe/bzhpb94v9XEiL+PMiQ==',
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
