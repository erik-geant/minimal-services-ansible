<?php
foreach(array(
  'fod.geant.net',
  'uat-fod01.geant.net',
) as $vhost) {
  $metadata["https://$vhost/shibboleth"] = array (
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    "entityid" => "https://$vhost/shibboleth",
    "sign_in_url" => "https://$vhost/login",
    "name" => array(
      "en" => "Firewall-on-Demand (production)",
    ),
   {{ saml_proxy_wayf_sp_snippet_1 }}
    "authproc" => array(
{{ saml_proxy_wayf_smartattrs }}
      # Remove when new FOD is in production
      60=> array(
        "class" => "core:PHP",
        "code" => '$attributes["TAL:federated_user_id"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
      ),

      61=> array(
        "class" => "core:PHP",
        "code" => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
      ),

      90 => array(
        "class" => "core:AttributeLimit",
        "TAL:federated_user_id", # remove when new FOD is in production
        "uid",
        "eduPersonEntitlement",
        "mail",
        "givenName",
        "sn",
        "eduPersonPrincipalName", # remove when new FOD is in production
        "eduPersonTargetedID",

      ),

      91 => array(
        "class" => "core:AttributeMap",
        0 => "name2oid",
      ),

    ),

    "attributes.NameFormat" => "urn:oasis:names:tc:SAML:2.0:attrname-format:uri",
    "contacts" =>
    array (
    ),
    "metadata-set" => "saml20-sp-remote",
    "AssertionConsumerService" =>
    array (
      0 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST",
        "Location" => "https://$vhost/Shibboleth.sso/SAML2/POST",
        "index" => 1,
      ),
      1 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST-SimpleSign",
        "Location" => "https://$vhost/Shibboleth.sso/SAML2/POST-SimpleSign",
        "index" => 2,
      ),
      2 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact",
        "Location" => "https://$vhost/Shibboleth.sso/SAML2/Artifact",
        "index" => 3,
      ),
      3 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:PAOS",
        "Location" => "https://$vhost/Shibboleth.sso/SAML2/ECP",
        "index" => 4,
      ),
      4 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:1.0:profiles:browser-post",
        "Location" => "https://$vhost/Shibboleth.sso/SAML/POST",
        "index" => 5,
      ),
      5 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:1.0:profiles:artifact-01",
        "Location" => "https://$vhost/Shibboleth.sso/SAML/Artifact",
        "index" => 6,
      ),
    ),
    "SingleLogoutService" =>
    array (
      0 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:SOAP",
        "Location" => "https://$vhost/Shibboleth.sso/SLO/SOAP",
      ),
      1 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect",
        "Location" => "https://$vhost/Shibboleth.sso/SLO/Redirect",
      ),
      2 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST",
        "Location" => "https://$vhost/Shibboleth.sso/SLO/POST",
      ),
      3 =>
      array (
        "Binding" => "urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Artifact",
        "Location" => "https://$vhost/Shibboleth.sso/SLO/Artifact",
      ),
    ),
    "keys" =>
    array (
      0 =>
      array (
        "encryption" => true,
        "signing" => true,
        "type" => "X509Certificate",
        "X509Certificate" => "MIIC/TCCAeWgAwIBAgIJAIUT+jwVYRg8MA0GCSqGSIb3DQEBBQUAMB0xGzAZBgNV
BAMTEnByb2QtZm9kLmdlYW50Lm5ldDAeFw0xNTA3MzAxMzIxMzVaFw0yNTA3Mjcx
MzIxMzVaMB0xGzAZBgNVBAMTEnByb2QtZm9kLmdlYW50Lm5ldDCCASIwDQYJKoZI
hvcNAQEBBQADggEPADCCAQoCggEBAL9Bf4NBzxInsY+7a0Pw7cnfv7pFYnuVzrNv
VI4f0FNbnj+Kbuv3Nw9ZABbI91WhbjVpbE869vmmoIkoPJvOa5r7tT9ltLEF+4kj
GdSRwxTNwirZKOjWTAW89urGu+9wYtg8A5TMfhWx0YvUpZw7KyS3DlhtvfoFEj4B
7LevF1+rXHknnyWZFd632x3EF3DSzDiqWH09HgtDUi8QuK6h/jleFjbZ+jDc+6gV
+SVcwj5BC0nhkdrpxWcc5nJ75INsDD6flcvcYdimqBZBzRkBst8r+hiyyU7VXSZ0
RRAY+3bhpxVbjtyjcGVeQHoxnrpo6t4m9lqkmFmiJNpuKPrNOtsCAwEAAaNAMD4w
HQYDVR0RBBYwFIIScHJvZC1mb2QuZ2VhbnQubmV0MB0GA1UdDgQWBBQAN3Y20+38
vduLC6pmxbc3Me9p7DANBgkqhkiG9w0BAQUFAAOCAQEAu/XVWl0Fy2XEh1o973UN
abW3kuDLHBLJTcxiG9sAKXmhx+lv2tswZEUw5uTE7MWfykzyWV+o7Yvv+WwQ+jRi
ivvBRHeOZaEWJBFNZS0fyr5eRaHuqKtSlJXNb4BkfFyu54tfkAtE5NV+YoiZ6atI
OGu4Bu5aMRz6c4khBq3NodnyRlJ/IKXxoq8XCcXcZFTZDtfgDhildCmzgi1xXdth
5X4+8Fp+3l2q47pybjAxgc8Fy6rhMd2UjH6c5tdPFt3V2nmoohp0B03DYlOD36cK
xhG8zPzWDyg33sKXyYCpcwsnqENWpQ9tvha8VFkas4JtQpCqFznCcd3b7Kp86Q7S
rQ==
",
    ),
  ),
);
}
