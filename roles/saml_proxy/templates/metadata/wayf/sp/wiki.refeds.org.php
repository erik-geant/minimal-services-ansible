<?php
$metadata['https://wiki.refeds.org/plugins/servlet/samlsso'] = [
    'filename' => basename(get_included_files()[count(get_included_files())-1]),
    'entityid' => 'https://wiki.refeds.org/plugins/servlet/samlsso',
    'sign_in_url' => 'https://wiki.refeds.org/plugins/servlet/samlsso?redirectTo=%2F',
    'contacts' => [],
    'metadata-set' => 'saml20-sp-remote',
    'AssertionConsumerService' => [
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
            'Location' => 'https://wiki.refeds.org/plugins/servlet/samlsso',
            'index' => 0,
        ],
        [
            'Binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
            'Location' => 'https://wiki.refeds.org/plugins/servlet/samlsso',
            'index' => 1,
        ],
    ],
    'SingleLogoutService' => [],
    'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified',
    'keys' => [
        [
            'encryption' => false,
            'signing' => true,
            'type' => 'X509Certificate',
            'X509Certificate' => 'MIIDBjCCAe6gAwIBAgIGAX8IejnbMA0GCSqGSIb3DQEBCwUAMEQxQjBABgNVBAMMOVNBTUwgU2luZ2xlU2lnbk9uIGNlcnRpZmljYXRlIGZvciBodHRwczovL3dpa2kucmVmZWRzLm9yZzAeFw0yMjAyMTcxNjE4MjJaFw0zMjAyMTcxNjE4MjJaMEQxQjBABgNVBAMMOVNBTUwgU2luZ2xlU2lnbk9uIGNlcnRpZmljYXRlIGZvciBodHRwczovL3dpa2kucmVmZWRzLm9yZzCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAJmqnsyV0eZVfHufURTbv3yIIyFjTXohChP8PyDlp1kOOLd5oSeByZmrwzEvtoDMcEcn+MSg+HZA9i6WS7wayA1+aDmfWNIlKVhf5aCaLJtnfMkwkqDXb4gDP4/1ae2+/ZK4LOKUpYVSBJ9BWhFf+9LraNe1a5qh+i08+juHH6/Mm7pPbV048O7aLuQa+S4CbkboqfcvN8irzaXKye5o108WgpJifjDGe+q/FxX7iMcd8nsJnHqokTw2btrx32iRWSi8FYxZb7UM4Xy48mutTOX225UIvWmQnDNgfRTFlvikP+Bo4kr0wCp/QvawBm8hsaVaHwwwowfkVLy7tx6M5JsCAwEAATANBgkqhkiG9w0BAQsFAAOCAQEAO4Q2r1bHARfA181yq1x+AjqKrnEITZfM/bAgK8tZdiSmj/41AxvN7D7sslU4sP/+OHX5JIiKhrdfguLVyeOgT81XdPGQbw7pOB9qS7yUmg1isN/q5KoZjl2DDlhA/tqipv9LgadhOFApRql+yFvR2nuWQmsnBDPLlbClYw0H+F040r5BQNxaDFJtuIqxDJJJlzORL0iBt27LeQCQY0N7zam40kh2KL7hH63rmV9qIVCngvLhuhMPtWuAMyROShKmvc0O09O7lJjNWOrPQZxH4IKjipXlbah1luIOF8sGoxjZOqTHTxcq8p5wIw1hdyuWeqkcQkY7zYFKQ3tirx1Yqg==',
        ],
    ],
    'saml20.sign.assertion' => true,
   {{ saml_proxy_wayf_sp_snippet_1 }}
    'authproc' => [
{{ saml_proxy_wayf_smartattrs }}
        60 => [
            'class' => 'core:PHP',
            'code' => '$attributes["uid"] = array("federated-user-" . $attributes["TAL:user_id"][0]);',
        ],
        90 => [
            "class" => "core:AttributeLimit",
            "uid",
            "mail",
            "displayName"
        ],
    ],

];

