<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{Client, CategorieClient};

class ClientController extends Controller
{
    private Client $model;
    public function __construct() { parent::__construct(); $this->model = new Client(); }

    public function index(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $page    = (int)$this->get('page', 1);
        $filtres = ['categorie_id' => $this->get('categorie_id',''), 'search' => $this->get('search','')];
        $result  = $this->model->liste($page, 20, $filtres);
        $this->render('structure/client/index', [
            'title' => 'Clients', 'clients' => $result['data'],
            'pagination' => $result, 'filtres' => $filtres,
            'categories' => (new CategorieClient())->toutes(),
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('STRUCT_CLIENT_CRE');
        if ($this->isPost()) {
            try {
                $this->model->creer($_POST, $this->currentUserId());
                $this->flash('success', 'Client créé.');
                $this->redirect(url('client', 'index'));
            } catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        }
        $this->render('structure/client/form', [
            'title' => 'Nouveau client', 'client' => null,
            'categories' => (new CategorieClient())->toutes(),
        ]);
    }

    public function modifier(): void
    {
        $this->requireDroit('STRUCT_CLIENT_CRE');
        $id     = (int)$this->get('id');
        $client = $this->model->findById($id);
        if (!$client) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('client', 'index')); }
        if ($this->isPost()) {
            try {
                $this->model->modifier($id, $_POST);
                $this->flash('success', 'Client modifié.');
                $this->redirect(url('client', 'index'));
            } catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        }
        $this->render('structure/client/form', [
            'title' => 'Modifier – ' . $client['raison_sociale'], 'client' => $client,
            'categories' => (new CategorieClient())->toutes(),
        ]);
    }

    public function categories(): void
    {
        $this->requireDroit('STRUCT_CLIENT_CRE');
        $cats = (new CategorieClient())->toutes();
        if ($this->isPost()) {
            try {
                $id = (int)$this->post('edit_id');
                $data = [
                    'code'        => $this->post('code'),
                    'libelle'     => $this->post('libelle'),
                    'remise_taux' => $this->post('remise_taux'),
                    'description' => $this->post('description'),
                    'est_actif'   => $this->post('est_actif'),
                ];
                $catModel = new CategorieClient();
                if ($id > 0) { $catModel->modifier($id, $data); $this->flash('success', 'Catégorie modifiée.'); }
                else         { $catModel->creer($data);          $this->flash('success', 'Catégorie créée.'); }
                $this->redirect(url('client', 'categories'));
            } catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        }
        $this->render('structure/client/categories', ['title' => 'Catégories clients', 'categories' => $cats]);
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try { $this->model->softDelete((int)$this->get('id'), $this->currentUserId()); $this->flash('success', 'Client supprimé.'); }
        catch (\Throwable $e) { $this->flash('danger', $e->getMessage()); }
        $this->redirect(url('client', 'index'));
    }

    public function imprimer(): void
    {
        $this->requireDroit('STRUCT_LISTES');
        $clients = $this->db->fetchAll("
            SELECT c.*, cat.libelle AS categorie
            FROM structure.clients c
            LEFT JOIN structure.categories_clients cat ON cat.id = c.categorie_id
            WHERE c.supprime_le IS NULL ORDER BY c.raison_sociale
        ");
        $this->render('structure/client/print', ['clients' => $clients], 'print');
    }
}
