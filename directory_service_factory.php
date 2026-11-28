<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Directory_service_model::class, function (Faker\Generator $faker) {
    $bound = $faker->boolean(25);

    return [
        'which_directory_service' => $bound ? 'Active Directory' : 'Local',
        'directory_service_comments' => $bound ? 'Bound to AD' : 'Not bound',
        'adforest' => $bound ? 'example.invalid' : '',
        'addomain' => $bound ? 'ad.example.invalid' : '',
        'bound' => $bound ? '1' : '0',
        'computeraccount' => $bound ? 'DEMO-MAC$' : '',
        'createmobileaccount' => $bound ? 1 : 0,
        'requireconfirmation' => 0,
        'forcehomeinstartup' => 0,
        'mounthomeassharepoint' => 0,
        'usewindowsuncpathforhome' => 0,
        'networkprotocoltobeused' => $bound ? 'smb' : '',
        'defaultusershell' => '/bin/zsh',
        'mappinguidtoattribute' => $bound ? 'uidNumber' : '',
        'mappingusergidtoattribute' => $bound ? 'gidNumber' : '',
        'mappinggroupgidtoattr' => $bound ? 'gidNumber' : '',
        'generatekerberosauth' => $bound ? 1 : 0,
        'preferreddomaincontroller' => $bound ? 'dc1.example.invalid' : '',
        'allowedadmingroups' => $bound ? 'Domain Admins' : '',
        'authenticationfromanydomain' => $bound ? 1 : 0,
        'packetsigning' => $bound ? 'allow' : '',
        'packetencryption' => $bound ? 'allow' : '',
        'passwordchangeinterval' => $bound ? '14' : '',
        'restrictdynamicdnsupdates' => $bound ? 'none' : '',
        'namespacemode' => $bound ? 'domain' : '',
    ];
});
