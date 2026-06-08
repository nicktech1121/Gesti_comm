<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{EntreeDon, Produit};

class EntreeDonController extends Controller
{
    private EntreeDon $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new EntreeDon();
    }

    public function index(): void
    {
        $this->requireDroit('APPRO_DON_CREATE');
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'date_debut' => $this->get('date_debut', ''),
            'date_fin'   => $this->get('date_fin', ''),
        ];
        $result = $this->model->liste($page, 20, $filtres);

        $this->render('approvisionnement/don/index', [
            'title'      => 'Entrées par don',
            'dons'       => $result['data'],
            'pagination' => $result,
            'filtres'    => $filtres,
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('APPRO_DON_CREATE');

        if ($this->isPost()) {
            try {
                $data = [
                    'produit_id'      => (int)$this->post('produit_id'),
                    'donateur'        => $this->post('donateur'),
                    'date_entree'     => $this->post('date_entree'),
                    'quantite'        => (float)$this->post('quantite'),
                    'valeur_unitaire' => (float)$this->post('valeur_unitaire'),
                    'date_expiration' => $this->post('date_expiration') ?: null,
                    'lot'             => $this->post('lot'),
                    'notes'           => $this->post('notes'),
                ];
                $id = $this->model->creer($data, $this->currentUserId());
                $this->flash('success', 'Entrée par don enregistrée – stock mis à jour.');
                $this->redirect(url('entreedon', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }

        $this->render('approvisionnement/don/form', [
            'title'    => 'Nouvelle entrée par don',
            'produits' => (new Produit())->actifs(),
        ]);
    }

    public function detail(): void
    {
        $id  = (int)$this->get('id');
        $don = $this->model->detail($id);
        if (!$don) {
            $this->flash('danger', 'Introuvable.');
            $this->redirect(url('entreedon', 'index'));
        }

        $this->render('approvisionnement/don/detail', [
            'title' => 'Don – ' . $don['numero'],
            'don'   => $don,
        ]);
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try {
            $this->model->softDelete((int)$this->get('id'), $this->currentUserId());
            $this->flash('success', 'Entrée supprimée.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('entreedon', 'index'));
    }
}
