<?php

$metadata['https://authzmanager.geant.org/shibboleth.sp'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'sign_in_url' => 'https://authzmanager.geant.org/registry/auth/login',
  'entityid' => 'https://authzmanager.geant.org/shibboleth.sp',
  'name' => array(
    'en' => 'GÉANT Authorisation Manager (new production instance with ".sp" entityID',
  ),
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
      'Location' => 'https://authzmanager.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://authzmanager.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://authzmanager.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://authzmanager.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://authzmanager.geant.org/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://authzmanager.geant.org/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://authzmanager.geant.org/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://authzmanager.geant.org/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIENzCCAp+gAwIBAgIJAMULuoImZrDeMA0GCSqGSIb3DQEBCwUAMCExHzAdBgNV
BAMTFmF1dGh6bWFuYWdlci5nZWFudC5vcmcwHhcNMTgxMTMwMTEwMDUyWhcNMjgx
MTI3MTEwMDUyWjAhMR8wHQYDVQQDExZhdXRoem1hbmFnZXIuZ2VhbnQub3JnMIIB
ojANBgkqhkiG9w0BAQEFAAOCAY8AMIIBigKCAYEAy5XvI/Rq/KPhljtWyHc760Yo
A/0YbqAPd+7tAa3duP8rkdiKc7BMod5POArxMasb4kqQ/u4Lj1GXBhIvahVuJbpO
ge1VPuudlAQlkrD1zEkNEreqc6F7L3EHo6Tr57N+FSsQmOd8W4oqskwmPu4PWkJN
4YlSt1H02OVsOnKeNJ0UIDWZ25Qig73a5DLK27A5sjkFh57DCl/VTd8anqesKhie
ES7o/uE+5WqXVQ//OLTA1rtkzB6hNc1UI13B3lF3qApDxhzV4+OuC5+iiAF+NSwy
NmsRtInNVNHYbio0zvHcQRdM1iYKQANs6+lU+cZz0ewMoePs+TGN7BCUe36/aiY7
/UiYdlTn9nAX0ACkR/ZiFTWRgtQFDyztdSU+FYx/GduLmNIUhlfDxJV63nvP1wiz
xtenwONdaDU9DV13MLOlnG9n/4ORNH0TG+QayaPLmVQfLp7BAmmURbShCf4+KYYX
FD7uHRV0xBWUIXb+Hm5fowL81P+xMVe3oyrzYtjFAgMBAAGjcjBwME8GA1UdEQRI
MEaCFmF1dGh6bWFuYWdlci5nZWFudC5vcmeGLGh0dHBzOi8vYXV0aHptYW5hZ2Vy
LmdlYW50Lm9yZy9zaGliYm9sZXRoLnNwMB0GA1UdDgQWBBRPkQbWoQDZ9sb9KWYB
bpTH6CtwYDANBgkqhkiG9w0BAQsFAAOCAYEAvOulvBH1KNyeshvbjUGS+O0UGSbX
KnXyBqdutTbr3wPuE1gNSz7+2TPLross3uThhZSQmwuaa5Y7xor+kDM2r4JzjxI/
BKoneD2UdF2YIn9baFB0GmGW5rDKeO8uXiPhhoQbHCAgWJZbsmYujfUEVhvxQj5O
GHkrbB9EqMvHm1poqZh3vfbQuJa0pmHcX+EcmU9+efO3xhMRIOW5cWYR89DfXHzW
pIugkUKrkhqBPIL9lbskYSyjXTcDCD0uVwTdQeYpQgwj+iTlOMYgYni2eA0YyKfw
IiC+1ziuGKdgF8fRub6Y8hYgV146Reu05Rma3jxeuDpQRmut5OX5gzqJEn8SDmxz
p+EBcLRNqNPTZcsgKSBevU3+VaoCpGMvvlwEVd/gLuxYnwABg16NSM4VQJzrWj5m
7nQyXGht1SzAK9cvdKOuf5VrjNZZzS+Ld5Szk6yn1u9QTO5/tvgiUup/gybWAV93
qb9u9IBezt6BmIg3NBpcFaUaqvJqmSL7xyaF
',
    ),
  ),
);
