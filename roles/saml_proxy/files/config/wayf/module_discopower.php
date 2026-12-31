<?php
// Configuration for the DiscoPower module.

$config = [

  // Which tab should be set as default. 0 is the first tab.
  'defaulttab' => 0,

  'taborder' => [
    'all',
    'edugain',
    'socialnet',
    'guest',
    'misc',
  ],

  'score' => 'suggest',

  'cdc.domain' => 'geant.org',
  'cdc.lifetime' => 180*24*60*60,
];

# Just display the ones from taborder
$config['tabs'] = $config['taborder'];

?>
