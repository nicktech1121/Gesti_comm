<?php

namespace Controllers;

use Core\Controller;
use Models\Groupe;

/**
 * Contrôleur Groupes d'utilisateurs
 * Module D - Gestion des Utilisateurs
 */
class GroupeController extends Controller
{
    private Groupe $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new Groupe();
    }

    /** Liste des groupes */
    public function index(): void
    {
        $this->requireDroit('UTIL_GROUPE_CRE');
        $groupes   = $this->model->tousActifs();
        $corbeille = $this->db->fetchAll(
            "SELECT * FROM audit.corbeille
             WHERE schema_cible = 'utilisateurs' AND table_cible = 'groupes'
               AND est_restaure = FALSE
             ORDER BY supprime_le DESC"
        );

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('utilisateurs/groupes/index', [
            'groupes'   => $groupes,
            'corbeille' => $corbeille,
            'flash'     => $flash,
            'pageTitle' => 'Groupes d\'utilisateurs',
        ]);
    }

    /** Formulaire création */
    public function creerForm(): void
    {
        $this->requireDroit('UTIL_GROUPE_CRE');
        $droits = $this->model->getTousDroits();
        $this->render('utilisateurs/groupes/form', [
            'groupe'     => null,
            'droits'     => $droits,
            'droitsIds'  => [],
            'pageTitle'  => 'Nouveau groupe',
            'flash'      => null,
        ]);
    }

    /** Traitement création */
    public function creer(): void
    {
        $this->requireDroit('UTIL_GROUPE_CRE');

        $nom         = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $droitIds    = array_map('intval', $_POST['droits'] ?? []);

        if (empty($nom)) {
            $this->flash('error', 'Le nom du groupe est obligatoire.');
            $this->redirect('/groupes/creer');
        }

        try {
            $id = $this->model->creer($nom, $description);
            if ($droitIds) {
                $this->model->affecterDroits($id, $droitIds, $_SESSION['user_id']);
            }
            $this->flash('success', "Groupe « {$this->e($nom)} » créé avec succès.");
        } catch (\Throwable $e) {
            $this->flash('error', 'Erreur : ' . $e->getMessage());
        }

        $this->redirect('/groupes');
    }

    /** Formulaire édition */
    public function editerForm(): void
    {
        $this->requireDroit('UTIL_GROUPE_CRE');
        $id     = (int)($_GET['id'] ?? 0);
        $groupe = $this->model->findById($id);

        if (!$groupe) {
            $this->flash('error', 'Groupe introuvable.');
            $this->redirect('/groupes');
        }

        $droits    = $this->model->getTousDroits();
        $droitsIds = $this->model->getDroitsIds($id);

        $this->render('utilisateurs/groupes/form', [
            'groupe'    => $groupe,
            'droits'    => $droits,
            'droitsIds' => $droitsIds,
            'pageTitle' => 'Modifier le groupe',
            'flash'     => null,
        ]);
    }

    /** Traitement édition */
    public function editer(): void
    {
        $this->requireDroit('UTIL_GROUPE_CRE');

        $id          = (int)($_POST['id'] ?? 0);
        $nom         = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $droitIds    = array_map('intval', $_POST['droits'] ?? []);

        if (empty($nom)) {
            $this->flash('error', 'Le nom du groupe est obligatoire.');
            $this->redirect("/groupes/editer?id={$id}");
        }

        try {
            $this->model->modifier($id, $nom, $description);
            $this->model->affecterDroits($id, $droitIds, $_SESSION['user_id']);
            $this->flash('success', "Groupe « {$this->e($nom)} » modifié avec succès.");
        } catch (\Throwable $e) {
            $this->flash('error', 'Erreur : ' . $e->getMessage());
        }

        $this->redirect('/groupes');
    }

    /** Supprimer (soft delete) */
    public function supprimer(): void
    {
        $this->requireDroit('UTIL_GROUPE_CRE');
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

        try {
            $this->model->supprimer($id, $_SESSION['user_id']);
            $this->flash('success', 'Groupe déplacé dans la corbeille.');
        } catch (\Throwable $e) {
            $this->flash('error', $e->getMessage());
        }
        $this->redirect('/groupes');
    }

    /** Restaurer depuis la corbeille */
    public function restaurer(): void
    {
        $this->requireDroit('UTIL_GROUPE_CRE');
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
                $this->flash('success', 'Groupe restauré avec succès.');
            }
        } catch (\Throwable $e) {
            $this->flash('error', $e->getMessage());
        }
        $this->redirect('/groupes');
    }

    /** Afficher les droits d'un groupe (AJAX) */
    public function droits(): void
    {
        $this->requireDroit('UTIL_DROITS_AFF');
        $id     = (int)($_GET['id'] ?? 0);
        $droits = $this->model->getDroits($id);
        $this->json(['droits' => $droits]);
    }
}
