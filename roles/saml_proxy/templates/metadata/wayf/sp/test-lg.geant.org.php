<?php

$metadata['https://test-lg.geant.org/saml'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://test-lg.geant.org/saml',
  'sign_in_url' => 'https://test-lg.geant.org/authenticate',
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
        "class" => "core:PHP",
        "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    {% include 'metadata/grouper.php.j2' %},

    90 => array(
        "class" => "core:AttributeLimit",
        "uid",
        "mail",
        "givenName",
        "sn",
        "isMemberOf",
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
      'Location' => 'https://test-lg.geant.org/saml/SSO',
      'index' => 0,
      'isDefault' => true,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://test-lg.geant.org/saml/SSO',
      'index' => 1,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://test-lg.geant.org/saml/SingleLogout',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://test-lg.geant.org/saml/SingleLogout',
    ),
  ),
  'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDdzCCAl+gAwIBAgIECzjBmzANBgkqhkiG9w0BAQsFADBsMRAwDgYDVQQGEwdVbmtub3duMRAw
DgYDVQQIEwdVbmtub3duMRAwDgYDVQQHEwdVbmtub3duMRAwDgYDVQQKEwdVbmtub3duMRAwDgYD
VQQLEwdVbmtub3duMRAwDgYDVQQDEwdVbmtub3duMB4XDTE4MTAzMDE2MzQzMVoXDTQ2MDMxNzE2
MzQzMVowbDEQMA4GA1UEBhMHVW5rbm93bjEQMA4GA1UECBMHVW5rbm93bjEQMA4GA1UEBxMHVW5r
bm93bjEQMA4GA1UEChMHVW5rbm93bjEQMA4GA1UECxMHVW5rbm93bjEQMA4GA1UEAxMHVW5rbm93
bjCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAJclFvWVkzNczDYptwCcTaw574fD+kHO
AN3eWyPvpntCS1giQ9O2557x0LUsW2AYdhsLHJA1A3h33bR5oUBQ+sTWIzWTpxbDvSzA5wzJ327+
EgBAJWjCAV1Dl9ePCg0mu+Ul8vnFLiRto676t89CCkeI+N2fJORfWOxkSsIlGz8pEHMG1H/LLLLO
6VaDXuSjHNs/o8USMgo1QduBCEa8z4hwF3AMMGEcRUzTswrJ7ZeQDDPsx88ROPpRab1iXq5mgAFJ
J2SPCXQ1GaY0+JzMaelyaPEKbAe3bVDSvMkPr954wG0zyWb8lEYZNTUdBSmojn7OMMB7XV7sWjKb
5sNMrc0CAwEAAaMhMB8wHQYDVR0OBBYEFJ7pmZEOoKfIxCpFDJjq/LGxxlHiMA0GCSqGSIb3DQEB
CwUAA4IBAQB5m7okWKJi8IsGmzd+L4rzpgSgN2Ldz1n1JE4tMJhHJVjNMtfgebB3cVqVItLRsfYD
oIJCco1DSiIvF/F5wamPuc8dWmFUZk2dCTFSzSvGRrL9fdDy5RGsKl8kQYgf4SwH33D2zzhs299l
ezYMJGCxjdlwJ7530E/Exx7xOyXTrM2OYqOqFBl/EmXRd1chWSrmhIdiKnWzgLILenoCgnyGRptc
zlRDDTq4xeum4kFGP6CzZx2KWaf/9RCZc6gU7L8p+cIXislpKb5c4cqsjGFEWBj3A827JBd1XhyB
ELzz/SF2pu9oSRhdJSve4M/wZZOWqOgiCICVmj58y4nJaOF4',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDdzCCAl+gAwIBAgIECzjBmzANBgkqhkiG9w0BAQsFADBsMRAwDgYDVQQGEwdVbmtub3duMRAw
DgYDVQQIEwdVbmtub3duMRAwDgYDVQQHEwdVbmtub3duMRAwDgYDVQQKEwdVbmtub3duMRAwDgYD
VQQLEwdVbmtub3duMRAwDgYDVQQDEwdVbmtub3duMB4XDTE4MTAzMDE2MzQzMVoXDTQ2MDMxNzE2
MzQzMVowbDEQMA4GA1UEBhMHVW5rbm93bjEQMA4GA1UECBMHVW5rbm93bjEQMA4GA1UEBxMHVW5r
bm93bjEQMA4GA1UEChMHVW5rbm93bjEQMA4GA1UECxMHVW5rbm93bjEQMA4GA1UEAxMHVW5rbm93
bjCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAJclFvWVkzNczDYptwCcTaw574fD+kHO
AN3eWyPvpntCS1giQ9O2557x0LUsW2AYdhsLHJA1A3h33bR5oUBQ+sTWIzWTpxbDvSzA5wzJ327+
EgBAJWjCAV1Dl9ePCg0mu+Ul8vnFLiRto676t89CCkeI+N2fJORfWOxkSsIlGz8pEHMG1H/LLLLO
6VaDXuSjHNs/o8USMgo1QduBCEa8z4hwF3AMMGEcRUzTswrJ7ZeQDDPsx88ROPpRab1iXq5mgAFJ
J2SPCXQ1GaY0+JzMaelyaPEKbAe3bVDSvMkPr954wG0zyWb8lEYZNTUdBSmojn7OMMB7XV7sWjKb
5sNMrc0CAwEAAaMhMB8wHQYDVR0OBBYEFJ7pmZEOoKfIxCpFDJjq/LGxxlHiMA0GCSqGSIb3DQEB
CwUAA4IBAQB5m7okWKJi8IsGmzd+L4rzpgSgN2Ldz1n1JE4tMJhHJVjNMtfgebB3cVqVItLRsfYD
oIJCco1DSiIvF/F5wamPuc8dWmFUZk2dCTFSzSvGRrL9fdDy5RGsKl8kQYgf4SwH33D2zzhs299l
ezYMJGCxjdlwJ7530E/Exx7xOyXTrM2OYqOqFBl/EmXRd1chWSrmhIdiKnWzgLILenoCgnyGRptc
zlRDDTq4xeum4kFGP6CzZx2KWaf/9RCZc6gU7L8p+cIXislpKb5c4cqsjGFEWBj3A827JBd1XhyB
ELzz/SF2pu9oSRhdJSve4M/wZZOWqOgiCICVmj58y4nJaOF4',
    ),
  ),
  'validate.authnrequest' => true,
  'saml20.sign.assertion' => true,
);

?>
