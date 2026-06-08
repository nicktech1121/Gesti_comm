<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Fournisseur;

class FournisseurController extends Controller
{
    private Fournisseur $model;
    public function __construct() { parent::__construct(); $this->model = new Fournisseur(); }

    public function index(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $page   = (int)$this->get('page', 1);
        $search = $this->get('search', '');
        $result = $this->model->liste($page, 20, $search);
        $this->render('structure/fournisseur/index', [
            'title'        => 'Fournisseurs', 'fournisseurs' => $result['data'],
            'pagination'   => $result, 'search' => $search,
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('STRUCT_FOURN_CRE');
        if ($this->isPost()) {
            try {
                $this->model->creer($_POST, $this->currentUserId());
                $this->flash('success', 'Fournisseur créé.');
                $this->redirect(url('fournisseur', 'index'));
            } catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        }
        $this->render('structure/fournisseur/form', ['title' => 'Nouveau fournisseur', 'fourn' => null]);
    }

    public function modifier(): void
    {
        $this->requireDroit('STRUCT_FOURN_CRE');
        $id    = (int)$this->get('id');
        $fourn = $this->model->findById($id);
        if (!$fourn) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('fournisseur', 'index')); }
        if ($this->isPost()) {
            try {
                $this->model->modifier($id, $_POST);
                $this->flash('success', 'Fournisseur modifié.');
                $this->redirect(url('fournisseur', 'index'));
            } catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        }
        $this->render('structure/fournisseur/form', [
            'title' => 'Modifier – ' . $fourn['raison_sociale'], 'fourn' => $fourn,
        ]);
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try { $this->model->softDelete((int)$this->get('id'), $this->currentUserId()); $this->flash('success', 'Supprimé.'); }
        catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        $this->redirect(url('fournisseur', 'index'));
    }

    public function imprimer(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $fournisseurs = $this->model->findAll('raison_sociale');
        $this->render('structure/fournisseur/print', ['fournisseurs' => $fournisseurs], 'print');
    }
}
