<?php
/**
 * Point d'entrée unique — Module D
 * XAMPP : C:\xampp\htdocs\module_d\public\index.php
 */
declare(strict_types=1);

// Racine absolue du projet (module_d/)
$rootDir = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..');

// Autoloader
require_once $rootDir . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Core' . DIRECTORY_SEPARATOR . 'Autoloader.php';

// Constante globale utilisée par Database et Controller
define('ROOT_DIR', $rootDir);

// Configuration
$appConfig = require ROOT_DIR . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'app.php';
date_default_timezone_set($appConfig['timezone'] ?? 'Africa/Algiers');

// Session
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
session_name($appConfig['session_name'] ?? 'GESTICOM_SESSION');
session_start();

// Erreurs (debug activé)
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Routes
use Core\Router;
$router = new Router();

// Auth
$router->get( '/login',  'AuthController', 'loginForm');
$router->post('/login',  'AuthController', 'login');
$router->get( '/logout', 'AuthController', 'logout');

// Dashboard
$router->get('/',          'DashboardController', 'index');
$router->get('/dashboard', 'DashboardController', 'index');

// Utilisateurs
$router->get( '/utilisateurs',              'UtilisateurController', 'index');
$router->get( '/utilisateurs/creer',        'UtilisateurController', 'creerForm');
$router->post('/utilisateurs/creer',        'UtilisateurController', 'creer');
$router->get( '/utilisateurs/editer',       'UtilisateurController', 'editerForm');
$router->post('/utilisateurs/editer',       'UtilisateurController', 'editer');
$router->post('/utilisateurs/supprimer',    'UtilisateurController', 'supprimer');
$router->post('/utilisateurs/restaurer',    'UtilisateurController', 'restaurer');
$router->post('/utilisateurs/toggle-actif', 'UtilisateurController', 'toggleActif');
$router->get( '/utilisateurs/export-xml',   'UtilisateurController', 'exportXml');

// Profil
$router->get( '/profil',            'UtilisateurController', 'profil');
$router->post('/profil/parametres', 'UtilisateurController', 'sauvegarderParametres');
$router->get( '/journal',           'UtilisateurController', 'journal');

// Groupes
$router->get( '/groupes',           'GroupeController', 'index');
$router->get( '/groupes/creer',     'GroupeController', 'creerForm');
$router->post('/groupes/creer',     'GroupeController', 'creer');
$router->get( '/groupes/editer',    'GroupeController', 'editerForm');
$router->post('/groupes/editer',    'GroupeController', 'editer');
$router->post('/groupes/supprimer', 'GroupeController', 'supprimer');
$router->post('/groupes/restaurer', 'GroupeController', 'restaurer');
$router->get( '/groupes/droits',    'GroupeController', 'droits');

$router->dispatch();
