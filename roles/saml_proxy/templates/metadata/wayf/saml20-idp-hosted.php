<?php
/**
 * SAML 2.0 IdP configuration for simpleSAMLphp.
 *
 * {{ ansible_managed }}
 */

# As of 2.0 we have to explicitly configure the entityID
$metadata['https://{{ saml_proxy_fqdns[0] }}/wayf/saml2/idp/metadata.php'] = [
    'host' => '__DEFAULT__',  # this is the default entry
    'NameIDFormat' => 'urn:oasis:names:tc:SAML:2.0:nameid-format:persistent',

    // Situation as of 8 April 2014
    'privatekey' => 'server_oldstuff.key',
    'certificate' => 'server_oldstuff.crt',
    'new_privatekey' => 'server.key',
    'new_certificate' => 'server.crt',
    'sign.logout' => TRUE,
    'auth' => 'default-sp',
    'validate.authnrequest' => false,

    'authproc' => [

        5 => [
            'class' => 'core:AttributeMap',
            'oid2name'
        ],

        10 => [
            'class' => 'geant:RemovePrefix',
        ],

        // See https://simplesamlphp.org/docs/stable/simplesamlphp-upgrade-notes-1.14
        19 => [
            'class' => 'core:PHP',
            'code' => '
                use SAML2\XML\saml\NameID;
                if (isset($attributes["eduPersonTargetedID"][0])) {
                    if ($attributes["eduPersonTargetedID"][0] instanceof NameID) {
                           SimpleSAML\Logger::notice("legacy ePTID found, converting it");
                        $attributes["eduPersonTargetedID"] = [($attributes["eduPersonTargetedID"][0]->getValue())];
                    }
                }
            ',
        ],

        30 => 'core:LanguageAdaptor',

        # If multiple values are sent for attributes that should only be single value,
        # and the actual values are all the same, then we can salvage things a bit by
        # flattening those attributes ourselves. This prevents breakage for IdPs that
        # got away previously with this behavior but that are now blocked by rule 35.
        33 => [
            'class' => 'core:PHP',
            'code' => '
            $single_valued = ["schacHomeOrganization", "eduPersonPrincipalName"];
            foreach($single_valued as $sv) {
                if(isset($attributes[$sv])) {
                    if(count($attributes[$sv]) > 1) {
                        $unique = array_unique($attributes[$sv], SORT_REGULAR);
                        if(count($unique) === 1) {
                            SimpleSAML\Logger::error("Flattening multiple identical values for $sv. This should be released as a single value.");
                            $attributes[$sv] = $unique;
                        }
                    }
                }
            }
            ',
        ],

        # This is to prevent multiple ePPN/etc values to be inserted into the database.
        # On 2024-04-02 the BELNET IdP mistakenly did this, which caused a lot of problems
        # downstream many months later.
        # See https://simplesamlphp.org/docs/stable/core/authproc_cardinalitysingle.html
        35=> [
            'class' => 'core:CardinalitySingle',
              'singleValued' => [
                  /* from eduPerson (internet2-mace-dir-eduperson-201602) */
                  'eduPersonOrgDN', 'eduPersonPrimaryAffiliation', 'eduPersonPrimaryOrgUnitDN',
                  'eduPersonPrincipalName', 'eduPersonUniqueId',
                  /* from inetOrgPerson (RFC2798), referenced by internet2-mace-dir-eduperson-201602 */
                  'displayName', 'preferredLanguage',
                  /* from SCHAC-IAD Version 1.3.0 */
                  'schacMotherTongue', 'schacGender', 'schacDateOfBirth', 'schacPlaceOfBirth',
                  'schacPersonalTitle', 'schacHomeOrganization',
                  'schacExpiryDate',
              ],
        ],

        40 => [
            'class' => 'geant:AccountLinker',
            'store' => [
                'class' => 'geant:SQLStore',
            ],
            'accountIdPrefix' => 'TAL',
        ],

        50 => 'core:AttributeLimit',

        55 => [
            'class' => 'core:PHP',
            'code' => '
                if(array_key_exists("saml:sp:AuthnContext", $state)) {
                    $accr = $state["saml:sp:AuthnContext"];
                    if($accr != "urn:oasis:names:tc:SAML:2.0:ac:classes:PasswordProtectedTransport") {
                        SimpleSAML\Logger::debug("Passing on non-standard AuthnClassContextRef \'$accr\' to downstream SP");
                    }
                    $state["saml:AuthnContextClassRef"] = $accr;
                }
            ',
        ],

        99 => 'core:LanguageAdaptor',
    ],

];
