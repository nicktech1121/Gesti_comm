<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Fournisseurs (lecture depuis schéma structure)
 */
class Fournisseur extends Model
{
    protected string $table = 'structure.fournisseurs';

    public function actifs(): array
    {
        return $this->db->fetchAll(
            "SELECT id, code, raison_sociale, telephone, email, solde
             FROM structure.fournisseurs
             WHERE est_actif = TRUE AND supprime_le IS NULL
             ORDER BY raison_sociale"
        );
    }
}

/**
 * Modèle – Produits (lecture depuis schéma structure)
 */
class Produit extends Model
{
    protected string $table = 'structure.produits';

    public function actifs(): array
    {
        return $this->db->fetchAll(
            "SELECT p.id, p.code, p.designation, p.prix_achat, p.prix_vente,
                    p.tva_taux, p.stock_actuel, p.stock_min, p.type_produit,
                    um.libelle AS unite, fp.libelle AS famille
             FROM structure.produits p
             LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
             JOIN structure.familles_produits fp ON fp.id = p.famille_id
             WHERE p.est_actif = TRUE AND p.supprime_le IS NULL
             ORDER BY fp.libelle, p.designation"
        );
    }

    public function alertesStock(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM structure.v_tableau_bord_stock
             WHERE etat_stock IN ('RUPTURE','CRITIQUE')
             ORDER BY etat_stock, designation"
        );
    }
}

/**
 * Modèle – Banques (lecture depuis schéma structure)
 */
class Banque extends Model
{
    protected string $table = 'structure.banques';

    public function actives(): array
    {
        return $this->db->fetchAll(
            "SELECT id, code, nom, solde
             FROM structure.banques
             WHERE est_actif = TRUE AND supprime_le IS NULL
             ORDER BY nom"
        );
    }
}

/**
 * Modèle – Bons d'entrée (lecture)
 */
class BonEntree extends Model
{
    protected string $table = 'approvisionnement.bons_entree';

    public function liste(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;
        $total  = (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM approvisionnement.bons_entree WHERE supprime_le IS NULL"
        )['n'];

        $data = $this->db->fetchAll("
            SELECT be.*, u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.bons_entree be
            JOIN utilisateurs.utilisateurs u ON u.id = be.utilisateur_id
            WHERE be.supprime_le IS NULL
            ORDER BY be.date_entree DESC
            LIMIT $perPage OFFSET $offset
        ");

        return [
            'data'         => $data,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => (int) ceil($total / $perPage),
        ];
    }

    public function detail(int $id): ?array
    {
        $be = $this->db->fetchOne("
            SELECT be.*, u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.bons_entree be
            JOIN utilisateurs.utilisateurs u ON u.id = be.utilisateur_id
            WHERE be.id = :id AND be.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$be) return null;

        $be['lignes'] = $this->db->fetchAll("
            SELECT lbe.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite
            FROM approvisionnement.lignes_bon_entree lbe
            JOIN structure.produits p ON p.id = lbe.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE lbe.bon_entree_id = :id
        ", [':id' => $id]);

        return $be;
    }
}

/**
 * Modèle – États / Rapports
 */
class EtatAchat extends Model
{
    protected string $table = 'approvisionnement.bons_reception';

    public function parJour(string $dateDebut, string $dateFin): array
    {
        return $this->db->fetchAll("
            SELECT * FROM approvisionnement.v_achats_par_jour
            WHERE date_achat BETWEEN :dd AND :df
        ", [':dd' => $dateDebut, ':df' => $dateFin]);
    }

    public function annuel(int $annee): array
    {
        return $this->db->fetchAll("
            SELECT * FROM approvisionnement.v_achats_annuel
            WHERE annee = :annee
            ORDER BY mois
        ", [':annee' => $annee]);
    }

    public function totalParJour(string $date): array
    {
        return $this->db->fetchAll("
            SELECT fournisseur,
                   SUM(quantite) AS total_qte,
                   SUM(montant_ht) AS total_ht
            FROM approvisionnement.v_achats_par_jour
            WHERE date_achat = :d
            GROUP BY fournisseur
            ORDER BY total_ht DESC
        ", [':d' => $date]);
    }
}
