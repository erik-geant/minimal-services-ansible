<?php
$metadata['https://bitbucket.software.geant.org/plugins/servlet/samlsso'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'sign_in_url' => 'https://bitbucket.software.geant.org/plugins/servlet/samlsso?tracker=IJU65&idp=1&redirectTo=%2F',
  'entityid' => 'https://bitbucket.software.geant.org/plugins/servlet/samlsso',

   {{ saml_proxy_wayf_sp_snippet_1 }}
  "authproc" => array(
{{ saml_proxy_wayf_smartattrs }}

    60=> array(
      "class" => "core:PHP",
      "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),

    {% include 'metadata/grouper.php.j2' %},

    90 => array(
      "class" => "core:AttributeLimit",
      "uid",
      "displayName",
      "mail",
      "isMemberOf",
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
      'Location' => 'https://bitbucket.software.geant.org/plugins/servlet/samlsso',
      'index' => 0,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://bitbucket.software.geant.org/plugins/servlet/samlsso',
      'index' => 1,
    ),
  ),
  'SingleLogoutService' =>
  array (
  ),
  'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified',
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIIDIDCCAgigAwIBAgIGAW5AmA5HMA0GCSqGSIb3DQEBCwUAMFExTzBNBgNVBAMMRlNBTUwgU2lu
Z2xlU2lnbk9uIGNlcnRpZmljYXRlIGZvciBodHRwczovL2JpdGJ1Y2tldC5zb2Z0d2FyZS5nZWFu
dC5vcmcwHhcNMTkxMTA2MTIwMjE3WhcNMjkxMTA2MTIwMjE3WjBRMU8wTQYDVQQDDEZTQU1MIFNp
bmdsZVNpZ25PbiBjZXJ0aWZpY2F0ZSBmb3IgaHR0cHM6Ly9iaXRidWNrZXQuc29mdHdhcmUuZ2Vh
bnQub3JnMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAmgjjgVe5CLlAmnRQtk2awYs1
1xcsN1EaKic3EvUfPgy41yRp41MukS2nOMJ4aYGwjkob2RvY7K3BCYt/vw2GhBrUDyClj8KQ/5cW
eoBIoiQ9r9gfLlAyx8LRrPcN2QiWR4LanjHyx20H5J9Quck6/TmhCsLOo2xeEzJ9zZdqvjaRMEzW
my1kZH9Ce2FGKUQ13RIbaCgj00TEd1NQ+67IbwuPXM6dGatFvGjHsjrUO//v0590au/yCv5Cvrwj
7S5p3g/ngO0b+6iBkuGTHCxj1flirWPcNeZxZovCxsdEAxKhQpPglUsFwRhtdIAAwH6kZ9J1YtxS
8KNjqQZD36LzqwIDAQABMA0GCSqGSIb3DQEBCwUAA4IBAQBqb/i+nKStN114a5bfdASWPX1WHbf1
Th03WRSwMn5AMWezFQBRIBI+mw4p5gJzFxJFKAf/W56nLgVUbELowNXNGb2ubmoMNJrZzn6w/Nsf
8i3VZkBKc9TpeaKci1iAhLyKvJv3qBika+5R4eTA+igsXu8Ujf2ulW770v20cS2WQeMO2GUqtGn6
2xQ0hoQZrTY0hPC7OccymPQRXaXOJB/uxuaRXpUH6duL77XFQA32431eBmV22zxIbx5CMalTJ1YO
N47w+j53a7reJU779xxGRN61FHwf7+OLdoxTMffW7lNMAKrZzAtOiRLgNdRfn082Gr9L3WvnG6Aw
7NBb//wt',
    ),
  ),
  'saml20.sign.assertion' => true,
);

?>
