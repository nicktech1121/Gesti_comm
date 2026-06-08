<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{BonCommande, Fournisseur, Produit};

class BonCommandeController extends Controller
{
    private BonCommande $model;
    private Fournisseur $fournisseurModel;
    private Produit     $produitModel;

    public function __construct()
    {
        parent::__construct();
        $this->model            = new BonCommande();
        $this->fournisseurModel = new Fournisseur();
        $this->produitModel     = new Produit();
    }

    /** Liste des bons de commande */
    public function index(): void
    {
        $this->requireDroit('APPRO_BC_CREATE'); // au moins droit de lecture module

        $page    = (int)$this->get('page', 1);
        $filtres = [
            'statut'        => $this->get('statut', ''),
            'fournisseur_id'=> $this->get('fournisseur_id', ''),
            'date_debut'    => $this->get('date_debut', ''),
            'date_fin'      => $this->get('date_fin', ''),
        ];

        $result       = $this->model->liste($page, 20, $filtres);
        $fournisseurs = $this->fournisseurModel->actifs();

        $this->render('approvisionnement/bc/index', [
            'title'        => 'Bons de commande fournisseur',
            'bons'         => $result['data'],
            'pagination'   => $result,
            'filtres'      => $filtres,
            'fournisseurs' => $fournisseurs,
        ]);
    }

    /** Formulaire création */
    public function creer(): void
    {
        $this->requireDroit('APPRO_BC_CREATE');

        if ($this->isPost()) {
            try {
                $data   = $this->buildFormData();
                $id     = $this->model->creer($data, $this->currentUserId());
                $this->flash('success', 'Bon de commande créé avec succès.');
                $this->redirect(url('boncommande', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }

        $this->render('approvisionnement/bc/form', [
            'title'        => 'Nouveau bon de commande',
            'bc'           => null,
            'fournisseurs' => $this->fournisseurModel->actifs(),
            'produits'     => $this->produitModel->actifs(),
        ]);
    }

    /** Formulaire modification */
    public function modifier(): void
    {
        $this->requireDroit('APPRO_BC_EDIT');
        $id = (int)$this->get('id');
        $bc = $this->model->detail($id);

        if (!$bc) {
            $this->flash('danger', 'Bon de commande introuvable.');
            $this->redirect(url('boncommande', 'index'));
        }

        if ($bc['statut'] !== 'BROUILLON') {
            $this->flash('warning', 'Seuls les brouillons peuvent être modifiés.');
            $this->redirect(url('boncommande', 'detail', ['id' => $id]));
        }

        if ($this->isPost()) {
            try {
                $data = $this->buildFormData();
                $this->model->modifier($id, $data);
                $this->flash('success', 'Bon de commande modifié.');
                $this->redirect(url('boncommande', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', 'Erreur : ' . $e->getMessage());
            }
        }

        $this->render('approvisionnement/bc/form', [
            'title'        => 'Modifier bon de commande – ' . $bc['numero'],
            'bc'           => $bc,
            'fournisseurs' => $this->fournisseurModel->actifs(),
            'produits'     => $this->produitModel->actifs(),
        ]);
    }

    /** Détail d'un BC */
    public function detail(): void
    {
        $id = (int)$this->get('id');
        $bc = $this->model->detail($id);

        if (!$bc) {
            $this->flash('danger', 'Bon de commande introuvable.');
            $this->redirect(url('boncommande', 'index'));
        }

        $this->render('approvisionnement/bc/detail', [
            'title' => 'Bon de commande – ' . $bc['numero'],
            'bc'    => $bc,
        ]);
    }

    /** Confirmer un BC */
    public function confirmer(): void
    {
        $this->requireDroit('APPRO_BC_EDIT');
        $id = (int)$this->get('id');
        try {
            $this->model->confirmer($id);
            $this->flash('success', 'Bon de commande confirmé.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('boncommande', 'detail', ['id' => $id]));
    }

    /** Annuler un BC */
    public function annuler(): void
    {
        $this->requireDroit('APPRO_BC_EDIT');
        $id = (int)$this->get('id');
        try {
            $this->model->annuler($id, $this->currentUserId());
            $this->flash('success', 'Bon de commande annulé.');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('boncommande', 'index'));
    }

    /** Impression BC */
    public function imprimer(): void
    {
        $this->requireDroit('APPRO_BC_PRINT');
        $id = (int)$this->get('id');
        $bc = $this->model->detail($id);

        if (!$bc) {
            $this->flash('danger', 'Bon de commande introuvable.');
            $this->redirect(url('boncommande', 'index'));
        }

        $this->render('approvisionnement/bc/print', ['bc' => $bc], 'print');
    }

    /** Suppression logique */
    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        $id = (int)$this->get('id');
        try {
            $this->model->softDelete($id, $this->currentUserId());
            $this->flash('success', 'Bon de commande supprimé (corbeille).');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('boncommande', 'index'));
    }

    // -----------------------------------------------------------------------
    private function buildFormData(): array
    {
        $lignes = [];
        $pids   = $_POST['produit_id']    ?? [];
        $qtes   = $_POST['quantite_cmd']  ?? [];
        $prix   = $_POST['prix_unitaire'] ?? [];
        $tvas   = $_POST['tva_taux']      ?? [];

        foreach ($pids as $i => $pid) {
            if (empty($pid)) continue;
            $lignes[] = [
                'produit_id'   => (int)$pid,
                'quantite_cmd' => (float)($qtes[$i] ?? 0),
                'prix_unitaire'=> (float)($prix[$i] ?? 0),
                'tva_taux'     => (float)($tvas[$i] ?? 0),
            ];
        }

        return [
            'fournisseur_id' => (int)$this->post('fournisseur_id'),
            'date_commande'  => $this->post('date_commande'),
            'date_livraison' => $this->post('date_livraison'),
            'notes'          => $this->post('notes'),
            'lignes'         => $lignes,
        ];
    }
}
