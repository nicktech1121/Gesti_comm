<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{FactureFourn, ReglementFourn, BonReception, Fournisseur, Banque};

class FactureFournController extends Controller
{
    private FactureFourn $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new FactureFourn();
    }

    public function index(): void
    {
        $page    = (int)$this->get('page', 1);
        $filtres = [
            'statut'         => $this->get('statut', ''),
            'fournisseur_id' => $this->get('fournisseur_id', ''),
        ];
        $result = $this->model->liste($page, 20, $filtres);

        $this->render('approvisionnement/facture/index', [
            'title'       => 'Factures fournisseur',
            'factures'    => $result['data'],
            'pagination'  => $result,
            'filtres'     => $filtres,
            'fournisseurs'=> (new Fournisseur())->actifs(),
        ]);
    }

    /** Créer facture depuis une réception */
    public function creer(): void
    {
        $brId = (int)$this->get('br_id');
        $br   = (new BonReception())->detail($brId);
        if (!$br || $br['statut'] !== 'VALIDE') {
            $this->flash('warning', 'Réception introuvable ou non validée.');
            $this->redirect(url('bonreception', 'index'));
        }

        if ($this->isPost()) {
            try {
                $data = [
                    'date_facture'  => $this->post('date_facture'),
                    'date_echeance' => $this->post('date_echeance'),
                    'notes'         => $this->post('notes'),
                ];
                $id = $this->model->creerDepuisReception($brId, $data, $this->currentUserId());
                $this->flash('success', 'Facture créée.');
                $this->redirect(url('facturefournisseur', 'detail', ['id' => $id]));
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }

        // Récupérer les lignes de réception pour les afficher dans la vue
        $lignesBr = $this->db->fetchAll("
            SELECT lr.*, p.designation, p.code AS code_produit,
                   (lr.quantite_recue * lr.prix_unitaire) AS montant_ht,
                   (lr.quantite_recue * lr.prix_unitaire * lr.tva_taux / 100) AS montant_tva,
                   (lr.quantite_recue * lr.prix_unitaire * (1 + lr.tva_taux/100)) AS montant_ttc
            FROM approvisionnement.lignes_reception lr
            JOIN structure.produits p ON p.id = lr.produit_id
            WHERE lr.bon_reception_id = :id
        ", [':id' => $brId]);

        $totHt  = array_sum(array_column($lignesBr, 'montant_ht'));
        $totTtc = array_sum(array_column($lignesBr, 'montant_ttc'));

        $this->render('approvisionnement/facture/form', [
            'title'   => 'Créer facture – ' . $br['numero'],
            'br'      => $br,
            'lignesBr'=> $lignesBr,
            'totHt'   => $totHt,
            'totTtc'  => $totTtc,
        ]);
    }

    public function detail(): void
    {
        $id      = (int)$this->get('id');
        $facture = $this->model->detail($id);
        if (!$facture) { $this->flash('danger', 'Facture introuvable.'); $this->redirect(url('facturefournisseur', 'index')); }

        $this->render('approvisionnement/facture/detail', [
            'title'   => 'Facture – ' . $facture['numero'],
            'facture' => $facture,
            'banques' => (new Banque())->actives(),
        ]);
    }

    /** Régler une facture */
    public function regler(): void
    {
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
                (new ReglementFourn())->regler($id, $data, $this->currentUserId());
                $this->flash('success', 'Règlement enregistré.');
            } catch (\Throwable $e) {
                $this->flash('danger', $e->getMessage());
            }
        }
        $this->redirect(url('facturefournisseur', 'detail', ['id' => $id]));
    }

    public function imprimer(): void
    {
        $this->requireDroit('APPRO_FACT_PRINT');
        $facture = $this->model->detail((int)$this->get('id'));
        if (!$facture) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('facturefournisseur', 'index')); }
        $this->render('approvisionnement/facture/print', ['facture' => $facture], 'print');
    }

    public function imprimerRecu(): void
    {
        $this->requireDroit('APPRO_RECU_PRINT');
        $reglementId = (int)$this->get('reglement_id');
        $reglement = $this->db->fetchOne("
            SELECT rf.*, ff.numero AS facture_numero,
                   f.raison_sociale AS fournisseur_nom,
                   b.nom AS banque_nom,
                   u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.reglements_fourn rf
            JOIN approvisionnement.factures_fourn ff ON ff.id = rf.facture_id
            JOIN structure.fournisseurs f ON f.id = rf.fournisseur_id
            LEFT JOIN structure.banques b ON b.id = rf.banque_id
            JOIN utilisateurs.utilisateurs u ON u.id = rf.utilisateur_id
            WHERE rf.id = :id
        ", [':id' => $reglementId]);
        if (!$reglement) { $this->flash('danger', 'Introuvable.'); $this->redirect(url('facturefournisseur', 'index')); }
        $this->render('approvisionnement/facture/recu_print', ['reglement' => $reglement], 'print');
    }
}
