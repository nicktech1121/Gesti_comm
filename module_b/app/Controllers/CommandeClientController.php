<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{CommandeClient, Client, Produit};

class CommandeClientController extends Controller
{
    private CommandeClient $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new CommandeClient();
    }

    public function index(): void
    {
        $this->requireDroit('VENTE_CC_CREATE');
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'statut'     => $this->get('statut', ''),
            'client_id'  => $this->get('client_id', ''),
            'date_debut' => $this->get('date_debut', ''),
            'date_fin'   => $this->get('date_fin', ''),
        ];
        $result  = $this->model->liste($page, 20, $filtres);

        $this->render('ventes/commande/index', [
            'title'      => 'Commandes client',
            'commandes'  => $result['data'],
            'pagination' => $result,
            'filtres'    => $filtres,
            'clients'    => (new Client())->actifs(),
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('VENTE_CC_CREATE');
        if ($this->isPost()) {
            try {
                $id = $this->model->creer($this->buildFormData(), $this->currentUserId());
                $this->flash('success', 'Commande créée avec succès.');
                $this->redirect(url('commandeclient', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }
        $this->render('ventes/commande/form', [
            'title'    => 'Nouvelle commande client',
            'cc'       => null,
            'clients'  => (new Client())->actifs(),
            'produits' => (new Produit())->actifs(),
        ]);
    }

    public function modifier(): void
    {
        $this->requireDroit('VENTE_CC_CREATE');
        $id = (int)$this->get('id');
        $cc = $this->model->detail($id);
        if (!$cc) { $this->flash('danger', 'Commande introuvable.'); $this->redirect(url('commandeclient', 'index')); }
        if (!in_array($cc['statut'], ['BROUILLON', 'CONFIRME'])) {
            $this->flash('warning', 'Cette commande ne peut plus être modifiée.');
            $this->redirect(url('commandeclient', 'detail', ['id' => $id]));
        }
        if ($this->isPost()) {
            try {
                $this->model->modifier($id, $this->buildFormData());
                $this->flash('success', 'Commande modifiée.');
                $this->redirect(url('commandeclient', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }
        $this->render('ventes/commande/form', [
            'title'    => 'Modifier commande – ' . $cc['numero'],
            'cc'       => $cc,
            'clients'  => (new Client())->actifs(),
            'produits' => (new Produit())->actifs(),
        ]);
    }

    public function detail(): void
    {
        $id = (int)$this->get('id');
        $cc = $this->model->detail($id);
        if (!$cc) { $this->flash('danger', 'Commande introuvable.'); $this->redirect(url('commandeclient', 'index')); }
        $this->render('ventes/commande/detail', [
            'title' => 'Commande – ' . $cc['numero'],
            'cc'    => $cc,
        ]);
    }

    public function confirmer(): void
    {
        $this->requireDroit('VENTE_CC_CREATE');
        $id = (int)$this->get('id');
        if ($this->model->confirmer($id)) {
            $this->flash('success', 'Commande confirmée.');
        } else {
            $this->flash('warning', 'Impossible de confirmer (statut incorrect).');
        }
        $this->redirect(url('commandeclient', 'detail', ['id' => $id]));
    }

    public function annuler(): void
    {
        $this->requireDroit('VENTE_CC_CREATE');
        $id = (int)$this->get('id');
        if ($this->model->annuler($id)) {
            $this->flash('success', 'Commande annulée.');
        } else {
            $this->flash('warning', 'Impossible d\'annuler.');
        }
        $this->redirect(url('commandeclient', 'index'));
    }

    public function imprimer(): void
    {
        $this->requireDroit('VENTE_CC_PRINT');
        $cc = $this->model->detail((int)$this->get('id'));
        if (!$cc) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('commandeclient', 'index')); }
        $this->render('ventes/commande/print', ['cc' => $cc], 'print');
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try {
            $this->model->softDelete((int)$this->get('id'), $this->currentUserId());
            $this->flash('success', 'Commande supprimée (corbeille).');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('commandeclient', 'index'));
    }

    private function buildFormData(): array
    {
        $lignes = [];
        $pids   = $_POST['produit_id']    ?? [];
        $qtes   = $_POST['quantite_cmd']  ?? [];
        $prix   = $_POST['prix_unitaire'] ?? [];
        $tvas   = $_POST['tva_taux']      ?? [];
        $remises= $_POST['remise_taux']   ?? [];
        foreach ($pids as $i => $pid) {
            if (empty($pid)) continue;
            $lignes[] = [
                'produit_id'   => (int)$pid,
                'quantite_cmd' => (float)($qtes[$i]    ?? 0),
                'prix_unitaire'=> (float)($prix[$i]    ?? 0),
                'tva_taux'     => (float)($tvas[$i]    ?? 0),
                'remise_taux'  => (float)($remises[$i] ?? 0),
            ];
        }
        return [
            'client_id'      => (int)$this->post('client_id'),
            'date_commande'  => $this->post('date_commande'),
            'date_livraison' => $this->post('date_livraison'),
            'notes'          => $this->post('notes'),
            'lignes'         => $lignes,
        ];
    }
}
