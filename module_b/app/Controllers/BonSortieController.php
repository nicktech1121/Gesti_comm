<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{BonSortie, Produit};

class BonSortieController extends Controller
{
    private BonSortie $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new BonSortie();
    }

    public function index(): void
    {
        $this->requireDroit('VENTE_BS_CREATE');
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'motif'      => $this->get('motif', ''),
            'date_debut' => $this->get('date_debut', ''),
            'date_fin'   => $this->get('date_fin', ''),
        ];
        $result = $this->model->liste($page, 20, $filtres);

        $this->render('ventes/sortie/index', [
            'title'      => 'Bons de sortie (pertes / périmés)',
            'bons'       => $result['data'],
            'pagination' => $result,
            'filtres'    => $filtres,
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('VENTE_BS_CREATE');
        if ($this->isPost()) {
            try {
                $data = [
                    'date_sortie' => $this->post('date_sortie'),
                    'motif'       => $this->post('motif'),
                    'notes'       => $this->post('notes'),
                    'lignes'      => $this->buildLignes(),
                ];
                $id = $this->model->creer($data, $this->currentUserId());
                $this->flash('success', 'Bon de sortie enregistré – stock mis à jour.');
                $this->redirect(url('bonsortie', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }

        $this->render('ventes/sortie/form', [
            'title'    => 'Nouveau bon de sortie',
            'produits' => (new Produit())->tousActifs(),
        ]);
    }

    public function detail(): void
    {
        $id = (int)$this->get('id');
        $bs = $this->model->detail($id);
        if (!$bs) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('bonsortie', 'index')); }
        $this->render('ventes/sortie/detail', [
            'title' => 'Bon de sortie – ' . $bs['numero'],
            'bs'    => $bs,
        ]);
    }

    public function imprimer(): void
    {
        $this->requireDroit('VENTE_BS_PRINT');
        $bs = $this->model->detail((int)$this->get('id'));
        if (!$bs) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('bonsortie', 'index')); }
        $this->render('ventes/sortie/print', ['bs' => $bs], 'print');
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try {
            $this->model->softDelete((int)$this->get('id'), $this->currentUserId());
            $this->flash('success', 'Supprimé (corbeille).');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('bonsortie', 'index'));
    }

    private function buildLignes(): array
    {
        $lignes  = [];
        $pids    = $_POST['produit_id']      ?? [];
        $qtes    = $_POST['quantite']        ?? [];
        $vals    = $_POST['valeur_unitaire'] ?? [];
        foreach ($pids as $i => $pid) {
            if (empty($pid)) continue;
            $lignes[] = [
                'produit_id'     => (int)$pid,
                'quantite'       => (float)($qtes[$i] ?? 0),
                'valeur_unitaire'=> (float)($vals[$i] ?? 0),
            ];
        }
        return $lignes;
    }
}
