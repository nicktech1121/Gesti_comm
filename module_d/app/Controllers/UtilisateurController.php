<?php

namespace Controllers;

use Core\Controller;
use Models\Utilisateur;
use Models\Groupe;

/**
 * Contrôleur Utilisateurs
 * Module D - Gestion des Utilisateurs
 */
class UtilisateurController extends Controller
{
    private Utilisateur $model;
    private Groupe $groupeModel;

    public function __construct()
    {
        parent::__construct();
        $this->model       = new Utilisateur();
        $this->groupeModel = new Groupe();
    }

    /** Liste des utilisateurs */
    public function index(): void
    {
        $this->requireDroit('UTIL_USER_CRE');
        $utilisateurs = $this->model->tousAvecGroupe();
        $corbeille    = $this->db->fetchAll(
            "SELECT * FROM audit.corbeille
             WHERE schema_cible = 'utilisateurs' AND table_cible = 'utilisateurs'
               AND est_restaure = FALSE
             ORDER BY supprime_le DESC"
        );

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('utilisateurs/utilisateurs/index', [
            'utilisateurs' => $utilisateurs,
            'corbeille'    => $corbeille,
            'flash'        => $flash,
            'pageTitle'    => 'Utilisateurs',
        ]);
    }

    /** Formulaire création */
    public function creerForm(): void
    {
        $this->requireDroit('UTIL_USER_CRE');
        $groupes = $this->groupeModel->tousActifs();

        $this->render('utilisateurs/utilisateurs/form', [
            'utilisateur' => null,
            'groupes'     => $groupes,
            'pageTitle'   => 'Nouvel utilisateur',
            'flash'       => null,
        ]);
    }

    /** Traitement création */
    public function creer(): void
    {
        $this->requireDroit('UTIL_USER_CRE');

        $data = [
            'groupe_id'    => (int)($_POST['groupe_id'] ?? 0),
            'nom'          => trim($_POST['nom'] ?? ''),
            'prenom'       => trim($_POST['prenom'] ?? ''),
            'login'        => trim($_POST['login'] ?? ''),
            'mot_de_passe' => $_POST['mot_de_passe'] ?? '',
            'email'        => trim($_POST['email'] ?? ''),
            'telephone'    => trim($_POST['telephone'] ?? ''),
            'est_actif'    => isset($_POST['est_actif']),
        ];

        $errors = $this->valider($data);

        if (!empty($errors)) {
            $this->flash('error', implode('<br>', $errors));
            $this->redirect('/utilisateurs/creer');
        }

        // Vérifier unicité login
        $existant = $this->model->trouverParLogin($data['login']);
        if ($existant) {
            $this->flash('error', "Le login « {$this->e($data['login'])} » est déjà utilisé.");
            $this->redirect('/utilisateurs/creer');
        }

        try {
            $this->model->creer($data);
            $this->flash('success', "Utilisateur « {$this->e($data['prenom'])} {$this->e($data['nom'])} » créé avec succès.");
        } catch (\Throwable $e) {
            $this->flash('error', 'Erreur : ' . $e->getMessage());
        }

        $this->redirect('/utilisateurs');
    }

    /** Formulaire édition */
    public function editerForm(): void
    {
        $this->requireDroit('UTIL_USER_CRE');
        $id          = (int)($_GET['id'] ?? 0);
        $utilisateur = $this->model->findById($id);

        if (!$utilisateur) {
            $this->flash('error', 'Utilisateur introuvable.');
            $this->redirect('/utilisateurs');
        }

        $groupes = $this->groupeModel->tousActifs();
        $flash   = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('utilisateurs/utilisateurs/form', [
            'utilisateur' => $utilisateur,
            'groupes'     => $groupes,
            'pageTitle'   => 'Modifier l\'utilisateur',
            'flash'       => $flash,
        ]);
    }

