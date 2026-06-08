<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{BonReception, BonCommande, Fournisseur, Produit};

class BonReceptionController extends Controller
{
    private BonReception $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new BonReception();
    }

    public function index(): void
    {
        $this->requireDroit('APPRO_BR_CREATE');
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'statut'         => $this->get('statut', ''),
            'fournisseur_id' => $this->get('fournisseur_id', ''),
            'date_debut'     => $this->get('date_debut', ''),
            'date_fin'       => $this->get('date_fin', ''),
        ];
        $result = $this->model->liste($page, 20, $filtres);

        $this->render('approvisionnement/br/index', [
            'title'       => 'Bons de réception',
            'bons'        => $result['data'],
            'pagination'  => $result,
            'filtres'     => $filtres,
            'fournisseurs'=> (new Fournisseur())->actifs(),
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('APPRO_BR_CREATE');
        $bcId = (int)$this->get('bc_id', 0);
        $bc   = $bcId ? (new BonCommande())->detail($bcId) : null;

        if ($this->isPost()) {
            try {
                $data = $this->buildFormData();
                $id   = $this->model->creer($data, $this->currentUserId());
                $this->flash('success', 'Bon de réception créé.');
                $this->redirect(url('bonreception', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }

        $this->render('approvisionnement/br/form', [
            'title'        => 'Nouvelle réception',
            'bc'           => $bc,
            'fournisseurs' => (new Fournisseur())->actifs(),
            'produits'     => (new Produit())->actifs(),
        ]);
    }

    public function detail(): void
    {
        $id = (int)$this->get('id');
        $br = $this->model->detail($id);
        if (!$br) { $this->flash('danger', 'Réception introuvable.'); $this->redirect(url('bonreception', 'index')); }

        $this->render('approvisionnement/br/detail', [
            'title' => 'Bon de réception – ' . $br['numero'],
            'br'    => $br,
        ]);
    }

    public function valider(): void
    {
        $this->requireDroit('APPRO_BR_CREATE');
        $id = (int)$this->get('id');
        try {
            $this->model->valider($id, $this->currentUserId());
            $this->flash('success', 'Réception validée – stock mis à jour.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('bonreception', 'detail', ['id' => $id]));
    }

    public function imprimer(): void
    {
        $this->requireDroit('APPRO_BR_PRINT');
        $br = $this->model->detail((int)$this->get('id'));
        if (!$br) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('bonreception', 'index')); }
        $this->render('approvisionnement/br/print', ['br' => $br], 'print');
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        $id = (int)$this->get('id');
        try {
            $this->model->softDelete($id, $this->currentUserId());
            $this->flash('success', 'Réception supprimée.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('bonreception', 'index'));
    }

    private function buildFormData(): array
    {
        $lignes = [];
        $pids  = $_POST['produit_id']     ?? [];
        $qtes  = $_POST['quantite_recue'] ?? [];
        $prix  = $_POST['prix_unitaire']  ?? [];
        $tvas  = $_POST['tva_taux']       ?? [];
        $lots  = $_POST['lot']            ?? [];
        $exps  = $_POST['date_expiration']?? [];

        foreach ($pids as $i => $pid) {
            if (empty($pid)) continue;
            $lignes[] = [
                'produit_id'     => (int)$pid,
                'quantite_recue' => (float)($qtes[$i] ?? 0),
                'prix_unitaire'  => (float)($prix[$i] ?? 0),
                'tva_taux'       => (float)($tvas[$i] ?? 0),
                'lot'            => $lots[$i] ?? null,
                'date_expiration'=> $exps[$i] ?? null,
            ];
        }

        return [
            'bon_commande_id' => (int)$this->post('bon_commande_id') ?: null,
            'fournisseur_id'  => (int)$this->post('fournisseur_id'),
            'date_reception'  => $this->post('date_reception'),
            'notes'           => $this->post('notes'),
            'lignes'          => $lignes,
        ];
    }
}
