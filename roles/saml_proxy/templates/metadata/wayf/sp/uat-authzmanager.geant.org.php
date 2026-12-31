<?php
$metadata['https://uat-authzmanager.geant.org/shibboleth.sp'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://uat-authzmanager.geant.org/shibboleth.sp',
  'sign_in_url' => 'https://uat-authzmanager.geant.org/registry/auth/login',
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
      'Location' => 'https://uat-authzmanager.geant.org/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://uat-authzmanager.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://uat-authzmanager.geant.org/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://uat-authzmanager.geant.org/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://uat-authzmanager.geant.org/Shibboleth.sso/SLO/SOAP',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://uat-authzmanager.geant.org/Shibboleth.sso/SLO/Redirect',
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://uat-authzmanager.geant.org/Shibboleth.sso/SLO/POST',
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://uat-authzmanager.geant.org/Shibboleth.sso/SLO/Artifact',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIERzCCAq+gAwIBAgIJAKOQiJuCXPhkMA0GCSqGSIb3DQEBCwUAMCUxIzAhBgNV
BAMTGnVhdC1hdXRoem1hbmFnZXIuZ2VhbnQub3JnMB4XDTE4MTEzMDEwNDk1NVoX
DTI4MTEyNzEwNDk1NVowJTEjMCEGA1UEAxMadWF0LWF1dGh6bWFuYWdlci5nZWFu
dC5vcmcwggGiMA0GCSqGSIb3DQEBAQUAA4IBjwAwggGKAoIBgQC32ePuJJO8uW5O
VhVeRDDMmabjR1uXqUou9JCKTFQvyl7qDyTxgV8E8fIcNum0qI+RM56LdOITG7ll
HZVFFLSlk1Fyef1C7g1b/oloW5wDAyLiw1T7umdkkEwDw8OqVzUlG+odtajTxuDC
9Oppb0SaJ7W+0w0mlrkojuOxTv/D6qpzWIw+fonuePn2yMLN1jEUoBSPAqSn6Czo
Ek1SnNH0KAKmrKuVHub8fJz8FQ27aZkxWWa7m5iyuQSVwtiM6nCK+AKTUHfXJVBv
FC3ubGMVA1+APTEcgGs2rdnnL7RQWTzCv051TA7eRdQbseC6n4s4wHNoYW3gidI2
82s2da+cK7Vy+CbQqFVI/aeBDVHU4ClnumMlDU8pFszap2yHH+pZkHYbCkwZpK1m
/1WSzHKo6A37+/EoWVTnelWvkHz2d9ntx2RMrm1Sm9MU+1rZUk8hRCWg1z0RTADk
Dprgly5gEnO0iDMsoXifIUOsAGNUpW8esxJ+SsvXTkeckKKtPo8CAwEAAaN6MHgw
VwYDVR0RBFAwToIadWF0LWF1dGh6bWFuYWdlci5nZWFudC5vcmeGMGh0dHBzOi8v
dWF0LWF1dGh6bWFuYWdlci5nZWFudC5vcmcvc2hpYmJvbGV0aC5zcDAdBgNVHQ4E
FgQUiRw40id/EO1yivLUZ4xCzs8ZpuQwDQYJKoZIhvcNAQELBQADggGBADNrqgUA
DSLwExoXcdguhh5i9iMI/sH8S+7XAIbdhmeH3gxivc8aWEdLSMELhw2mZAkZ6yUx
KQgarDl2pCj05MmfSogNziDu67Mn2bjJ6zC5kVifC4o4SaJEoHGOy4kqVKnR4ZbV
0hEcqbq71qadbMhpinH/U1r/fMxypWt/2OwOCIdQcl+JVblcCW6XVFVFw7QLc4bd
8QPe3tEH9MKpIrNqYp+OkmJSR59QlImJcCfcwKMgokyR/URd1PZMhVeccgcKNTMm
xGQ39XAwcVoUUXGo9JriZgyQAGaILrmMgRnD6NCobbyV8bR6ujJIijaXu9ZyRGC9
S7BFC4TU5fufIX2LXH7Eg72szkdnfAMgYDC4dLB+edsuJ1L3StHVGtrRwvDfPu6t
+QQ1xGDhcXtTDrlRC4qhr5ciX9PTM4Rhuxk34ATAZBUa1xVBVd0TEobNPa2uuAbl
UB4Hxt9XC+wOi5GoCwq/cLuqT2lVrB7ftbGsLp3hEOXbO9D7XKwAerHHmg==
',
    ),
  ),
);