    /** Traitement édition */
    public function editer(): void
    {
        $this->requireDroit('UTIL_USER_CRE');

        $id   = (int)($_POST['id'] ?? 0);
        $data = [
            'groupe_id'  => (int)($_POST['groupe_id'] ?? 0),
            'nom'        => trim($_POST['nom'] ?? ''),
            'prenom'     => trim($_POST['prenom'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'telephone'  => trim($_POST['telephone'] ?? ''),
            'est_actif'  => isset($_POST['est_actif']),
        ];

        try {
            $this->model->modifier($id, $data);

            // Changer le mot de passe si fourni
            if (!empty($_POST['nouveau_mdp'])) {
                $this->model->changerMotDePasse($id, $_POST['nouveau_mdp']);
            }

            $this->flash('success', 'Utilisateur modifié avec succès.');
        } catch (\Throwable $e) {
            $this->flash('error', 'Erreur : ' . $e->getMessage());
        }

        $this->redirect('/utilisateurs');
    }

    /** Supprimer (soft delete) */
    public function supprimer(): void
    {
        $this->requireDroit('UTIL_USER_CRE');
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

        // Interdire de se supprimer soi-même
        if ($id === (int)$_SESSION['user_id']) {
            $this->flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            $this->redirect('/utilisateurs');
        }

        try {
            $this->model->supprimer($id, $_SESSION['user_id']);
            $this->flash('success', 'Utilisateur déplacé dans la corbeille.');
        } catch (\Throwable $e) {
            $this->flash('error', $e->getMessage());
        }
        $this->redirect('/utilisateurs');
    }

    /** Restaurer depuis la corbeille */
    public function restaurer(): void
    {
        $this->requireDroit('UTIL_USER_CRE');
        $corbeilleId = (int)($_POST['corbeille_id'] ?? 0);

        try {
            $corbeille = $this->db->fetchOne(
                "SELECT * FROM audit.corbeille WHERE id = :id",
                [':id' => $corbeilleId]
            );
            if ($corbeille) {
                $this->model->restaurer((int)$corbeille['objet_id']);
                $this->db->execute(
                    "UPDATE audit.corbeille SET est_restaure = TRUE, restaure_le = NOW(), restaure_par = :par WHERE id = :id",
                    [':par' => $_SESSION['user_id'], ':id' => $corbeilleId]
                );
                $this->flash('success', 'Utilisateur restauré avec succès.');
            }
        } catch (\Throwable $e) {
            $this->flash('error', $e->getMessage());
        }
        $this->redirect('/utilisateurs');
    }

    /** Activer / Désactiver */
    public function toggleActif(): void
    {
        $this->requireDroit('UTIL_USER_CRE');
        $id = (int)($_POST['id'] ?? 0);

        if ($id === (int)$_SESSION['user_id']) {
            $this->json(['error' => 'Action non autorisée sur votre propre compte.'], 403);
        }

        $ok = $this->model->toggleActif($id);
        $this->json(['success' => $ok]);
    }

    /** Profil de l'utilisateur connecté */
    public function profil(): void
    {
        $this->requireAuth();
        $utilisateur = $this->model->findById($_SESSION['user_id']);
        $parametres  = $this->model->getParametres($_SESSION['user_id']);
        $groupes     = $this->groupeModel->tousActifs();
        $flash       = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('utilisateurs/utilisateurs/profil', [
            'utilisateur' => $utilisateur,
            'parametres'  => $parametres,
            'groupes'     => $groupes,
            'pageTitle'   => 'Mon profil',
            'flash'       => $flash,
        ]);
    }

    /** Sauvegarder les paramètres de connexion */
    public function sauvegarderParametres(): void
    {
        $this->requireAuth();
        $this->requireDroit('UTIL_PARAMS_CHG');

        $userId = (int)($_POST['utilisateur_id'] ?? $_SESSION['user_id']);

        // Seul l'admin peut modifier les paramètres des autres
        if ($userId !== (int)$_SESSION['user_id'] && !in_array('ALL', $_SESSION['droits'])) {
            $this->flash('error', 'Accès refusé.');
            $this->redirect('/profil');
        }

        try {
            $this->model->majParametres($userId, $_POST);

            // Changer le mot de passe si demandé
            if (!empty($_POST['ancien_mdp']) && !empty($_POST['nouveau_mdp'])) {
                $user = $this->model->findById($userId);
                if (!password_verify($_POST['ancien_mdp'], $user['mot_de_passe'])) {
                    $this->flash('error', 'Ancien mot de passe incorrect.');
                    $this->redirect('/profil');
                }
                $this->model->changerMotDePasse($userId, $_POST['nouveau_mdp']);
            }

            $this->flash('success', 'Paramètres sauvegardés avec succès.');
        } catch (\Throwable $e) {
            $this->flash('error', 'Erreur : ' . $e->getMessage());
        }

        $this->redirect('/profil');
    }

    /** Journal de connexions */
    public function journal(): void
    {
        $this->requireAuth();
        $journal   = $this->model->getJournal(100);
        $flash     = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('utilisateurs/utilisateurs/journal', [
            'journal'   => $journal,
            'pageTitle' => 'Journal des connexions',
            'flash'     => $flash,
        ]);
    }

    /** Export XML d'un utilisateur */
    public function exportXml(): void
    {
        $this->requireDroit('UTIL_USER_CRE');
        $id  = (int)($_GET['id'] ?? 0);
        $xml = $this->model->exporterXml($id);

        header('Content-Type: application/xml; charset=utf-8');
        header('Content-Disposition: attachment; filename="utilisateur_' . $id . '.xml"');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . $xml;
        exit;
    }

    /** Validation */
    private function valider(array $data): array
    {
        $errors = [];
        if (empty($data['nom']))          $errors[] = 'Le nom est obligatoire.';
        if (empty($data['prenom']))       $errors[] = 'Le prénom est obligatoire.';
        if (empty($data['login']))        $errors[] = 'Le login est obligatoire.';
        if (empty($data['mot_de_passe'])) $errors[] = 'Le mot de passe est obligatoire.';
        if (strlen($data['mot_de_passe'] ?? '') < 6) $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
        if (empty($data['groupe_id']))    $errors[] = 'Le groupe est obligatoire.';
        return $errors;
    }
}
