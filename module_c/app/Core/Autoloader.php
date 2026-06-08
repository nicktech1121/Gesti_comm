<?php
/**
 * Autoloader PSR-4 – Module C Structure
 * ORDRE IMPÉRATIF : spl_autoload_register EN PREMIER, puis préchargements
 */

// ÉTAPE 1 – Autoloader PSR-4 standard
spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = ROOT_PATH . '/app/' . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';
        if (file_exists($file)) require_once $file;
    }
});

// ÉTAPE 2 – Précharger les fichiers multi-classes
// (fichiers contenant plusieurs classes = PSR-4 ne peut les trouver automatiquement)
$preload = [
    ROOT_PATH . '/app/Core/Model.php',           // abstract class Model
    ROOT_PATH . '/app/Models/SharedModels.php',  // Banque, VersementBanque, UniteMesure
    ROOT_PATH . '/app/Models/Client.php',        // CategorieClient + Client
];
foreach ($preload as $f) {
    if (file_exists($f)) require_once $f;
}
