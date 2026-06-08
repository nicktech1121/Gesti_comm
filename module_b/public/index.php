<?php
/**
 * POINT D'ENTRÉE UNIQUE – Module B Gestion des Ventes
 * Architecture MVC – Front Controller Pattern
 * URL : index.php?controller=X&action=Y
 */
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_NAME',  'Gestion Commerciale');
define('BASE_URL',  'http://localhost/module_b/public'); // ← adapter si nécessaire

date_default_timezone_set('Africa/Douala');

if (session_status() === PHP_SESSION_NONE) {
    session_name('VENTES_SESSION');
    session_start();
}

require ROOT_PATH . '/app/Core/Autoloader.php';
require ROOT_PATH . '/app/Core/helpers.php';

$appCfg = require ROOT_PATH . '/config/app.php';
if ($appCfg['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// ── Simulation session pour tests (supprimer lors de la fusion avec Module D) ──
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user']    = [
        'id'     => 1,
        'nom'    => 'Administrateur',
        'prenom' => 'Système',
        'login'  => 'admin',
        'groupe' => 'ADMINISTRATEUR',
    ];
    try {
        $db = \App\Core\Database::getInstance();
        $droits = $db->fetchAll("SELECT code FROM utilisateurs.droits");
        $_SESSION['droits'] = array_column($droits, 'code');
    } catch (\Throwable $e) {
        $_SESSION['droits'] = [];
    }
}

// ── Router ────────────────────────────────────────────────────────────────────
use App\Core\Router;
$router = new Router();

// Dashboard
$router->add('dashboard', 'index', \App\Controllers\DashboardController::class);

// Commandes client
$router->add('commandeclient', 'index',    \App\Controllers\CommandeClientController::class);
$router->add('commandeclient', 'creer',    \App\Controllers\CommandeClientController::class);
$router->add('commandeclient', 'modifier', \App\Controllers\CommandeClientController::class);
$router->add('commandeclient', 'detail',   \App\Controllers\CommandeClientController::class);
$router->add('commandeclient', 'confirmer',\App\Controllers\CommandeClientController::class);
$router->add('commandeclient', 'annuler',  \App\Controllers\CommandeClientController::class);
$router->add('commandeclient', 'imprimer', \App\Controllers\CommandeClientController::class);
$router->add('commandeclient', 'supprimer',\App\Controllers\CommandeClientController::class);

// Bons de livraison client
$router->add('bonlivraisonclient', 'index',    \App\Controllers\BonLivraisonClientController::class);
$router->add('bonlivraisonclient', 'creer',    \App\Controllers\BonLivraisonClientController::class);
$router->add('bonlivraisonclient', 'detail',   \App\Controllers\BonLivraisonClientController::class);
$router->add('bonlivraisonclient', 'valider',  \App\Controllers\BonLivraisonClientController::class);
$router->add('bonlivraisonclient', 'imprimer', \App\Controllers\BonLivraisonClientController::class);
$router->add('bonlivraisonclient', 'supprimer',\App\Controllers\BonLivraisonClientController::class);

// Factures client
$router->add('factureclient', 'index',        \App\Controllers\FactureClientController::class);
$router->add('factureclient', 'creer',        \App\Controllers\FactureClientController::class);
$router->add('factureclient', 'detail',       \App\Controllers\FactureClientController::class);
$router->add('factureclient', 'regler',       \App\Controllers\FactureClientController::class);
$router->add('factureclient', 'imprimer',     \App\Controllers\FactureClientController::class);
$router->add('factureclient', 'imprimerrecu', \App\Controllers\FactureClientController::class);
$router->add('factureclient', 'supprimer',    \App\Controllers\FactureClientController::class);

// Vente comptant
$router->add('ventecomptant', 'index',         \App\Controllers\VenteComptantController::class);
$router->add('ventecomptant', 'creer',         \App\Controllers\VenteComptantController::class);
$router->add('ventecomptant', 'ticket',        \App\Controllers\VenteComptantController::class);
$router->add('ventecomptant', 'imprimerticket',\App\Controllers\VenteComptantController::class);

// Bons de sortie
$router->add('bonsortie', 'index',    \App\Controllers\BonSortieController::class);
$router->add('bonsortie', 'creer',    \App\Controllers\BonSortieController::class);
$router->add('bonsortie', 'detail',   \App\Controllers\BonSortieController::class);
$router->add('bonsortie', 'imprimer', \App\Controllers\BonSortieController::class);
$router->add('bonsortie', 'supprimer',\App\Controllers\BonSortieController::class);

// États ventes
$router->add('etatvente', 'parjour',       \App\Controllers\EtatVenteController::class);
$router->add('etatvente', 'annuel',        \App\Controllers\EtatVenteController::class);
$router->add('etatvente', 'imprimerjour',  \App\Controllers\EtatVenteController::class);
$router->add('etatvente', 'imprimerannuel',\App\Controllers\EtatVenteController::class);

// ── Dispatch ──────────────────────────────────────────────────────────────────
try {
    $router->dispatch();
} catch (\Throwable $e) {
    error_log('[Module B] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if ($appCfg['debug']) {
        echo '<pre style="padding:20px;background:#fff3cd;border:1px solid #ffc107;border-radius:6px;margin:20px;">';
        echo '<strong>Erreur :</strong> ' . htmlspecialchars($e->getMessage()) . "\n\n";
        echo htmlspecialchars($e->getTraceAsString());
        echo '</pre>';
    } else {
        http_response_code(500);
        echo '<h1>Une erreur est survenue.</h1>';
    }
}
