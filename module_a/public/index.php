<?php
/**
 * POINT D'ENTRÉE UNIQUE – Module A Approvisionnement
 * Architecture MVC – Front Controller Pattern
 *
 * URL type : index.php?controller=boncommande&action=creer
 */

declare(strict_types=1);

// ── Constantes globales ────────────────────────────────────
define('ROOT_PATH', dirname(__DIR__));
define('APP_NAME',  'Gestion Commerciale');
define('BASE_URL',  'http://localhost/module_a/public');  // ← À adapter si sous-dossier différent

// ── Fuseau horaire ─────────────────────────────────────────
date_default_timezone_set('Africa/Douala');

// ── Session ────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_name('APPRO_SESSION');
    session_start();
}

// ── Autoloader ─────────────────────────────────────────────
require ROOT_PATH . '/app/Core/Autoloader.php';

// ── Helpers ────────────────────────────────────────────────
require ROOT_PATH . '/app/Core/helpers.php';

// ── Gestion des erreurs ─────────────────────────────────────
$appCfg = require ROOT_PATH . '/config/app.php';
if ($appCfg['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// ── Simulation utilisateur connecté (pour tests sans Module D) ─
// À supprimer lors de la fusion avec le Module D d'authentification
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user']    = [
        'id'     => 1,
        'nom'    => 'Administrateur',
        'prenom' => 'Système',
        'login'  => 'admin',
        'groupe' => 'ADMINISTRATEUR',
    ];
    // Tous les droits pour les tests
    try {
        $db = \App\Core\Database::getInstance();
        $droits = $db->fetchAll("SELECT code FROM utilisateurs.droits");
        $_SESSION['droits'] = array_column($droits, 'code');
    } catch (\Throwable $e) {
        $_SESSION['droits'] = [];
    }
}

// ── Router ─────────────────────────────────────────────────
use App\Core\Router;

$router = new Router();

// Dashboard
$router->add('dashboard', 'index', \App\Controllers\DashboardController::class);

// Bons de commande fournisseur
$router->add('boncommande', 'index',     \App\Controllers\BonCommandeController::class);
$router->add('boncommande', 'creer',     \App\Controllers\BonCommandeController::class);
$router->add('boncommande', 'modifier',  \App\Controllers\BonCommandeController::class);
$router->add('boncommande', 'detail',    \App\Controllers\BonCommandeController::class);
$router->add('boncommande', 'confirmer', \App\Controllers\BonCommandeController::class);
$router->add('boncommande', 'annuler',   \App\Controllers\BonCommandeController::class);
$router->add('boncommande', 'imprimer',  \App\Controllers\BonCommandeController::class);
$router->add('boncommande', 'supprimer', \App\Controllers\BonCommandeController::class);

// Bons de réception
$router->add('bonreception', 'index',    \App\Controllers\BonReceptionController::class);
$router->add('bonreception', 'creer',    \App\Controllers\BonReceptionController::class);
$router->add('bonreception', 'detail',   \App\Controllers\BonReceptionController::class);
$router->add('bonreception', 'valider',  \App\Controllers\BonReceptionController::class);
$router->add('bonreception', 'imprimer', \App\Controllers\BonReceptionController::class);
$router->add('bonreception', 'supprimer',\App\Controllers\BonReceptionController::class);

// Factures fournisseur
$router->add('facturefournisseur', 'index',        \App\Controllers\FactureFournController::class);
$router->add('facturefournisseur', 'creer',        \App\Controllers\FactureFournController::class);
$router->add('facturefournisseur', 'detail',       \App\Controllers\FactureFournController::class);
$router->add('facturefournisseur', 'regler',       \App\Controllers\FactureFournController::class);
$router->add('facturefournisseur', 'imprimer',     \App\Controllers\FactureFournController::class);
$router->add('facturefournisseur', 'imprimerrecu', \App\Controllers\FactureFournController::class);

// Entrées par don
$router->add('entreedon', 'index',    \App\Controllers\EntreeDonController::class);
$router->add('entreedon', 'creer',    \App\Controllers\EntreeDonController::class);
$router->add('entreedon', 'detail',   \App\Controllers\EntreeDonController::class);
$router->add('entreedon', 'supprimer',\App\Controllers\EntreeDonController::class);

// Bons d'entrée
$router->add('bonentree', 'index',    \App\Controllers\BonEntreeController::class);
$router->add('bonentree', 'detail',   \App\Controllers\BonEntreeController::class);
$router->add('bonentree', 'imprimer', \App\Controllers\BonEntreeController::class);

// États / Rapports
$router->add('etatachat', 'parjour',       \App\Controllers\EtatAchatController::class);
$router->add('etatachat', 'annuel',        \App\Controllers\EtatAchatController::class);
$router->add('etatachat', 'imprimerjour',  \App\Controllers\EtatAchatController::class);
$router->add('etatachat', 'imprimerannuel',\App\Controllers\EtatAchatController::class);

// ── Dispatch ───────────────────────────────────────────────
try {
    $router->dispatch();
} catch (\Throwable $e) {
    error_log('[Module A] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if ($appCfg['debug']) {
        echo '<pre style="padding:20px;background:#fff3cd;border:1px solid #ffc107;border-radius:6px;margin:20px;">';
        echo '<strong>Erreur :</strong> ' . htmlspecialchars($e->getMessage()) . "\n\n";
        echo htmlspecialchars($e->getTraceAsString());
        echo '</pre>';
    } else {
        http_response_code(500);
        echo '<h1>Une erreur est survenue. Veuillez contacter l\'administrateur.</h1>';
    }
}
