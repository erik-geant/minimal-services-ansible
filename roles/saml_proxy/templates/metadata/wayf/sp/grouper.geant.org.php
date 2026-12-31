<?php
$metadata['https://grouper.geant.org/shibboleth.sp'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://grouper.geant.org/shibboleth.sp',
  'sign_in_url' => 'https://grouper.geant.org/grouper',
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["TAL:federated_user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),
    90 => array(
      'class' => 'core:AttributeLimit',
      'TAL:federated_user_id',
      'eduPersonEntitlement',
      'mail',
      'givenName',
      'sn',
      'eduPersonPrincipalName',
      'eduPersonTargetedID',
      'o',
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
      'Location' => 'https://grouper.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://grouper.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://grouper.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://grouper.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://grouper.geant.org/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://grouper.geant.org/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://grouper.geant.org/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://grouper.geant.org/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIEIzCCAougAwIBAgIJANeYGzjALEHlMA0GCSqGSIb3DQEBCwUAMBwxGjAYBgNV
BAMTEWdyb3VwZXIuZ2VhbnQub3JnMB4XDTE4MTIwNDA4MTYzNFoXDTI4MTIwMTA4
MTYzNFowHDEaMBgGA1UEAxMRZ3JvdXBlci5nZWFudC5vcmcwggGiMA0GCSqGSIb3
DQEBAQUAA4IBjwAwggGKAoIBgQDm1vKXXfgNALMpLKL6PEqUq310n0cF47eAvlE+
MDjAxtcMEjyczylup+NXpU0ZrtUJXLOQLx86hFXn8yW8NIWfp9SwznIhAfgd5YS2
F6KKFAg8EFL+eoOMK6MWk/OBDoKs2W+A6NKtTN9/eE2ZP44eiDY3XjWP6YBEZm37
WPRCg5A6qVHAGoAYiHAPWr9oDcP5j/DjEM/i/G1guEBhmARFGfxCzEhT4Wpv6yRf
dq4qThzJoUKznR+yTkkDptLHX0sOdeiYKJ2ogVEuhahKXWdH9yzr1zfJ/t2wf2u3
YzBtulIJvZ3J7LAjMS6MnBKbXQZ/SLgQfhY53oV4COkPZDk/jhuBi5Cm4eVWVj9m
pamJHlHyfkehSY7YvgRQsyHYChytUIm1iCRbDpP14tx3eA0yYnrFjR72TbLEOO08
laJWLA0g/fpCO3bnUauwsRNhsJkewh6wI0vrHwBwdhWQIr4Q/B8rsSGqobfb1HJp
vPKg7EpK4roG3hUXAsVDMuLrGJsCAwEAAaNoMGYwRQYDVR0RBD4wPIIRZ3JvdXBl
ci5nZWFudC5vcmeGJ2h0dHBzOi8vZ3JvdXBlci5nZWFudC5vcmcvc2hpYmJvbGV0
aC5zcDAdBgNVHQ4EFgQU4bAW7p+SWb1BQdTtZGQIJJ52dxcwDQYJKoZIhvcNAQEL
BQADggGBAN7+svmB2rgE837UYWz+4QW3dRSSSMy13YgcNUo4MRa2Ww95fmafG+J3
B1CiwxrecJjGWRpl8lbAAoZ+3WkxLNo+pTgUP2vhCV3DpWyFbImPOYUBp4xxNjg9
HIGyf7Yxl8eICaUJvnfwxmGCx2uuHfWmrdKouyqz1H7uKa9YgtcgsaMiSpB2Fvxe
YGxw87WTySQzIX9mVv0n1ukr63+btsLB6w1Y6t6pab4wmHxeY/QuVBIYSYr0Ag3Q
je7x46dd6DTCo95sRYf2f/YMD4wIi5GyA1ul5BjRWB7grfUU76S/m0gH8q+B83xO
cTW8SwQU8mmulQYk27Du/e80iEx2bz8k9u4SmRM6tRm/XfDA3sBvcaDoOUL9pKej
gMZrjNYUDu0hxUndj/w0QO0cxeAx2ray0xSTpC6hagrsekKsGQ/ylC++8ENtR76w
GeVBQ9OL/5RUCM5UHNGkb25DdZU9NnHXg7YWnFgBtTM2BUCw6afogLQZ40rRwYIt
/hFVX7uwbw==
',
    ),
  ),
);
