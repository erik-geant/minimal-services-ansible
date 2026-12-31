<?php
foreach(array("test-timemap", "uat-timemap", "timemap", "timemap.test-int", "timemap.uat-int", "timemap.int") as $timemaphostname) {
  $metadata["https://{$timemaphostname}.geant.org/shibboleth"] = array (
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'entityid' => "https://{$timemaphostname}.geant.org/shibboleth",
    'sign_in_url' => "https://{$timemaphostname}.geant.org/tm",
    'description' =>
    array (
        'en' => 'Latency-Jitter Weathermap.
Create and show latency-jitter weathermap of the
Géant backbone, with timeseries for each link.
Its intended audience : NREN operators needing the check for
time-sensitive issues when setting up and debugging real time
applications, like LoLa',
    ),
    'OrganizationName' =>
    array (
      'en' => 'WP6T1 GN4-3',
    ),
    'name' =>
    array (
      'en' => 'Timemap',
    ),
    'OrganizationDisplayName' =>
    array (
      'en' => 'WP6T1 GN4-3',
    ),
    'url' =>
    array (
      'en' => 'https://www.geant.org/Projects/GEANT_Project_GN4-3',
    ),
    'OrganizationURL' =>
    array (
      'en' => 'https://www.geant.org/Projects/GEANT_Project_GN4-3',
    ),
    'contacts' =>
    array (
      0 =>
      array (
        'contactType' => 'support',
        'givenName' => 'WP6T1',
        'surName' => 'GN4-3',
        'emailAddress' =>
        array (
          0 => 'gn4-3-wp6-t1-lola@lists.geant.org',
        ),
      ),
      1 =>
      array (
        'contactType' => 'technical',
        'givenName' => 'WP6T1',
        'surName' => 'GN4-3',
        'emailAddress' =>
        array (
          0 => 'gn4-3-wp6-t1-lola@lists.geant.org',
        ),
      ),
    ),

    // Bag of attributs
    // This should be standardised, and included from a template
   {{ saml_proxy_wayf_sp_snippet_1 }}
    'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
      60=> array(
        'class' => 'core:PHP',
        'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
      ),

      {% include 'metadata/grouper.php.j2' %},

      90 => array(
        'class' => 'core:AttributeLimit',
        'uid',
        'mail',
        'displayName',
        'schacHomeOrganization',
      ),  /* 'isMemberOf', */
      91 => array(
        'class' => 'core:AttributeMap',
          0 => 'name2oid',
        ),
    ),

    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' =>
    array (
      0 =>
      array (
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
        'Location' => "https://{$timemaphostname}.geant.org/Shibboleth.sso/SAML2/POST",
        'index' => 1,
      ),
      1 =>
      array (
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign',
        'Location' => "https://{$timemaphostname}.geant.org/Shibboleth.sso/SAML2/POST-SimpleSign",
        'index' => 2,
      ),
      2 =>
      array (
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
        'Location' => "https://{$timemaphostname}.geant.org/Shibboleth.sso/SAML2/Artifact",
        'index' => 3,
      ),
      3 =>
      array (
        'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:PAOS',
        'Location' => "https://{$timemaphostname}.geant.org/Shibboleth.sso/SAML2/ECP",
        'index' => 4,
      ),
    ),
    'SingleLogoutService' =>
    array (
    ),
    'attributes.NameFormat' => 'urn:oasis:names:tc:SAML:2.0:attrname-format:uri',
    'keys' =>
    array (
      0 =>
      array (
        'encryption' => true,
        'signing' => true,
        'type' => 'X509Certificate',
        'X509Certificate' => 'MIIEKzCCApOgAwIBAgIUTCMn5L/IRTn1YBoA3xUwv+UzS14wDQYJKoZIhvcNAQEL
BQAwHDEaMBgGA1UEAxMRdGltZW1hcC5nZWFudC5vcmcwHhcNMjAwOTA0MDg1NzIw
WhcNMzAwOTAyMDg1NzIwWjAcMRowGAYDVQQDExF0aW1lbWFwLmdlYW50Lm9yZzCC
AaIwDQYJKoZIhvcNAQEBBQADggGPADCCAYoCggGBALr7fHGqnl3MGS0JdaEBT6rB
pxPIQRr28Svx0R544zADViajnEjfGRweFW1oMwYMFi5POmqha8y2IuAQdvtwsfoE
jK7RKq0VYObzMFvuSmEmkWQiI9s4y8atYdTWCWiWkcdd2hhcqbpQDPPXoJm+8UL8
in1m786b1BWtemiwV1wro491PT1YqTv3McWfq6e1BLfqI8i+5YLxWNgEckEFUt4U
sPVz5JPfYvnpJM0t3DN+nbbwhzbxDJl6mhgobV4ulT2wClMCdzYm/I1BKQHQBWfA
4eVzphbdl4jKcL4aMBnWNH2kqxdjoDRszuRM0K0FkWOO/BBP4QmNb7YBR92SrJLw
DCHRnE6odo0XPGRXQOExtxjlJUIfoLSX34cCgAlioDU1cuXqQR8cv70eBKfxmHHW
acYwKwR0HCX3HVNW63UY5HZ+urPRFHKY0RlarGFtKH45atM8ND2WTJedl0QMag6n
3aNOAcDgG0HShrnNNEWr5LXXNrbXva8rGy5OGaaAXwIDAQABo2UwYzBCBgNVHREE
OzA5ghF0aW1lbWFwLmdlYW50Lm9yZ4YkaHR0cHM6Ly90aW1lbWFwLmdlYW50Lm9y
Zy9zaGliYm9sZXRoMB0GA1UdDgQWBBTa1dad8NBV4PBh6m7x9t3OwTUA/jANBgkq
hkiG9w0BAQsFAAOCAYEAhk6yM5RikEPNQvDAQOi+VgABA5vGOdE3GpgcBRI9RhYQ
Pa5gr6HivWJUuQo4OvKaHpBIgD3dEpYdGX5JKsawd+UAKgsPX7UkZf+vZAut90oK
ze0OEgCMKBxAPG/KgK7zJvpkMJ957Xpi7NdAVdXjCqe9Fkctn61LUJNqaCydzR6F
MkBuJc4Jcned+sPJGjtMqfqIVLLDNIWXfslaZfAKthmIVI5Et+vct2TKNyhl23sd
ZV35J875ESiVFkGoVdTonMP2ujy92k3lO8G30Azn07PvQSZP7FlH8aeTme2ikkC2
/dycTrVunZI6dJShvc0FEaLO00ZUScF+D4sL2GFVtZ9V7zR8hsHJ+o0DR4KieqSk
auYnwIZ/hI8oyovgrtE9b8yFSY4q9H7DwOODBAtuMGmyBLqTWHHlL1pUXBGLesPL
ukQ5bp0rhPbDSPjIvqM+h3zFHYDrlqRbr4Rnt4yVTxEWGWlND+AiXS4304fTRvZ2
tml4ZS70AF2frYOjlpoV',
      ),
    ),
    'RegistrationInfo' =>
    array (
      'registrationAuthority' => 'https://www.garr.it',
    ),
    'UIInfo' =>
    array (
      'DisplayName' =>
      array (
        'en' => 'Timemap',
      ),
      'Description' =>
      array (
        'en' => 'Latency-Jitter Weathermap',
      ),
      'InformationURL' =>
      array (
        'en' => "https://{$timemaphostname}.geant.org/",
      ),
      'PrivacyStatementURL' =>
      array (
      ),
    ),
  );
}
?>
