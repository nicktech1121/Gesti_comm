<?php
/**
 * Configuration générale de l'application
 * Module A – Approvisionnement
 */

return [
    'app_name'    => 'Module Approvisionnement',
    'base_url'    => 'http://localhost/module_a/public',
    'version'     => '1.0.0',
    'debug'       => true,            // Mettre false en production
    'timezone'    => 'Africa/Douala',
    'locale'      => 'fr_FR',
    'session'     => [
        'lifetime'  => 30,            // minutes
        'name'      => 'APPRO_SESSION',
    ],
    'pagination'  => [
        'per_page'  => 20,
    ],
];
