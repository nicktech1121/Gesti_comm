<?php
/**
 * Configuration de la base de données PostgreSQL
 * Module A – Approvisionnement
 */

return [
    'driver'   => 'pgsql',
    'host'     => 'localhost',
    'port'     => '5432',
    'dbname'   => 'gestion_commerciale',
    'user'     => 'postgres',
    'password' => 'postgres',         // ← À modifier selon votre installation
    'charset'  => 'utf8',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];
