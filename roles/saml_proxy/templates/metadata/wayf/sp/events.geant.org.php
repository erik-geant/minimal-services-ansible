<?php

$metadata['https://events.geant.org/shibboleth'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://events.geant.org/shibboleth',
  'sign_in_url' => 'https://events.geant.org/login/',
  'name' => array(
    'en' => 'Events (production)',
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
      'Location' => 'https://events.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SAML/POST',
      'index' => 5,
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SAML/Artifact',
      'index' => 6,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://events.geant.org/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID7jCCAlagAwIBAgIJAOstzFtVnHRdMA0GCSqGSIb3DQEBCwUAMBgxFjAUBgNV
BAMTDXByb2QtZXZlbnRzMDEwHhcNMTkwNDA5MTU1NTI0WhcNMjkwNDA2MTU1NTI0
WjAYMRYwFAYDVQQDEw1wcm9kLWV2ZW50czAxMIIBojANBgkqhkiG9w0BAQEFAAOC
AY8AMIIBigKCAYEAxitNeJ3IC8bq3H03bn5BvDSG5t74EQ03K3rI79xvJoXLIZRG
lMc49vovsCkh+cgj/ICoJ4uyiZDXHYkD+nt/GCkYQFCXh19QPdZ1o/t731RhbMX1
yccXRceUUcZsH+X823npB/rCZCQfJOp+icxUbPEuiA3otxMY9nHqKM4pkmGa7NqS
oYRoSJkWNgMxqe8QbjWbovITzsBQhCDdIO74izrO/QkbZw9foEpb1mWwedU1DUam
VMbvLww779RbkhU2sFXAS4LPXa5qfoa2rqVUADH7fb4RJJ9X2V5zWSQypaTbF5iL
RZcBJotMBP9kak2lW3tjcIzc/Pk67phYGMEBc4IMk/PMWOCzH8j3k1ypJMalV1RT
MELIQfr3cpKzzL4CnZBlZDPKb+DvS6W4vlgllWm6hh6RWfyDwsCXH6YGvLUtOgRy
GHZ6Q5ZapKva5i75yigyGWztuPjc0tYAmQszNTipYDG7RNeMV1J4j4JBfNxpiBZO
fFM5536Va6Q3tF4TAgMBAAGjOzA5MBgGA1UdEQQRMA+CDXByb2QtZXZlbnRzMDEw
HQYDVR0OBBYEFKMI6em3FYdA3lVNbHfIf+IFPunbMA0GCSqGSIb3DQEBCwUAA4IB
gQB763yLgHFsyX66UuorT/fwcsYfKCMl/CwmuBeKz2Db16G7ML2a73EpVZ1HbjEF
6umoUn6Hb1gp9tdyCF9m+vSrIrLQx2I+pdMD8rl+lLYZ92EKeYeTn2tz92Fk/A91
fVi99Ee95PGPSfk9j3eco/vjTB+wOXo3t9GQPkLqfr0eBMFt0mt2G6QxsOKZfz5U
4QymJdqLIYVVMQ9c1fDKyCovnMt3TBl40APHVTpHssow6UoGbSZGDzbTq6DZRQvo
WQ+qh9hibXHMaZdgj9oi7BL8/4PR5NJKstSsC0Fnz7KnDJGp1rI8We9e73+spkDR
sl8pfRaNTedgZ++p/rppmuSISL7esAcam+qvYBTffpKkSAxcOKydl/bao87Bgacz
RuI9e3oXGiEYsu0Rqux4NVSvhQSlF9+yt2iJfamkRgEEkpOyrajmYpcSqu8KgpF+
3jciE/Jvjn9j2TpvSifRkeACJrvMSzJIEbMrt8aAOsgbZxULX8DV26C/iU0sXDhG
dcA=',
    ),
  1 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID7jCCAlagAwIBAgIJANzzbFtoow+AMA0GCSqGSIb3DQEBCwUAMBgxFjAUBgNV
BAMTDXByb2QtZXZlbnRzMDEwHhcNMTkwNDA5MTU1NTIzWhcNMjkwNDA2MTU1NTIz
WjAYMRYwFAYDVQQDEw1wcm9kLWV2ZW50czAxMIIBojANBgkqhkiG9w0BAQEFAAOC
AY8AMIIBigKCAYEA9pPhDwpQ3xMswYn+EumfKPIQpUvhoU+Cs6+FCX/bi8yV8Gks
oioN3/seLuTRbnZ+HiqBK59s4S559WH2efFKfUhONxRFFUubidf2UVBE2M1STt0j
z0wfq0xsNKY0XLbemzLv0p2XAwmiSi6MXkMtaFvOlbgh6pU46q4r9GXV8nXUqBvZ
UlBKUouJSo/FRPIqEkr87dBXQukrCjFM5S4p7vCjIiXo9qWXL541w+7k+BnTcXS8
dZJVjYAwecIlZnJn3Ix6jZgDoiMoeQtoiIPjrrTMW2h0gf/+3fVI3Of9Sx4Y26/H
WowwIImf+BWA99JRB0ppCWLJSwE3PQAbG++lEa5Mi7NIpZ9+8g7jIyQoYBwoN6LW
7Mcn4A5EtSIH5zZ4Aj44sIu5PHhPpuCx2NfmjdJGZOMqYqZgP6o2xl5pHQB94H5z
6toTV18+JJ74KEK22yr+qpQK37AcKnr0BaWkQdAJhMQzvw/W5dbzlSCwSY1ofaJm
FsaVLQQtndlSG8GdAgMBAAGjOzA5MBgGA1UdEQQRMA+CDXByb2QtZXZlbnRzMDEw
HQYDVR0OBBYEFA90d6Uw/yYl8rE/lkBfBhv35B55MA0GCSqGSIb3DQEBCwUAA4IB
gQCS3Ib50awRZtOC4/ipyi1AL0No4w0EqJf5hzYIZof4rL6+xjif5UvhZYSiCXg1
esyZr0Fw3FFn3QqImSLFfvhEvf5CuA6o8Av8OkT9J8mH5ZuEArInvkFgDvpharIF
l+Kvyx1xN/vuP9ws8WPMVXHaAIq3j0BRkJz7zCUNc3e9SDUHTh1w8SxYqCsHiebd
NA74xrYInK5ilaTNo18n+UdWaGgzcexDnKkQwTM6oGqKFLghSYD5/FuaF91NRUKV
DeC0a3b+nZtG9LsDn1mj+kxMZ1h7UsW9I70w+ebeFim7al3wOtJphRBRNIAx3eSG
DxCux7Efkf0OV8ElP2arfIl3N6oyNyXda4yDj33fN/JnwklMSNESVKGy172FZEJ9
o/I607HpBrQYy+qUTKy11gqgVNuFlI0fFwqnsvQRZUFQONDnodcr6rab0WA7wDCz
qSW7OdQowva+GlLHN+6mhPCWYvclIsKUyT+8RX+YlkezzRDX6GXN6Q+ivOaiQslY
kug=',
    ),

  ),
);
