<?php
$metadata['https://test-authzmanager.geant.org/shibboleth.sp'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://test-authzmanager.geant.org/shibboleth.sp',
  'sign_in_url' => 'https://test-authzmanager.geant.org/',
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["TAL:federated_user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    91 => array(
      'class' => 'core:AttributeMap',
        0 => 'name2oid',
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
      'Location' => 'https://test-authzmanager.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://test-authzmanager.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://test-authzmanager.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://test-authzmanager.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://test-authzmanager.geant.org/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://test-authzmanager.geant.org/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://test-authzmanager.geant.org/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://test-authzmanager.geant.org/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIESzCCArOgAwIBAgIJAKiJUFwY+nNeMA0GCSqGSIb3DQEBCwUAMCYxJDAiBgNV
BAMTG3Rlc3QtYXV0aHptYW5hZ2VyLmdlYW50Lm9yZzAeFw0xODExMjkxMTU0MDda
Fw0yODExMjYxMTU0MDdaMCYxJDAiBgNVBAMTG3Rlc3QtYXV0aHptYW5hZ2VyLmdl
YW50Lm9yZzCCAaIwDQYJKoZIhvcNAQEBBQADggGPADCCAYoCggGBALCULuWZGcZ6
3vGx8XrFyTi7cSXSHBTYteLy2uTq6Ap3sasbhOuoQIduC+CKuHG88rfhKCZ36yK8
abeBfITy3DJyM41rfywqAOsuRuGzbkMPmHdgaSTmcsUCOCuNQ41FIb+ggkR/NtLQ
Rw5TiJwidN6Hkp55vpnM7Tb68WMm3NXLTcS6UaGHfNYSaD6DH9e9gdqvdHcjp6PT
ejcrP4192j/Z8bVXTRAtvWT/ZWgkhPKHl0Arts/JOc5ooCstMOTQfl2eaLrS/swU
/DiTrTwRfZIXATzKTSE64PPJHlrGtGBjUNVtIIfJ4/0WEAoSj3Boj9aCMRR7AWSR
uAocF95uOYVOOp5q5dlChgkfEl9DYogTg1VeWaMCaXFIBRkMOwsxWWElLu88uZrq
uNFcyDEwzalcN0vmiqMOD9wm3NbPz8yQoYX+C3sDjtpinGhJF8Be8WGpmniIHLpM
VxrqS0aPdmwhC+rXuGAMTbM0MQ+PhlKh1Dbg17yX/+iPk0/mPB7/zwIDAQABo3ww
ejBZBgNVHREEUjBQght0ZXN0LWF1dGh6bWFuYWdlci5nZWFudC5vcmeGMWh0dHBz
Oi8vdGVzdC1hdXRoem1hbmFnZXIuZ2VhbnQub3JnL3NoaWJib2xldGguc3AwHQYD
VR0OBBYEFLsvGza0TYPTPFeORSKXpyQ64ASiMA0GCSqGSIb3DQEBCwUAA4IBgQCe
JVY/xxlBO0H48fyc6EXDBpAHxoft2fdvppVxDnOTNXkSdIQjySaJJ9ZmtJI6Wgyw
1CEdksStU39pYC7uV2w6/WWMZ+m2d1/o961YPR4Tjkv+GPIqcCgCaLXLMSLpsKBl
PznV6FXclj6zMl/wgr2GjVokLzLHQddflsvYjuwyTorYeTJ77xrIpAPgmPYL7CQY
9ME4cRkjJo28de5NjLYSiqcHPOfTOtopO+JmcZ7tYuhTrnoreXIdZ7iw2thD9XsM
vj/UQ4ou8z4e1ZMCx4GQAicRvGJp5M+hH8zq2dKeOaszL2JYGYgjpgpm0lCEA/m4
lcBl+IacYQskFrD/uP4sMlwTnYTnzWj03kv6mGwyxtBSHvwECmlhDlvKOKMRj/A1
b+ANZheWOCoTMIddrnjr7/A2pGBY1PunQZzzWDQb8/BwItiF17rJqDAT7P/+7uFs
pBWMSXSJh5vVRRhl0sL89XxS807HlJhVHf4PO4/pMulvIjCwh9vyB6TcDHG6yKs=
',
    ),
  ),
);
