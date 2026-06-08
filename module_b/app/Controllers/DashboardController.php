<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\EtatVente;
use App\Models\Produit;

class DashboardController extends Controller
{
    public function index(): void
    {
        $etat     = new EtatVente();
        $produit  = new Produit();

        $kpi          = $etat->kpiDashboard();
        $alertesStock = $produit->alertesStock();

        $dernieresVentes = $this->db->fetchAll("
            SELECT fc.numero, c.raison_sociale AS client, fc.montant_ttc,
                   fc.statut, fc.date_facture
            FROM ventes.factures_client fc
            JOIN structure.clients c ON c.id = fc.client_id
            WHERE fc.supprime_le IS NULL
            ORDER BY fc.date_facture DESC, fc.id DESC
            LIMIT 8
        ");

        $this->render('ventes/dashboard', [
            'title'          => 'Tableau de bord – Ventes',
            'kpi'            => $kpi,
            'alertesStock'   => $alertesStock,
            'dernieresVentes'=> $dernieresVentes,
        ]);
    }
}
