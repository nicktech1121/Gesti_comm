<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{BonLivraisonClient, CommandeClient, Client, Produit};

class BonLivraisonClientController extends Controller
{
    private BonLivraisonClient $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new BonLivraisonClient();
    }

    public function index(): void
    {
        $this->requireDroit('VENTE_BL_CREATE');
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'statut'     => $this->get('statut', ''),
            'client_id'  => $this->get('client_id', ''),
            'date_debut' => $this->get('date_debut', ''),
            'date_fin'   => $this->get('date_fin', ''),
        ];
        $result = $this->model->liste($page, 20, $filtres);

        $this->render('ventes/livraison/index', [
            'title'      => 'Bons de livraison client',
            'bons'       => $result['data'],
            'pagination' => $result,
            'filtres'    => $filtres,
            'clients'    => (new Client())->actifs(),
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('VENTE_BL_CREATE');
        $ccId = (int)$this->get('cc_id', 0);
        $cc   = $ccId ? (new CommandeClient())->detail($ccId) : null;

        if ($this->isPost()) {
            try {
                $data = $this->buildFormData();
                $id   = $this->model->creer($data, $this->currentUserId());
                $this->flash('success', 'Bon de livraison créé.');
                $this->redirect(url('bonlivraisonclient', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }

        $this->render('ventes/livraison/form', [
            'title'    => 'Nouveau bon de livraison',
            'cc'       => $cc,
            'clients'  => (new Client())->actifs(),
            'produits' => (new Produit())->actifs(),
        ]);
    }

    public function detail(): void
    {
        $id = (int)$this->get('id');
        $bl = $this->model->detail($id);
        if (!$bl) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('bonlivraisonclient', 'index')); }
        $this->render('ventes/livraison/detail', [
            'title' => 'Bon de livraison – ' . $bl['numero'],
            'bl'    => $bl,
        ]);
    }

    public function valider(): void
    {
        $this->requireDroit('VENTE_BL_CREATE');
        $id = (int)$this->get('id');
        try {
            $this->model->valider($id, $this->currentUserId());
            $this->flash('success', 'Livraison validée – stock mis à jour.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('bonlivraisonclient', 'detail', ['id' => $id]));
    }

    public function imprimer(): void
    {
        $this->requireDroit('VENTE_BL_PRINT');
        $bl = $this->model->detail((int)$this->get('id'));
        if (!$bl) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('bonlivraisonclient', 'index')); }
        $this->render('ventes/livraison/print', ['bl' => $bl], 'print');
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try {
            $this->model->softDelete((int)$this->get('id'), $this->currentUserId());
            $this->flash('success', 'Bon de livraison supprimé.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('bonlivraisonclient', 'index'));
    }

    private function buildFormData(): array
    {
        $lignes = [];
        $pids   = $_POST['produit_id']       ?? [];
        $qtes   = $_POST['quantite_livree']  ?? [];
        $prix   = $_POST['prix_unitaire']    ?? [];
        $tvas   = $_POST['tva_taux']         ?? [];
        $remises= $_POST['remise_taux']      ?? [];
        foreach ($pids as $i => $pid) {
            if (empty($pid)) continue;
            $lignes[] = [
                'produit_id'     => (int)$pid,
                'quantite_livree'=> (float)($qtes[$i]    ?? 0),
                'prix_unitaire'  => (float)($prix[$i]    ?? 0),
                'tva_taux'       => (float)($tvas[$i]    ?? 0),
                'remise_taux'    => (float)($remises[$i] ?? 0),
            ];
        }
        return [
            'commande_id'    => (int)$this->post('commande_id') ?: null,
            'client_id'      => (int)$this->post('client_id'),
            'date_livraison' => $this->post('date_livraison'),
            'notes'          => $this->post('notes'),
            'lignes'         => $lignes,
        ];
    }
}
