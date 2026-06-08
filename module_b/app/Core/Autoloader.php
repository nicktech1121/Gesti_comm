<?php
/**
 * Autoloader PSR-4 – Module B Ventes
 * ORDRE IMPÉRATIF : spl_autoload_register EN PREMIER, puis préchargements
 */

// ÉTAPE 1 : Autoloader PSR-4
spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $relative = str_replace('App\\', '', $class);
        $file     = ROOT_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

// ÉTAPE 2 : Précharger les fichiers multi-classes
$multiClassFiles = [
    ROOT_PATH . '/app/Core/Model.php',
    ROOT_PATH . '/app/Models/SharedModels.php', // BonSortie, Client, Produit, Banque, EtatVente
];
foreach ($multiClassFiles as $f) {
    if (file_exists($f)) require_once $f;
}
