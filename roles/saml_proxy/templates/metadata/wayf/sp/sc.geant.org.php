<?php
$metadata['sc.geant.org'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'sc.geant.org',
  'sign_in_url' => 'https://sc.geant.org/ui/',
  'name' => 'GÉANT Software Catalogue',
  'url' => 'https://sc.geant.org',
  'description' => 'Software catalogue, set-up in 20xx and maintained by the Poznan Supercomputing and Networking Center (PSNC). Intended for all GÉANT developers.',

  'contacts' => [
    [
      'contactType' => 'technical',
      'emailAddress' => [
        'psnc@software.geant.org',
      ],
    ],
    [
      'contactType' => 'support',
      'emailAddress' => [
        'psnc@software.geant.org',
      ],
    ],
  ],
  // Private attributes for internal use
  'status' => 'test',
  'monitoring' => true,
  'public' => true,



  // Bag of attributs
  // This should be standardised, and included from a template
   {{ saml_proxy_wayf_sp_snippet_1 }}
  "authproc" => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
      "class" => "core:PHP",
      "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),
    65=> array(
      'class' => 'core:PHP',
      # Undo the default o attribute from SmartAttrs, and remove it
      'code' => '
        if (in_array("No organisation", $attributes["o"])) {
          unset($attributes["o"]);
        }
      ',
    ),

    {% include 'metadata/grouper.php.j2' %},


    90 => array(
      "class" => "core:AttributeLimit",
      "uid",
      "mail",
      "displayName",
      "o"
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
      'Location' => 'https://sc.geant.org/mellon/postResponse',
      'index' => 0,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://sc.geant.org/mellon/logout',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIICqjCCAZICCQCfqok8Je3qtDANBgkqhkiG9w0BAQsFADAXMRUwEwYDVQQDDAxz
Yy5nZWFudC5vcmcwHhcNMTgxMDA5MDkyODM0WhcNMjgxMDA4MDkyODM0WjAXMRUw
EwYDVQQDDAxzYy5nZWFudC5vcmcwggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEK
AoIBAQDNwovnCyR0onU5191chwwY+HorznZAlluysktNCkZTlscOV1zj1bDBAdvA
F29kLuLSRHu8qHLrOIqTGXqmdlbx1/WnSYUuE+UVV1RRtmohgnUQbM/9SV2QIwGl
WdduPfHJrGguYtGWpvF+gqmHUF1zFool3NAtceJxMEcmjGrnRa9PdNArw+dYBjWi
LahxpRdXtU0hEINdYBDKIKJBMhE/JtdRnlVEk6DVIrSADF2q4yGsiYXkKNBbcARY
Xu+t6Kf3X1N73b8s7B/Zlwe1uDxTxZg3wElyqkwP0OGd3OoBhDjDlVB9+2brAwE9
Dru3ZS4zbQZuvuPv2Twp76NykvlFAgMBAAEwDQYJKoZIhvcNAQELBQADggEBADGN
/42LrcItoXLMNcVyCs6azLbGQ0iEyeeFuATU4LWEus+cCgFP3drzgeKiWiTOagrE
hWIMScYsqJGoSpWTU5cjjb9mcMwMRaLZ/upGN/xIzjuBZMp4+pJpnWqXVhKXll8V
GspAQQZ5///ynkmolIJfkRy4XHQ46V4V3MEVesiSuc9cKd7wp0zzP7S70sagOrJ3
2s6VbNN9s16bTtrfAYFknw5q5aKUnNBzeXIPDeTWVeFap9BwgLlCOn1UU1zLC1Hy
uGMwXKZGnlNJfXlF40s7VFLYtwoTT8wykhSbmmbFL4ETRyygCMI7RownAFnA+Rz6
f7HWVDCFFnz/rVOtC90=',
    ),
  ),
);
