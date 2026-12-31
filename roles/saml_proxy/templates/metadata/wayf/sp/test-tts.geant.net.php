<?php

// FIXME the hostname test-tts.geant.org does resolve but the TLS on this hosts
// isn't set up to work with that. So dante-test.managed-otrs.com is probably the
// Use this configuration for the service provider
$metadata['https://dante-test.managed-otrs.com/otrs/mellon/metadata'] = array (
  'filename' => basename(get_included_files()[count(get_included_files())-1]),
  'entityid' => 'https://dante-test.managed-otrs.com/otrs/mellon/metadata',
  'sign_in_url' => 'https://dante-test.managed-otrs.com/',
  'description' =>
  array (
    'en' => 'OTRS (test)',
  ),
  'OrganizationName' =>
  array (
    'en' => 'OTRS AG',
  ),
  'name' =>
  array (
    'en' => 'OTRS (test instance)',
  ),
  'url' =>
  array (
    'en' => 'https://dante-test.managed-otrs.com',
  ),

  'contacts' => [
    [
      'contactType' => 'technical',
      'emailAddress' => [
        'otrs-admin@tts.geant.net',
      ],
    ],
  ],

   {{ saml_proxy_wayf_sp_snippet_1 }}
  'authproc' => array(
{{ saml_proxy_wayf_smartattrs }}
    // Duplicate to other name
    60=> array(
      'class' => 'core:PHP',
      'code' => '$attributes["TAL_ID"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
    ),


    # Set default e-mail address to at least something that has the right syntax so that OTRS is happy ;-)
    61=> array(
      'class' => 'core:PHP',
      'code' => 'if($attributes["mail"][0] === "invalid_email_needs_updating") {
              $attributes["mail"][0] = "invalid_email@noreply.com";
            }',
    ),

    # Default customer ID for OTRS
    62 => array(
      'class' => 'core:AttributeAdd',
      '%replace',
      'otrs_customer_id' => array('default_customer'),
    ),

    # Truncate overly long attributes so upstream mod_auth_mellon won't choke
    70 => array(  'class' => 'geant:MellonTruncate'),



    90 => array(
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
      'Location' => 'https://dante-test.managed-otrs.com/mellon/postResponse',
      'index' => 0,
      'isDefault' => true,
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact',
      'Location' => 'https://dante-test.managed-otrs.com/mellon/artifactResponse',
      'index' => 1,
    ),
  ),
  'SingleLogoutService' =>
  array (
    0 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:SOAP',
      'Location' => 'https://dante-test.managed-otrs.com/otrs/mellon/logout',
    ),
    1 =>
    array (
      'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
      'Location' => 'https://dante-test.managed-otrs.com/otrs/mellon/logout',
    ),
  ),
  'NameIDFormat' => 'urn:oasis:names:tc:SAML:2.0:nameid-format:transient',
  'keys' =>
  array (
    0 =>
    array (
      'encryption' => false,
      'signing' => true,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIICyDCCAbACCQD7drl/hSbIlzANBgkqhkiG9w0BAQUFADAmMSQwIgYDVQQDDBtkYW50ZS10ZXN0Lm1hbmFnZWQtb3Rycy5jb20wHhcNMTQxMjExMTY1MDA2WhcNMjQxMjEwMTY1MDA2WjAmMSQwIgYDVQQDDBtkYW50ZS10ZXN0Lm1hbmFnZWQtb3Rycy5jb20wggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQC4hTKMCNaUObppCKQuv/ycGY3tYa3pOEJ37zf2AsPGplA46nGoR8OL6y8rcLQYXRCSAqIjYqOPaYSTe8akGBCFhZRamoLuDyzfWf16vZ+eP/L4krVXMUfy++jGaCsO20elA4vQGLdaLBRywRtnHa6Z3CwgBLa1+4kjG63ZurmeBIaDvUK18ZCrc58kbXQ0Av0QjTZpMY5Xyy76P+YR6r1yTgB5+bl5ykaSh7utzXwsJRWod73mcPLrFvz5fajVrC/Oc0vnm7YgvhlAVPLcmY3FYkVlGT0U7F9lrsIqnawLpNvBKnluVk3Gs4CodWbe6Jbwiiks9baTPtwnDG3KPn7xAgMBAAEwDQYJKoZIhvcNAQEFBQADggEBAHxHPsV4yEbLqZWLethCOxtmlsrnY6rjvp80SDTCY3Auq3qO2/3Pq57lPCLz8sZJ0AUXjqdo2OtO7PC/u3hM0GfG/2zqragxBG55mBx4ApQGUvjzRYFUoEscQCEIQpvc+2oWUil5+mG9aDLgtr7Y3nCwUId2vwDyP40/AMdcC1H0/IgeMj3rxoN+b8iQDdI50+85y1pduPPCYAVU3XkGTVfZQI5mnkc0/T62GWUwzFa6TKu+KBwae/mUwllYHl5wJU9B23M4ejgynk/x1kObyMJp/V28Yxg/HiLZWCxtb2/NHvfF/AAbxDRhqKFJitosDcjG4FdT27kfIzsvcy/jnnM=',
    ),
    1 =>
    array (
      'encryption' => true,
      'signing' => false,
      'type' => 'X509Certificate',
      'X509Certificate' => 'MIICyDCCAbACCQD7drl/hSbIlzANBgkqhkiG9w0BAQUFADAmMSQwIgYDVQQDDBtkYW50ZS10ZXN0Lm1hbmFnZWQtb3Rycy5jb20wHhcNMTQxMjExMTY1MDA2WhcNMjQxMjEwMTY1MDA2WjAmMSQwIgYDVQQDDBtkYW50ZS10ZXN0Lm1hbmFnZWQtb3Rycy5jb20wggEiMA0GCSqGSIb3DQEBAQUAA4IBDwAwggEKAoIBAQC4hTKMCNaUObppCKQuv/ycGY3tYa3pOEJ37zf2AsPGplA46nGoR8OL6y8rcLQYXRCSAqIjYqOPaYSTe8akGBCFhZRamoLuDyzfWf16vZ+eP/L4krVXMUfy++jGaCsO20elA4vQGLdaLBRywRtnHa6Z3CwgBLa1+4kjG63ZurmeBIaDvUK18ZCrc58kbXQ0Av0QjTZpMY5Xyy76P+YR6r1yTgB5+bl5ykaSh7utzXwsJRWod73mcPLrFvz5fajVrC/Oc0vnm7YgvhlAVPLcmY3FYkVlGT0U7F9lrsIqnawLpNvBKnluVk3Gs4CodWbe6Jbwiiks9baTPtwnDG3KPn7xAgMBAAEwDQYJKoZIhvcNAQEFBQADggEBAHxHPsV4yEbLqZWLethCOxtmlsrnY6rjvp80SDTCY3Auq3qO2/3Pq57lPCLz8sZJ0AUXjqdo2OtO7PC/u3hM0GfG/2zqragxBG55mBx4ApQGUvjzRYFUoEscQCEIQpvc+2oWUil5+mG9aDLgtr7Y3nCwUId2vwDyP40/AMdcC1H0/IgeMj3rxoN+b8iQDdI50+85y1pduPPCYAVU3XkGTVfZQI5mnkc0/T62GWUwzFa6TKu+KBwae/mUwllYHl5wJU9B23M4ejgynk/x1kObyMJp/V28Yxg/HiLZWCxtb2/NHvfF/AAbxDRhqKFJitosDcjG4FdT27kfIzsvcy/jnnM=',
    ),
  ),
  'validate.authnrequest' => true,
  'saml20.sign.assertion' => true,
);
