<?php

$metadata['https://tts.geant.net/otrs/'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://tts.geant.net/otrs/',
  'sign_in_url' => 'https://tts.geant.net/external',
  'name' => array(
    'en' => 'TTS.geant.net (GÉANT Operation Centre trouble tickets system - OTRS)',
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
      'Location' => 'https://tts.geant.net/mellon/postResponse',
      'index' => 0,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://tts.geant.net/mellon/logout',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIICrDCCAZQCCQDvuGcxh+feUjANBgkqhkiG9w0BAQUFADAYMRYwFAYDVQQDDA10
dHMuZ2VhbnQubmV0MB4XDTE1MDEwODExMzQwMloXDTI1MDEwNzExMzQwMlowGDEW
MBQGA1UEAwwNdHRzLmdlYW50Lm5ldDCCASIwDQYJKoZIhvcNAQEBBQADggEPADCC
AQoCggEBALmIBnadcdWGm8ZXw4/rCQR1Li3yddqB7PRI5vWU37CS+/1bvXmiLZRP
E6jqHcafdtuCiDVAp3hxDpmiy+0h5xzb0pwlqnOP6UIolCddz3oDnBR5q8Vj+A1O
axb+2Mo8EnwZuEE/62Vv6xXvkHJG/o75SUC6Rjk+Hb8aPE20Y7Wm+rgkslo6UyDn
yT8iboiRs/FPUiZzu1TeFxBbrKMdFuZKpHlvvH2tix/aJj1Ifjp7knv/YeDiuw7j
m6HHzLIhJK+MYVRZEu/NVloxO18dzEJr8O4hkTnufyKFrD+SKq+1f8X6EIaAbX6s
f07pzUrw0h4KCoA5Noy0OB/GfQ2LmaUCAwEAATANBgkqhkiG9w0BAQUFAAOCAQEA
hX00Vu7xoS0cmLkAItdp257dnxrPbsqBxMLVsWDvB2btzaTtkVA/ueybrNxHxvCL
IpwByt81JEiGVOxt8boXDx7lSv6UHRBKMN9Rb7LCuLHocuHpVBOV08x61krc+Mn+
Qe6Lm/dvh+QTweunYJX1MHFfwM4RwjT5PbLkS086BJD5V7HhzfcOvlOFQyDiIFHS
k2vxD0lw4MsJPPQh4gnWc0+su3uQKuqF1d6u7/0Al/vp9gl28nxQONAaHYsuAW7u
c7r2SP291bCtCJbi+6qdufYPB1hS+i3CQ4Jd4LO7ZFR70OklWog4WRnY5QGKHH6H
/z6aR3ym/xXsFD3UCD1NMw==',
    ),
  ),
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    // Duplicate to other name
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["TAL_ID"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),


    # Set default e-mail address to at least something that has the right syntax so that OTRS is happy ;-)
    61=> array(
      'class' => 'core:PHP',
      'code' => 'if($attributes["mail"][0] === "invalid_email_needs_updating") {
              $attributes["mail"][0] = "invalid_email@noreply.com";
            }',
    ),

    # Default customer ID for OTRS
    62 => array(
      'class' => 'core:AttributeAdd',
      '%replace',
      'otrs_customer_id' => array('default_customer'),
    ),

    # Truncate overly long attributes so upstream mod_auth_mellon won't choke
    70 => array(  'class' => 'geant:MellonTruncate'),



    90 => array(
      'class' => 'core:AttributeMap',
        0 => 'name2oid',
    ),

  ),
);


?>
