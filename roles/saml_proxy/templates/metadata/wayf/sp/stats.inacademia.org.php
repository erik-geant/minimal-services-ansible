<?php
$metadata['https://stats.inacademia.org/simplesaml/module.php/saml/sp/metadata.php/default-sp'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://stats.inacademia.org/simplesaml/module.php/saml/sp/metadata.php/default-sp',
  'sign_in_url' => 'https://stats.inacademia.org/stats/',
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
      'isMemberOf',
    ),
    91 => array(
      'class' => 'core:AttributeMap',
        0 => 'name2oid',
      ),
  ),
  'contacts' =>
  array (
    0 =>
    array (
      'contactType' => 'support',
      'givenName' => 'InAcademia',
      'surName' => 'Support',
      'emailAddress' =>
      array (
        0 => 'mailto:support@inacademia.org',
      ),
    ),
    1 =>
    array (
      'contactType' => 'technical',
      'givenName' => 'InAcademia Technical Support',
      'emailAddress' =>
      array (
        0 => 'mailto:tech@inacademia.org',
      ),
    ),
  ),
  'metadata-set' => 'saml20-sp-remote',
  'AssertionConsumerService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
      'Location' => 'https://stats.inacademia.org/simplesaml/module.php/saml/sp/saml2-acs.php/default-sp',
      'index' => 0,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:browser-post',
      'Location' => 'https://stats.inacademia.org/simplesaml/module.php/saml/sp/saml1-acs.php/default-sp',
      'index' => 1,
    ),
    2 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://stats.inacademia.org/simplesaml/module.php/saml/sp/saml2-acs.php/default-sp',
      'index' => 2,
    ),
    3 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:1.0:profiles:artifact-01',
      'Location' => 'https://stats.inacademia.org/simplesaml/module.php/saml/sp/saml1-acs.php/default-sp/artifact',
      'index' => 3,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://stats.inacademia.org/simplesaml/module.php/saml/sp/saml2-logout.php/default-sp',
    ),
  ),
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID9zCCAt+gAwIBAgIJAJaFV40ZWU9XMA0GCSqGSIb3DQEBCwUAMIGRMQswCQYDVQQGEwJTRTETMBEGA1UECAwKU29tZS1TdGF0ZTESMBAGA1UEBwwJU3RvY2tob2xtMRMwEQYDVQQKDApJbkFjYWRlbWlhMR0wGwYDVQQDDBRzdGF0cy5pbmFjYWRlbWlhLm9yZzElMCMGCSqGSIb3DQEJARYWc3VwcG9ydEBpbmFjYWRlbWlhLm9yZzAeFw0xOTA5MjgxMzA1MzNaFw0yOTA5MjUxMzA1MzNaMIGRMQswCQYDVQQGEwJTRTETMBEGA1UECAwKU29tZS1TdGF0ZTESMBAGA1UEBwwJU3RvY2tob2xtMRMwEQYDVQQKDApJbkFjYWRlbWlhMR0wGwYDVQQDDBRzdGF0cy5pbmFjYWRlbWlhLm9yZzElMCMGCSqGSIb3DQEJARYWc3VwcG9ydEBpbmFjYWRlbWlhLm9yZzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAL6lTNVNJ8FF5/4NR93E8xSPtKWF5mNMnxIBkukS0elZOhRWzR2FetfHG/9vovbwfCKLn0+pSs/o3Gj9nceVbCbZN5oA7WyI02BOVTf2GVcQ5HADBPdPJWsduatmYxxTb5MOTgld1f9gjGxO4s6yhO7RWXfE/NVNLJWR0wEQp8xnTVRarrgDJFRMJqQ+8Ezkr2oHpjUAPoZSmLKm7t7/QR/ekHsfLZr0lWmi4TaIps3SspyNo9ty4s6AZFX7BvzQ4PRByqxZTYXwrzuT41dN3D2gXSG0oRJB9YrrTy8dWBZXADNKhtpSkZiril3g0j7lCiZ+yIkiVkzZ9ew7j11vV38CAwEAAaNQME4wHQYDVR0OBBYEFCEQEeVdAf9/CEIiq0Tl6wwrNlAUMB8GA1UdIwQYMBaAFCEQEeVdAf9/CEIiq0Tl6wwrNlAUMAwGA1UdEwQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBAI3BIeABs8IIWBkI3uevKVc2zsScAmJgwq89k6iApTAvt233a7u9X7V8jXJ3dmXWxWm18J7HxIqK9r/s+TXF9rCTsjUptycIKzlLqBDkHKDIebNFPSoFLcIE3yy6d5OVdnwzZRXywi2cbwpWZy5ap+nFH0ObhN1WpH3zCK38ylJmQ2DQ/n2oim8B43dxHtQ9pjy71jHEcK5qeKee2mCUx+sVtnJmae66QLGg4FBhOb39/AvRd+/lH5Y1Fs8D2ukxNhvl2MyifIRu68GM0SOyp+DiktlBJ+lgVtIJU9Fckd7YH9BhDlRvhJ0blNuZgaqTZMTBds8isVTOLLhB8N11v8I=',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIID9zCCAt+gAwIBAgIJAJaFV40ZWU9XMA0GCSqGSIb3DQEBCwUAMIGRMQswCQYDVQQGEwJTRTETMBEGA1UECAwKU29tZS1TdGF0ZTESMBAGA1UEBwwJU3RvY2tob2xtMRMwEQYDVQQKDApJbkFjYWRlbWlhMR0wGwYDVQQDDBRzdGF0cy5pbmFjYWRlbWlhLm9yZzElMCMGCSqGSIb3DQEJARYWc3VwcG9ydEBpbmFjYWRlbWlhLm9yZzAeFw0xOTA5MjgxMzA1MzNaFw0yOTA5MjUxMzA1MzNaMIGRMQswCQYDVQQGEwJTRTETMBEGA1UECAwKU29tZS1TdGF0ZTESMBAGA1UEBwwJU3RvY2tob2xtMRMwEQYDVQQKDApJbkFjYWRlbWlhMR0wGwYDVQQDDBRzdGF0cy5pbmFjYWRlbWlhLm9yZzElMCMGCSqGSIb3DQEJARYWc3VwcG9ydEBpbmFjYWRlbWlhLm9yZzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAL6lTNVNJ8FF5/4NR93E8xSPtKWF5mNMnxIBkukS0elZOhRWzR2FetfHG/9vovbwfCKLn0+pSs/o3Gj9nceVbCbZN5oA7WyI02BOVTf2GVcQ5HADBPdPJWsduatmYxxTb5MOTgld1f9gjGxO4s6yhO7RWXfE/NVNLJWR0wEQp8xnTVRarrgDJFRMJqQ+8Ezkr2oHpjUAPoZSmLKm7t7/QR/ekHsfLZr0lWmi4TaIps3SspyNo9ty4s6AZFX7BvzQ4PRByqxZTYXwrzuT41dN3D2gXSG0oRJB9YrrTy8dWBZXADNKhtpSkZiril3g0j7lCiZ+yIkiVkzZ9ew7j11vV38CAwEAAaNQME4wHQYDVR0OBBYEFCEQEeVdAf9/CEIiq0Tl6wwrNlAUMB8GA1UdIwQYMBaAFCEQEeVdAf9/CEIiq0Tl6wwrNlAUMAwGA1UdEwQFMAMBAf8wDQYJKoZIhvcNAQELBQADggEBAI3BIeABs8IIWBkI3uevKVc2zsScAmJgwq89k6iApTAvt233a7u9X7V8jXJ3dmXWxWm18J7HxIqK9r/s+TXF9rCTsjUptycIKzlLqBDkHKDIebNFPSoFLcIE3yy6d5OVdnwzZRXywi2cbwpWZy5ap+nFH0ObhN1WpH3zCK38ylJmQ2DQ/n2oim8B43dxHtQ9pjy71jHEcK5qeKee2mCUx+sVtnJmae66QLGg4FBhOb39/AvRd+/lH5Y1Fs8D2ukxNhvl2MyifIRu68GM0SOyp+DiktlBJ+lgVtIJU9Fckd7YH9BhDlRvhJ0blNuZgaqTZMTBds8isVTOLLhB8N11v8I=',
    ),
  ),
  'UIInfo' =>
  array (
    'DisplayName' =>
    array (
      'en' => 'InAcademia stats portal',
    ),
    'Description' =>
    array (
      'en' => 'The stats portal for InAcademia',
    ),
    'InformationURL' =>
    array (
      'en' => 'https://inacademia.org',
    ),
    'PrivacyStatementURL' =>
    array (
      'en' => 'https://inacademia.org/privacy-and-data-protection/',
    ),
    'Keywords' =>
    array (
      'en' =>
      array (
        0 => 'inacademia',
        1 => 'affiliation validation',
      ),
    ),
    'Logo' =>
    array (
      0 =>
      array (
        'url' => 'https://inacademia.org/wp-content/uploads/2017/02/inacademia_logo.jpg',
        'height' => 72,
        'width' => 280,
        'lang' => 'en',
      ),
    ),
  ),
  'name' =>
  array (
    'en' => 'InAcademia stats portal',
  ),
);
