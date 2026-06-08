<?php
/**
 * Autoloader PSR-4 maison
 * Namespace racine : App\ → /app/
 *
 * ORDRE IMPÉRATIF :
 *   1. Enregistrer spl_autoload_register EN PREMIER
 *   2. Ensuite seulement précharger les fichiers multi-classes
 *      (qui ont besoin que l'autoloader soit déjà actif pour
 *       résoudre leurs dépendances, ex: App\Core\Model)
 */

// ── ÉTAPE 1 : Enregistrer l'autoloader PSR-4 ──────────────
spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $relative = str_replace('App\\', '', $class);
        $file     = ROOT_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

// ── ÉTAPE 2 : Précharger les fichiers multi-classes ────────
// Ces fichiers contiennent plusieurs classes dans le même fichier.
// L'autoloader PSR-4 ne peut trouver qu'une classe par fichier
// (il cherche ClassName.php), donc on les force ici.
// L'autoloader est déjà actif à ce stade → App\Core\Model
// sera résolu automatiquement quand SharedModels.php l'utilisera.
$multiClassFiles = [
    ROOT_PATH . '/app/Core/Model.php',           // Charger la base en premier
    ROOT_PATH . '/app/Models/SharedModels.php',  // Fournisseur, Produit, Banque, BonEntree, EtatAchat
    ROOT_PATH . '/app/Models/FactureFourn.php',  // FactureFourn + ReglementFourn
];
foreach ($multiClassFiles as $f) {
    if (file_exists($f)) {
        require_once $f;
    }
}
