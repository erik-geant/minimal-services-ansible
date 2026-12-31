<?php
// New Service Provider request details:
// =====================================

// # Organization

// Organization Name: GEANT
// Organization Website URL: https://geant.org

// # Service

// Service Name: Software Catalogue DEMO
// Service Website: https://scdemo.software.geant.org
// Service Logo: https://scdemo.software.geant.org/img/favicon.ico
// Service Description: The GÉANT Software Catalogue (GSC) is a production-grade service
// providing unified view on software teams and projects in GÉANT. The tools collects
// automatically relevant information from different data sources with software artefacts
// such as source code repositories (BitBucket, GitHub), issue tracking systems (Jira) or
// quality inspection tools (SonarQube).

// # Contacts

// Admin: sc@lists.geant.org
// Security: sc@lists.geant.org
// Technical: sc@lists.geant.org

// # Policies

// Link Privacy Notice: https://scdemo.software.geant.org/privacy-notice.html
// Link Acceptable Usage Policy / Terms of Use:
// https://scdemo.software.geant.org/privacy-notice.html
// Compliance with Sirtfi: No
// Research and Scholarship Service: No
// Compliance with Geant Code of Conduct: Yes

// # SAML2

// SAML2 Metadata Link: https://scdemo.software.geant.org/mellon/metadata

$metadata['https://scdemo.software.geant.org/sp'] = [
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'entityid' => 'https://scdemo.software.geant.org/sp',
    'sign_in_url' => 'https://scdemo.software.geant.org/ui/',
    'contacts' => [],
    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://scdemo.software.geant.org/mellon/postResponse',
            'index' => 0,
        ],
    ],
    'SingleLogoutService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://scdemo.software.geant.org/mellon/logout',
        ],
    ],
    'keys' => [
        [
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIICxDCCAawCCQCrCPt2NHGC0TANBgkqhkiG9w0BAQsFADAkMSIwIAYDVQQDDBlzY2RlbW8uc29mdHdhcmUuZ2VhbnQub3JnMB4XDTIyMDQwNTA3MDkwMloXDTMyMDQwNDA3MDkwMlowJDEiMCAGA1UEAwwZc2NkZW1vLnNvZnR3YXJlLmdlYW50Lm9yZzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBALst80pVBn53bBTbQsR2mA7ANf69/RTKdo0WGvrtS7mUC8B1n/Mg6lavruQkgWDUq4yoD32K3PylmzQmqSkNUFf6g/uOfhzSbOQl2mV/83LLW9+HzRAinW8ATdXsS2XVWh13e+TTR+REVX+h3Q5swWE3ys23cbWF5uZI96S54WLd2Lk02hlHxHoYl18EiAng93nzKM48lc5y+INlHHybdd5qgcjcImROm2pS1k7Rex7nNBe/7o5mAS1RCYLhmRCE8ezFM8jiqpL6ZuuCqCeLJTmjEW5AZlJUa322x3XtpRiU+DkcnumYmJubw1IJePflX+6PM8R93ioVpqjKq4Mam2kCAwEAATANBgkqhkiG9w0BAQsFAAOCAQEAYwUtA0ElHSE8YZ2n0Q1cwU34pkoFfnKUh2tANPKIlzjYDcMkyM7ktShIQvbOquL7EsF9gydBrE1wJbYM9zetwuiwozElUbPbk9IfAadctVyuJGwICPGUFKcaerTjFYHaxup2kq3u/jYmhogvf/jH4stym61N7W5qhpXOalSlP4PsLMD+IGinOareJbpD0xHYnbgOK+D6W3uuN/E2qcfVfS5H2Cvs0VAvbtawdD9B/60PGLb4IyOSwrwNaPvmqQ3V5ScC8+qeLPeSg54qGGmMmZJEDuNmrCfW3zOVAm+LOgnhhDWWbfYsPNP9clIVLuqqFplossS8s5nJmIr8xULEhg==',
        ],
    ],
   {{ saml_proxy_wayf_sp_snippet_1 }}
    'authproc' => [
{{ saml_proxy_wayf_smartattrs }}
        60=> [
            'class' => 'core:PHP',
            'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
        ],

        {% include 'metadata/grouper.php.j2' %},

        90 => [
            'class' => 'core:AttributeLimit',
            'uid',
            'mail',
            'displayName',
            'isMemberOf'
        ],
    ],
];

?>
