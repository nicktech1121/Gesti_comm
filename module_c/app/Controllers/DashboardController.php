<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Produit;

class DashboardController extends Controller
{
    public function index(): void
    {
        $produitModel = new Produit();
        $alertes      = $produitModel->alertesStock();

        $stats = $this->db->fetchOne("
            SELECT
                (SELECT COUNT(*) FROM structure.familles_produits WHERE supprime_le IS NULL) AS nb_familles,
                (SELECT COUNT(*) FROM structure.produits        WHERE supprime_le IS NULL AND est_actif=TRUE) AS nb_produits,
                (SELECT COUNT(*) FROM structure.fournisseurs    WHERE supprime_le IS NULL AND est_actif=TRUE) AS nb_fournisseurs,
                (SELECT COUNT(*) FROM structure.clients         WHERE supprime_le IS NULL AND est_actif=TRUE) AS nb_clients,
                (SELECT COUNT(*) FROM structure.banques         WHERE supprime_le IS NULL AND est_actif=TRUE) AS nb_banques,
                (SELECT COALESCE(SUM(stock_actuel * prix_achat),0) FROM structure.produits WHERE supprime_le IS NULL) AS valeur_stock
        ");

        $derniersProduits = $this->db->fetchAll("
            SELECT p.code, p.designation, p.stock_actuel, p.stock_min,
                   fp.libelle AS famille,
                   CASE WHEN p.stock_actuel <= 0          THEN 'RUPTURE'
                        WHEN p.stock_actuel <= p.stock_min THEN 'CRITIQUE'
                        ELSE 'OK' END AS etat_stock
            FROM structure.produits p
            JOIN structure.familles_produits fp ON fp.id = p.famille_id
            WHERE p.supprime_le IS NULL AND p.est_actif = TRUE
            ORDER BY p.cree_le DESC LIMIT 6
        ");

        $this->render('structure/dashboard', [
            'title'           => 'Tableau de bord – Structure',
            'stats'           => $stats,
            'alertes'         => $alertes,
            'derniersProduits'=> $derniersProduits,
        ]);
    }
}
