<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\FamilleProduit;

class FamilleProduitController extends Controller
{
    private FamilleProduit $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new FamilleProduit();
    }

    public function index(): void
    {
        $this->requireDroit('STRUCT_FAMILLE_CRE');
        $page   = (int)$this->get('page', 1);
        $search = $this->get('search', '');
        $result = $this->model->liste($page, 20, $search);

        $this->render('structure/famille/index', [
            'title'      => 'Familles de produits',
            'familles'   => $result['data'],
            'pagination' => $result,
            'search'     => $search,
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('STRUCT_FAMILLE_CRE');
        if ($this->isPost()) {
            try {
                $data = [
                    'code'        => $this->post('code'),
                    'libelle'     => $this->post('libelle'),
                    'description' => $this->post('description'),
                ];
                if ($this->model->codexiste($data['code'])) {
                    throw new \RuntimeException("Le code « {$data['code']} » existe déjà.");
                }
                $this->model->creer($data, $this->currentUserId());
                $this->flash('success', 'Famille créée avec succès.');
                $this->redirect(url('familleproduit', 'index'));
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }
        $this->render('structure/famille/form', [
            'title'   => 'Nouvelle famille de produits',
            'famille' => null,
        ]);
    }

    public function modifier(): void
    {
        $this->requireDroit('STRUCT_FAMILLE_CRE');
        $id      = (int)$this->get('id');
        $famille = $this->model->findById($id);
        if (!$famille) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('familleproduit', 'index')); }

        if ($this->isPost()) {
            try {
                $data = [
                    'code'        => $this->post('code'),
                    'libelle'     => $this->post('libelle'),
                    'description' => $this->post('description'),
                    'est_actif'   => $this->post('est_actif'),
                ];
                if ($this->model->codexiste($data['code'], $id)) {
                    throw new \RuntimeException("Le code « {$data['code']} » est déjà utilisé.");
                }
                $this->model->modifier($id, $data);
                $this->flash('success', 'Famille modifiée.');
                $this->redirect(url('familleproduit', 'index'));
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }
        $this->render('structure/famille/form', [
            'title'   => 'Modifier famille – ' . $famille['libelle'],
            'famille' => $famille,
        ]);
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try {
            $this->model->softDelete((int)$this->get('id'), $this->currentUserId());
            $this->flash('success', 'Famille supprimée (corbeille) – produits associés supprimés en cascade.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('familleproduit', 'index'));
    }
}
