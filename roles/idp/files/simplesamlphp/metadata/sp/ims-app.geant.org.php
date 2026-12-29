<?php
$metadata["https://ims-app.geant.org/sp"] = array (
  'entityid' => "https://ims-app.geant.org/sp",
  'authproc' => array(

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
                in_array("https://ims-app.geant.org/sp", $combo["sps"])) {
                  return true;
              }
          }
          ;',
          'authproc' => [
              [
                  'class' => 'core:PHP',
                  'code' => '\SimpleSAML\Logger::info("Skipping SFO (Single Factor Only) for user " .
                      $attributes["sAMAccountName"][0] . " that accessed SP https://ims-app.geant.org/sp");'
              ],
          ],
          // For all other users, trigger SFO
          'elseAuthproc' => [
              $sfo_step2,
          ]
      ],

      85 => array(
          'class' => 'core:AttributeLimit',
          'uid',
          'displayName',
          'mail',
          'isMemberOf',
      ),
  ),
  'description' =>
  array (
    'nl' => 'VC4 BV',
  ),
  'OrganizationName' =>
  array (
    'nl' => 'VC4 BV',
  ),
  'name' =>
  array (
    'nl' => 'VC4',
  ),
  'OrganizationDisplayName' =>
  array (
    'nl' => 'VC4',
  ),
  'url' =>
  array (
    'nl' => 'https://www.vc4.com/',
  ),
  'OrganizationURL' =>
  array (
    'nl' => 'https://www.vc4.com/',
  ),
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => "https://ims-app.geant.org/Saml2/Acs",
      'index' => 0,
      'isDefault' => true,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => "https://ims-app.geant.org/Saml2/Acs",
      'index' => 1,
      'isDefault' => false,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => "https://ims-app.geant.org/Saml2/Logout",
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIE7zCCAtegAwIBAgIJAOgp/sD23YKAMA0GCSqGSIb3DQEBCwUAMA4xDDAKBgNVBAMMA1ZDNDAeFw0yMDA1MDQxMzQzMTBaFw00MDAxMjAxMzQzMTBaMA4xDDAKBgNVBAMMA1ZDNDCCAiIwDQYJKoZIhvcNAQEBBQADggIPADCCAgoCggIBAMk1ujSbYh4gKHE9cCeBr4FbK3Tc4vbDQix3q8x94Tg/554++3S7SM0EGQArQzddMNrDXi/ZdoJD82ZHRzmrZHEL3A54RzbOVVWxaGtSKkawMi4pyMLEbyISNS+SrayfiyStmWvNc5rt0ElL6tnP2Dk8ULtpLUpzWUWxUzSEk28wcxUbvQmfUMDD2OUnYFBZWjK458tTRduWimwAXSHvJObcfPbjC+rof8RpnnhJBOfNwr55DTcSy5c+ZAja1ya12rZPfES92SMqiRgdc5pVTgk/Tw3a7ckMVyD9OLJwM5doN7F4b14NuJDtEilbQ7n/e74oTGUmnUOtCmCDDOA1NOlImu0E9CSewjtPK4bMY8HjvhJ7bsCoYfQ+g7cxtAyBhdFfPH7KNBJr555E3gGz2kuTjRRmsTIZU4TO0sVQRT2AlVDp3Ro320aCGJCvG+uYPXRMy3dRhicebgRcrb3oiA4eapFmRhsD7Dmybb6eaXQPnC3OPiPkmztLSYTRAYdlaL2F3ci6tFvKiehsAhRhmeU3bF0BEhOvX9ZQMu8H4oeyjJUnqMjAVdhf1f/eVTNcWjdDmcmxN3l0sq9WkJwifHDb8ZrQsF9a8Ov38K17H75JjQ6DxiIcesPQMV9bHyWADIw01SL159BWPha1XkCnAblQawnIEpgmVs6NfJUV4LrtAgMBAAGjUDBOMB0GA1UdDgQWBBSzDwwJsoKxc9tVpRhaU3KKaxwIhjAfBgNVHSMEGDAWgBSzDwwJsoKxc9tVpRhaU3KKaxwIhjAMBgNVHRMEBTADAQH/MA0GCSqGSIb3DQEBCwUAA4ICAQAYNON6qAj5wt3IMMbItJyl9oSlsKFVA86s4UzW7aFMH2Hy2lIOl0R878KCXO0/YZdRLs1mpIxAaA6piWThbIXXykCzILQvLO3PrFt7PUZfqf91goOsZJYJK2watkVlWoriX6WLmkAfrC+T/5RTrNOX8/qmvCKEPMg5MUGoZfI0f+3Vp98Nr4+zDy9519WXKXX9PBUHF54WlOXyoitWESyFHUNV/d0H28/4FqkE/a1ponLMx+hIx5l0b/GiPdDE57GzvvzqwJxkEOXaKo1i3Yzv+HrijaS3tIGiAWEHaE89Bl/+2Wo9rxu4byVon6iJgZqoVp/o922g+L0UsTah9oMeeu0WcnGzwpA1zNBmr4Kb7947fOpRTP/hWghYRAGWdNSBM7uNdB4krXByRIJnSuiiKGVU0RodBAE56AVJRGavZhhhNxVC8LCuPtL2dqcteMpWArSYq88yfC+BNdvA8pSq5vV1U+em5AYrMlWeeo206sdGlLC+DaYJbXT7Kb+bPrffUiKI0pjN3HPhB4aKFcDetj3O3guRnKcapJDwc0jclPtqMcFzrbiY7eo2wfS13uFNSlHuEaLCyH2MQrojE0D7SPwXNXl7MHBFfp/vaK+9Ln8kQ+tTzcCNqQcMsmCstX75IECwW7S4NiTZpf24kVEz/4gF8k9g4WVftm4krWLajw==',
    ),
  ),
  'validate.authnrequest' => true,
  'saml20.sign.assertion' => true,
);
?>
