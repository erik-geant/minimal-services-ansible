<?php

$metadata['https://uat-events.geant.org/shibboleth'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://uat-events.geant.org/shibboleth',
  'sign_in_url' => 'https://uat-events.geant.org/login/',
  'name' => array(
    'en' => 'Events (uat)',
  ),
  'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["TAL:federated_user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    90 => array(
      'class' => 'core:AttributeLimit',
      'TAL:federated_user_id', 'eduPersonEntitlement', 'mail', 'givenName', 'sn', 'eduPersonPrincipalName', 'eduPersonTargetedID', 'o', 'telephoneNumber',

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
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SAML/POST',
      'index' => 5,
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SAML/Artifact',
      'index' => 6,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://uat-events.geant.org/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID6zCCAlOgAwIBAgIJAJ/capQASp+bMA0GCSqGSIb3DQEBCwUAMBcxFTATBgNV
BAMTDHVhdC1ldmVudHMwMTAeFw0xOTAyMjYxMzI1MjlaFw0yOTAyMjMxMzI1Mjla
MBcxFTATBgNVBAMTDHVhdC1ldmVudHMwMTCCAaIwDQYJKoZIhvcNAQEBBQADggGP
ADCCAYoCggGBALi4vwRRUigw2hzMidopBWTnbpC5Qy0ioxeDNQoLxsM54VFlv/Et
q52LgduTaESrrXLyrAcM96peetMI+/3clEnjBXzTRbXUaTDkBzECWGp5KKmlO2tY
t4DEgVN5klvYNAZ8YlWjAV78eIa1MuO4mmXvFP4EZtuETDNJdSr85Z0TDHysa7Za
AuV9q+Fb1GPtvVW41NJDZDHezgAfPvdCpZd12EMKS10SjxH6/JOlBayIu8ap6xyk
/3wh2EJSKQWwMsdYVTA54hGnRymtLQQDXfCxjeHUfV0Ckj9Wh0pu1JCmhCAp+4Vn
MDeTvd1uC/cTr16s3OW0p9m4N44nGJA8tVUv0U+7nmXk7OccYQhs2YS0xCoh0H91
OyzQ2QvD/pzp3px/5AENqC+Ky3McgQUebA+rz1wTH9LUACYUoCyJdIi44eYXoyNj
sp7canQrWIEz7qmbYLSwLZNWqT6jl/Yx2OckrwYIhFFJvWSXz0GHFHhtO0Iu6ajA
d9eq9zcBa+D7vQIDAQABozowODAXBgNVHREEEDAOggx1YXQtZXZlbnRzMDEwHQYD
VR0OBBYEFHYfZpv9zUKorX3GezgqXFsfas3oMA0GCSqGSIb3DQEBCwUAA4IBgQBG
SgcskS4+wzeqXLyaaQ/cGBPCY8k205QWaAoWuCw+SpdDjWqJsQp7WtJEhDEAyypj
OeDEXxC5h3yowjgCQ0CarKqS8SpxzkmH8QG8AvbZaRNLCeGJfRD1XRr9kw9rpuqm
KotIOJAv2meBM0bYA5yZbNWaq9ySfLudpPfiiYLvk/nYi13q4cLdIdCnZJXpUi9k
Z80SASLLWMigi6ar1V0yqWLxtxztNp0oWTq1OevnEQTLZ1XHh/8b3v9IVlNsLY/G
KSDfN+gq4sAUJcqgOth/oFt2rwZXDru9xoPYGILkGLfm4xTRG8Wnzya2TBZ5lPK1
zmuDTZv0TGk7i5OZnAu4U1j9pvYyJhWHrQUMxL4W/LPt6Dph5i5upnqnrmxu17S9
YAJUw9QBzPCmItJgIWvjdbw4WX7Bb+JVBnyvN6ho/vDASWwg2JlD6LkI08VRGIAp
uzR5XHGA8VeHZcmGdKsXCFB+vkWqnR3xljHDOEcVu5t5BnATTQBGnwYXupAcX0k=',
    ),
    1 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID6zCCAlOgAwIBAgIJAJsIdxD21wzSMA0GCSqGSIb3DQEBCwUAMBcxFTATBgNV
BAMTDHVhdC1ldmVudHMwMTAeFw0xOTAyMjYxMzI1MjlaFw0yOTAyMjMxMzI1Mjla
MBcxFTATBgNVBAMTDHVhdC1ldmVudHMwMTCCAaIwDQYJKoZIhvcNAQEBBQADggGP
ADCCAYoCggGBAOjXVt8Bg+4o2isqpdC2LWplkCBpGwPear6+YqlexEhFsY+zTXZr
+MqFXyKTVs0tOVisCK0PhYvs1HPjOYTVS+T4AxdSgjuplyFrXKzWwgSgGI8tXhkY
dTPbsIOrOrIHfGB78ajwaD+50rHObomJSbOxmG5DpkIOf6yVsSeBsGGCTFN6LnEq
QgD3pTG8klBpqQ1ytFs6+1/E7oaRRWszBjSRQetfMRzq10BlsU/gFDWg+oJs2Mfg
xvOo0uDAktKQcfQLwo1l9f3B30bt/xtYuAn1/k19r7nR0Mp1AtyNP/vk/73VEmYA
uk71guWqKgbEGhSJVQK+d9bsdLaiUEstn4FRzs0Odf2gmo8ROZnjg57lJ4VTRJsp
aOX12j7gc20woUScgc+ENNBGPTCcTsc1B4uchHkrHbK3ATO3J8MKAlyt6l+XANBu
yBocd2hlqZyVBo4XP+EXry7mcHaQr0RQprrHTGWzUPwpHDC5Kkai459T7CJ3UTIo
JPIx0sDNJAsDmQIDAQABozowODAXBgNVHREEEDAOggx1YXQtZXZlbnRzMDEwHQYD
VR0OBBYEFAlOdrBuxW33S4IaA4JZLzZg+weSMA0GCSqGSIb3DQEBCwUAA4IBgQAL
f/Vj2n7WTwL8NmtFj8u6lgR8+Ihgg7iZ79Dp/VYenYezsO1NJMg51wvulax+5eRB
7PE//Ktu6RFbCY6BhJ9mxBkUzGp2mTJ2NdteWMPkiI3vL7SYfO8YYkDsE6hINU/i
qQZVM1W/F0GmxzM3KgqoU3+s7GKd6ysb3ao52ZOiY0xNmgQS1/DKG9l7YdXWUcZ8
Q9kB8zaW7KKALdVlCF9Mekg0WpJT0VM5jKhigAddwZvmKQfzdgn3LlxK997sUMYY
CYA9H9PVl8CjozlrEHabfPcydUvSaQJPdPDdtfiatUh+94gEPpLJ0dc1f1yvKPRA
/2ohZj8ZjPMZRRrWHQkwv6sOqRtCWhRN0uSbQoHnSJzHeJVsCVmeRtp6G+o1q1vM
5fmN8wR9Rb7MkyU5iIxLvP+f5w8jAdExQLPQ28Qrgu5truwJsv8sN97BMSMB1Yil
y9dxH7MdKeFUgXWGij3OhgoqmXNbNrLNQt0jyA+SyZYkibdvksW16OdA1cGVdyA=',
    ),
  ),
);
