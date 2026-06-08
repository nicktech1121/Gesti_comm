<?php
/**
 * POINT D'ENTRÉE UNIQUE – Module C Structure (Base Pivot)
 * Architecture MVC – Front Controller Pattern
 */
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_NAME',  'Gestion Commerciale');
define('BASE_URL',  'http://localhost/module_c/public'); // ← adapter si nécessaire

date_default_timezone_set('Africa/Douala');

if (session_status() === PHP_SESSION_NONE) {
    session_name('STRUCTURE_SESSION');
    session_start();
}

require ROOT_PATH . '/app/Core/Autoloader.php';
require ROOT_PATH . '/app/Core/helpers.php';

$appCfg = require ROOT_PATH . '/config/app.php';
ini_set('display_errors', $appCfg['debug'] ? '1' : '0');
error_reporting($appCfg['debug'] ? E_ALL : 0);

// ── Simulation session pour tests (supprimer à la fusion avec Module D) ──────
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user']    = [
        'id' => 1, 'nom' => 'Administrateur', 'prenom' => 'Système',
        'login' => 'admin', 'groupe' => 'ADMINISTRATEUR',
    ];
    try {
        $droits = \App\Core\Database::getInstance()->fetchAll("SELECT code FROM utilisateurs.droits");
        $_SESSION['droits'] = array_column($droits, 'code');
    } catch (\Throwable $e) { $_SESSION['droits'] = []; }
}

// ── Router ────────────────────────────────────────────────────────────────────
use App\Core\Router;
$router = new Router();

$router->add('dashboard',      'index',           \App\Controllers\DashboardController::class);

// Familles de produits
$router->add('familleproduit', 'index',           \App\Controllers\FamilleProduitController::class);
$router->add('familleproduit', 'creer',           \App\Controllers\FamilleProduitController::class);
$router->add('familleproduit', 'modifier',        \App\Controllers\FamilleProduitController::class);
$router->add('familleproduit', 'supprimer',       \App\Controllers\FamilleProduitController::class);

// Produits
$router->add('produit',        'index',           \App\Controllers\ProduitController::class);
$router->add('produit',        'creer',           \App\Controllers\ProduitController::class);
$router->add('produit',        'modifier',        \App\Controllers\ProduitController::class);
$router->add('produit',        'detail',          \App\Controllers\ProduitController::class);
$router->add('produit',        'ajouterregle',    \App\Controllers\ProduitController::class);
$router->add('produit',        'supprimerregle',  \App\Controllers\ProduitController::class);
$router->add('produit',        'fractionner',     \App\Controllers\ProduitController::class);
$router->add('produit',        'supprimer',       \App\Controllers\ProduitController::class);
$router->add('produit',        'parfamille',      \App\Controllers\ProduitController::class);
$router->add('produit',        'stock',           \App\Controllers\ProduitController::class);
$router->add('produit',        'imprimerliste',   \App\Controllers\ProduitController::class);

// Fournisseurs
$router->add('fournisseur',    'index',           \App\Controllers\FournisseurController::class);
$router->add('fournisseur',    'creer',           \App\Controllers\FournisseurController::class);
$router->add('fournisseur',    'modifier',        \App\Controllers\FournisseurController::class);
$router->add('fournisseur',    'supprimer',       \App\Controllers\FournisseurController::class);
$router->add('fournisseur',    'imprimer',        \App\Controllers\FournisseurController::class);

// Clients
$router->add('client',         'index',           \App\Controllers\ClientController::class);
$router->add('client',         'creer',           \App\Controllers\ClientController::class);
$router->add('client',         'modifier',        \App\Controllers\ClientController::class);
$router->add('client',         'categories',      \App\Controllers\ClientController::class);
$router->add('client',         'supprimer',       \App\Controllers\ClientController::class);
$router->add('client',         'imprimer',        \App\Controllers\ClientController::class);

// Banques
$router->add('banque',         'index',           \App\Controllers\BanqueController::class);
$router->add('banque',         'creer',           \App\Controllers\BanqueController::class);
$router->add('banque',         'modifier',        \App\Controllers\BanqueController::class);
$router->add('banque',         'supprimer',       \App\Controllers\BanqueController::class);
$router->add('banque',         'imprimer',        \App\Controllers\BanqueController::class);

// Versements
$router->add('versement',      'index',           \App\Controllers\VersementController::class);
$router->add('versement',      'creer',           \App\Controllers\VersementController::class);
$router->add('versement',      'etatperiode',     \App\Controllers\VersementController::class);
$router->add('versement',      'imprimeretat',    \App\Controllers\VersementController::class);

// ── Dispatch ──────────────────────────────────────────────────────────────────
try {
    $router->dispatch();
} catch (\Throwable $e) {
    error_log('[Module C] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if ($appCfg['debug']) {
        echo '<pre style="padding:20px;background:#fff3cd;border:1px solid #e67e22;border-radius:6px;margin:20px;">';
        echo '<strong>Erreur :</strong> ' . htmlspecialchars($e->getMessage()) . "\n\n";
        echo htmlspecialchars($e->getTraceAsString());
        echo '</pre>';
    } else {
        http_response_code(500);
        echo '<h1>Une erreur est survenue.</h1>';
    }
}
