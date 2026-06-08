<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\{Produit, BonCommande, FactureFourn};

class DashboardController extends Controller
{
    public function index(): void
    {
        $produitModel  = new Produit();
        $bcModel       = new BonCommande();
        $ffModel       = new FactureFourn();

        $alertesStock = $produitModel->alertesStock();

        $bcEnAttente = $this->db->fetchOne("
            SELECT COUNT(*) AS n FROM approvisionnement.bons_commande
            WHERE statut IN ('CONFIRME','RECU_PARTIEL') AND supprime_le IS NULL
        ")['n'];

        $facturesNonReglees = $this->db->fetchOne("
            SELECT COUNT(*) AS n, COALESCE(SUM(montant_ttc - montant_regle), 0) AS total
            FROM approvisionnement.factures_fourn
            WHERE statut IN ('NON_REGLE','PARTIEL') AND supprime_le IS NULL
        ");

        $achatsJour = $this->db->fetchOne("
            SELECT COALESCE(SUM(lr.quantite_recue * lr.prix_unitaire), 0) AS total
            FROM approvisionnement.bons_reception br
            JOIN approvisionnement.lignes_reception lr ON lr.bon_reception_id = br.id
            WHERE DATE(br.date_reception) = CURRENT_DATE AND br.supprime_le IS NULL
        ");

        $achatsMois = $this->db->fetchOne("
            SELECT COALESCE(SUM(lr.quantite_recue * lr.prix_unitaire), 0) AS total
            FROM approvisionnement.bons_reception br
            JOIN approvisionnement.lignes_reception lr ON lr.bon_reception_id = br.id
            WHERE DATE_TRUNC('month', br.date_reception) = DATE_TRUNC('month', CURRENT_DATE)
              AND br.supprime_le IS NULL
        ");

        $this->render('approvisionnement/dashboard', [
            'title'             => 'Tableau de bord – Approvisionnement',
            'alertesStock'      => $alertesStock,
            'bcEnAttente'       => (int)$bcEnAttente,
            'facturesNonReglees'=> $facturesNonReglees,
            'achatsJour'        => $achatsJour['total'],
            'achatsMois'        => $achatsMois['total'],
        ]);
    }
}
