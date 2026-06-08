<?php

namespace Controllers;

use Core\Controller;
use Models\Utilisateur;

/**
 * Contrôleur d'authentification
 * Module D - Gestion des Utilisateurs
 */
class AuthController extends Controller
{
    private Utilisateur $utilisateurModel;

    public function __construct()
    {
        parent::__construct();
        $this->utilisateurModel = new Utilisateur();
    }

    /**
     * Affiche le formulaire de connexion
     */
    public function loginForm(): void
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $error = $_SESSION['flash']['message'] ?? null;
        unset($_SESSION['flash']);
        $this->renderLogin('utilisateurs/login', ['error' => $error]);
    }

    /**
     * Traite la soumission du formulaire de connexion
     */
    public function login(): void
    {
        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $ip       = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

        if (empty($login) || empty($password)) {
            $this->flash('error', 'Veuillez renseigner le login et le mot de passe.');
            $this->redirect('/login');
        }

        $user = $this->utilisateurModel->verifierMotDePasse($login, $password);

        if ($user) {
            $this->utilisateurModel->journaliserConnexion($user['id'], $login, true, $ip);

            // Charger les droits
            $droits = $this->utilisateurModel->chargerDroits($user['id']);

            // Initialiser la session
            session_regenerate_id(true);
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user']       = [
                'id'         => $user['id'],
                'nom'        => $user['nom'],
                'prenom'     => $user['prenom'],
                'login'      => $user['login'],
                'groupe_id'  => $user['groupe_id'],
                'groupe_nom' => $user['groupe_nom'],
            ];
            $_SESSION['droits']     = $droits;

            $this->flash('success', 'Bienvenue, ' . $user['prenom'] . ' ' . $user['nom'] . ' !');
            $this->redirect('/dashboard');
        } else {
            $this->utilisateurModel->journaliserConnexion(null, $login, false, $ip, 'Identifiants invalides ou compte inactif');
            $this->flash('error', 'Login ou mot de passe incorrect, ou compte désactivé.');
            $this->redirect('/login');
        }
    }

    /**
     * Déconnexion
     */
    public function logout(): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (isset($_SESSION['user_id'])) {
            $this->utilisateurModel->journaliserConnexion(
                $_SESSION['user_id'],
                $_SESSION['user']['login'] ?? '',
                false,
                $ip,
                'Déconnexion volontaire'
            );
        }
        $_SESSION = [];
        session_destroy();
        header('Location: /module_d/public/login');
        exit;
    }
}
