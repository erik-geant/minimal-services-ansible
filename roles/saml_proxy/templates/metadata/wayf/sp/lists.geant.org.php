<?php
foreach(array(
  'lists.geant.org',
  'lists.glif.is',
  'lists.nrenum.net',
  'lists.refeds.org',
  'lists.wise-community.org',
  'lists.eduroam.org',
  'lists.up2university.eu',
  'lists.fim4r.org',
  'lists.edumeet.org',
  'lists.submerse.eu',
  'lists.inacademia.org',
) as $vhost) {
$metadata['https://'.$vhost.''] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://'.$vhost,
  'sign_in_url' => "https://$vhost/sympa/sso_login/geant-sp-proxy/init",

  'name' => array(
    'en' => 'GÉANT list server (Sympa/RENATER)',
  ),

   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    // Duplicate to other name
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["TAL:federated_user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    // Deny users without proper e-mail address.
    // Sympa seems to allow the default string 'invalid_email_needs_updating', and since this is the actual identifier,
    // people without e-mail will all share the same account ;-)
    70 => array(
      'class' => 'core:PHP',
      'code'  =>   'if ($attributes["mail"][0] == "invalid_email_needs_updating") {
      throw new Exception("No e-mail address sent by the IdP, but this service does need one.");}',
    ),


    91 => array(
      'class' => 'core:AttributeMap',
      0 => 'name2urn',
    ),
  ),

  'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',

  'contacts' =>
  array (
  ),
  'metadata-set' => 'shib13-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://'.$vhost.'/Shibboleth.sso/SAML2/POST',
      'index' => 1,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
      'Location' => 'https://'.$vhost.'/Shibboleth.sso/SAML2/POST-SimpleSign',
      'index' => 2,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://'.$vhost.'/Shibboleth.sso/SAML2/Artifact',
      'index' => 3,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
      'Location' => 'https://'.$vhost.'/Shibboleth.sso/SAML2/ECP',
      'index' => 4,
    ),
    4 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://'.$vhost.'/Shibboleth.sso/SAML/POST',
      'index' => 5,
    ),
    5 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://'.$vhost.'/Shibboleth.sso/SAML/Artifact',
      'index' => 6,
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => true,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDCTCCAfGgAwIBAgIJAKXf1V/KCXwLMA0GCSqGSIb3DQEBBQUAMCExHzAdBgNV
BAMTFnRlc3QtbGlzdHMwMS5nZWFudC5uZXQwHhcNMTUwNDAxMTM1MTQ1WhcNMjUw
MzI5MTM1MTQ1WjAhMR8wHQYDVQQDExZ0ZXN0LWxpc3RzMDEuZ2VhbnQubmV0MIIB
IjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA7XdG9N0LSlfi87WDu0/fctSU
h65Rm9tm+JzQxuK9NyfQeXKhBaQMK+uelrk66mgjxAiuuYDGkJ1Ity99SVYCjFsF
ZCUk2QV68KDewsX8dQhS4mgx7YzQS0j7mKQ4gligmoYiZ8RmA01aOKgG3t0Pbfty
hHYrNx72tgoONyuvGNXaDpJe7bvb3flEiPe6zBqcCxarYvviiPrUuGFN01BLiuJ/
rOkeimuvS6uDgPcJjPHYIY08GOypiFBVPKD9BFzNMYNzLubKQhZlYxQ2DwZr9A6B
4PgK/hr0KFtMv8dwQFiJeZlNkL1M0uCLZvwYdp7R1LcmhYtLfBw9LPyYavAwAwID
AQABo0QwQjAhBgNVHREEGjAYghZ0ZXN0LWxpc3RzMDEuZ2VhbnQubmV0MB0GA1Ud
DgQWBBQQF9uaxqwZHMPdBAUqwbbJKZ+azjANBgkqhkiG9w0BAQUFAAOCAQEA26hO
SxEnEo0+dGefyelpepLK88yLUTCqLKkf/ueh/bRYTxYnvhuXnKG8SEnj31hsBlrg
0rRBJk1dcEonIjxAx/SU6pwfJ5meocEUmr8JhTrC3GfJD+N2fSifaKmFXJ+eDG4H
LtwhiMq61U4VkTW/vMIHNHoKm9gkDxStp1ci6MFdLtUaIiffYBOPtuqRwDz2IErX
bkeBfYrxyNLXpg3EbMJ5c7lQ7UJxEcUk7RyqX7whVwIEChIlnSb1i1GSdw+eZafE
cFHyCkGxqfrSPB381C4XX43hNs4gH/w0gXZ9k9bopeuBQc5lJG+isAotHjHQwQ5r
lLRJvk9cfZmZAyHc8w==
',
    ),
  ),
);

}

?>
