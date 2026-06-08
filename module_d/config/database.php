<?php
/**
 * Configuration de la base de données PostgreSQL externe
 * Module D - Gestion des Utilisateurs
 */
return [
    'host'     => 'localhost',
    'port'     => '5433',
    'dbname'   => 'gestion_commerciale',
    'user'     => 'postgres',
    'password' => 'nina21022006',
    'charset'  => 'utf8',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];
