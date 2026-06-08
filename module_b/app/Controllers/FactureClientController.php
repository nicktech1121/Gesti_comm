<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{FactureClient, ReglementClient, BonLivraisonClient, Client, Banque};

class FactureClientController extends Controller
{
    private FactureClient $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new FactureClient();
    }

    public function index(): void
    {
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'statut'     => $this->get('statut', ''),
            'client_id'  => $this->get('client_id', ''),
            'type_vente' => $this->get('type_vente', ''),
            'date_debut' => $this->get('date_debut', ''),
            'date_fin'   => $this->get('date_fin', ''),
        ];
        $result = $this->model->liste($page, 20, $filtres);

        $this->render('ventes/facture/index', [
            'title'      => 'Factures client',
            'factures'   => $result['data'],
            'pagination' => $result,
            'filtres'    => $filtres,
            'clients'    => (new Client())->actifs(),
        ]);
    }

    public function creer(): void
    {
        $this->requireDroit('VENTE_FACT_CREATE');
        $blId = (int)$this->get('bl_id');
        $bl   = (new BonLivraisonClient())->detail($blId);
        if (!$bl || $bl['statut'] !== 'LIVRE') {
            $this->flash('warning', 'Bon de livraison introuvable ou non validé.');
            $this->redirect(url('bonlivraisonclient', 'index'));
        }

        // Récupérer lignes pour affichage
        $lignesBl = $this->db->fetchAll("
            SELECT ll.*, p.designation, p.code AS code_produit,
                   (ll.quantite_livree * ll.prix_unitaire * (1 - ll.remise_taux/100)) AS montant_ht,
                   (ll.quantite_livree * ll.prix_unitaire * (1 - ll.remise_taux/100) * ll.tva_taux/100) AS montant_tva,
                   (ll.quantite_livree * ll.prix_unitaire * (1 - ll.remise_taux/100) * (1 + ll.tva_taux/100)) AS montant_ttc
            FROM ventes.lignes_livraison_client ll
            JOIN structure.produits p ON p.id = ll.produit_id
            WHERE ll.bon_livraison_id = :id
        ", [':id' => $blId]);

        $totHt  = array_sum(array_column($lignesBl, 'montant_ht'));
        $totTtc = array_sum(array_column($lignesBl, 'montant_ttc'));

        if ($this->isPost()) {
            try {
                $data = [
                    'date_facture'  => $this->post('date_facture'),
                    'date_echeance' => $this->post('date_echeance'),
                    'type_vente'    => $this->post('type_vente'),
                    'notes'         => $this->post('notes'),
                ];
                $id = $this->model->creerDepuisLivraison($blId, $data, $this->currentUserId());
                $this->flash('success', 'Facture créée.');
                $this->redirect(url('factureclient', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }

        $this->render('ventes/facture/form', [
            'title'    => 'Créer facture – ' . $bl['numero'],
            'bl'       => $bl,
            'lignesBl' => $lignesBl,
            'totHt'    => $totHt,
            'totTtc'   => $totTtc,
        ]);
    }

    public function detail(): void
    {
        $id      = (int)$this->get('id');
        $facture = $this->model->detail($id);
        if (!$facture) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('factureclient', 'index')); }

        $this->render('ventes/facture/detail', [
            'title'   => 'Facture – ' . $facture['numero'],
            'facture' => $facture,
            'banques' => (new Banque())->actives(),
        ]);
    }

    public function regler(): void
    {
        $this->requireDroit('VENTE_FACT_REGL');
        $id = (int)$this->get('id');
        if ($this->isPost()) {
            try {
                $data = [
                    'date_reglement' => $this->post('date_reglement'),
                    'mode_paiement'  => $this->post('mode_paiement'),
                    'montant'        => (float)$this->post('montant'),
                    'banque_id'      => (int)$this->post('banque_id') ?: null,
                    'reference'      => $this->post('reference'),
                ];
                (new ReglementClient())->regler($id, $data, $this->currentUserId());
                $this->flash('success', 'Règlement enregistré – reçu généré automatiquement.');
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }
        $this->redirect(url('factureclient', 'detail', ['id' => $id]));
    }

    public function imprimer(): void
    {
        $this->requireDroit('VENTE_FACT_PRINT');
        $facture = $this->model->detail((int)$this->get('id'));
        if (!$facture) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('factureclient', 'index')); }
        $this->render('ventes/facture/print', ['facture' => $facture], 'print');
    }

    public function imprimerRecu(): void
    {
        $reglementId = (int)$this->get('reglement_id');
        $recu = (new ReglementClient())->detailRecu($reglementId);
        if (!$recu) { $this->flash('danger', 'Reçu introuvable.'); $this->redirect(url('factureclient', 'index')); }
        $this->render('ventes/facture/recu_print', ['recu' => $recu], 'print');
    }

    public function supprimer(): void
    {
        $this->requireDroit('AUDIT_DELETE');
        try {
            $this->model->softDelete((int)$this->get('id'), $this->currentUserId());
            $this->flash('success', 'Facture supprimée (corbeille).');
        } catch (\Throwable $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect(url('factureclient', 'index'));
    }
}
