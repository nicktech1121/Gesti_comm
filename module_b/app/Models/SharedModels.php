<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Bons de sortie (produits périmés / cassés / perdus)
 * Table : ventes.bons_sortie
 */
class BonSortie extends Model
{
    protected string $table = 'ventes.bons_sortie';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['bs.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['motif'])) {
            $where[]          = 'bs.motif = :motif';
            $params[':motif'] = $filtres['motif'];
        }
        if (!empty($filtres['date_debut'])) {
            $where[]       = 'bs.date_sortie >= :dd';
            $params[':dd'] = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]       = 'bs.date_sortie <= :df';
            $params[':df'] = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne("
            SELECT COUNT(*) AS n FROM ventes.bons_sortie bs WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT bs.*, u.nom || ' ' || u.prenom AS agent,
                   (SELECT COALESCE(SUM(lbs.quantite * lbs.valeur_unitaire),0)
                    FROM ventes.lignes_bon_sortie lbs WHERE lbs.bon_sortie_id = bs.id) AS valeur_totale
            FROM ventes.bons_sortie bs
            JOIN utilisateurs.utilisateurs u ON u.id = bs.utilisateur_id
            WHERE $whereSql
            ORDER BY bs.date_sortie DESC
            LIMIT $perPage OFFSET $offset
        ", $params);

        return [
            'data'         => $data,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => (int)ceil($total / $perPage),
        ];
    }

    public function detail(int $id): ?array
    {
        $bs = $this->db->fetchOne("
            SELECT bs.*, u.nom || ' ' || u.prenom AS agent
            FROM ventes.bons_sortie bs
            JOIN utilisateurs.utilisateurs u ON u.id = bs.utilisateur_id
            WHERE bs.id = :id AND bs.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$bs) return null;

        $bs['lignes'] = $this->db->fetchAll("
            SELECT lbs.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite
            FROM ventes.lignes_bon_sortie lbs
            JOIN structure.produits p        ON p.id = lbs.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE lbs.bon_sortie_id = :id
        ", [':id' => $id]);

        return $bs;
    }

    public function creer(array $data, int $userId): int
    {
        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('BON_SORTIE') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO ventes.bons_sortie
                    (numero, utilisateur_id, date_sortie, motif, notes)
                VALUES (:num, :uid, :ds, :motif, :notes)
            ", [
                ':num'   => $numero,
                ':uid'   => $userId,
                ':ds'    => $data['date_sortie'],
                ':motif' => $data['motif'],
                ':notes' => $data['notes'] ?: null,
            ]);

            foreach ($data['lignes'] as $ligne) {
                if (empty($ligne['produit_id']) || empty($ligne['quantite'])) continue;

                // Vérifier stock
                $produit = $this->db->fetchOne(
                    "SELECT stock_actuel, designation FROM structure.produits WHERE id = :id",
                    [':id' => $ligne['produit_id']]
                );
                if ((float)$produit['stock_actuel'] < (float)$ligne['quantite']) {
                    throw new \RuntimeException(
                        "Stock insuffisant pour « {$produit['designation']} »."
                    );
                }

                $this->db->execute("
                    INSERT INTO ventes.lignes_bon_sortie
                        (bon_sortie_id, produit_id, quantite, valeur_unitaire)
                    VALUES (:bsid, :pid, :qte, :vu)
                ", [
                    ':bsid' => $id,
                    ':pid'  => $ligne['produit_id'],
                    ':qte'  => $ligne['quantite'],
                    ':vu'   => $ligne['valeur_unitaire'] ?? 0,
                ]);

                // Décrémenter le stock
                $this->db->execute(
                    "SELECT structure.fn_maj_stock(:pid, :qte, 'SORTIE')",
                    [':pid' => $ligne['produit_id'], ':qte' => $ligne['quantite']]
                );
            }

            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}

// ─────────────────────────────────────────────────────────────

/**
 * Modèle – Clients (lecture depuis structure)
 */
class Client extends Model
{
    protected string $table = 'structure.clients';

    public function actifs(): array
    {
        return $this->db->fetchAll("
            SELECT c.id, c.code, c.raison_sociale, c.telephone, c.email,
                   c.solde, c.plafond_credit,
                   cat.libelle AS categorie, cat.remise_taux
            FROM structure.clients c
            LEFT JOIN structure.categories_clients cat ON cat.id = c.categorie_id
            WHERE c.est_actif = TRUE AND c.supprime_le IS NULL
            ORDER BY c.raison_sociale
        ");
    }
}

/**
 * Modèle – Produits (lecture depuis structure)
 */
class Produit extends Model
{
    protected string $table = 'structure.produits';

    public function actifs(): array
    {
        return $this->db->fetchAll("
            SELECT p.id, p.code, p.designation, p.prix_vente, p.tva_taux,
                   p.stock_actuel, p.stock_min, p.type_produit,
                   um.libelle AS unite, fp.libelle AS famille
            FROM structure.produits p
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            JOIN structure.familles_produits fp  ON fp.id = p.famille_id
            WHERE p.est_actif = TRUE AND p.supprime_le IS NULL
              AND p.stock_actuel > 0
            ORDER BY fp.libelle, p.designation
        ");
    }

    public function tousActifs(): array
    {
        return $this->db->fetchAll("
            SELECT p.id, p.code, p.designation, p.prix_vente, p.tva_taux,
                   p.stock_actuel, p.stock_min,
                   um.libelle AS unite, fp.libelle AS famille
            FROM structure.produits p
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            JOIN structure.familles_produits fp  ON fp.id = p.famille_id
            WHERE p.est_actif = TRUE AND p.supprime_le IS NULL
            ORDER BY fp.libelle, p.designation
        ");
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
 * Modèle – Banques (lecture depuis structure)
 */
class Banque extends Model
{
    protected string $table = 'structure.banques';

    public function actives(): array
    {
        return $this->db->fetchAll(
            "SELECT id, code, nom, solde FROM structure.banques
             WHERE est_actif = TRUE AND supprime_le IS NULL ORDER BY nom"
        );
    }
}

/**
 * Modèle – États / Rapports ventes
 */
class EtatVente extends Model
{
    protected string $table = 'ventes.factures_client';

    public function parJour(string $dateDebut, string $dateFin): array
    {
        return $this->db->fetchAll("
            SELECT * FROM ventes.v_ventes_par_jour
            WHERE date_vente BETWEEN :dd AND :df
            ORDER BY date_vente DESC, client
        ", [':dd' => $dateDebut, ':df' => $dateFin]);
    }

    public function annuel(int $annee): array
    {
        return $this->db->fetchAll("
            SELECT * FROM ventes.v_ventes_annuel
            WHERE annee = :annee ORDER BY mois, client
        ", [':annee' => $annee]);
    }

    public function resumeJour(string $dateDebut, string $dateFin): array
    {
        return $this->db->fetchAll("
            SELECT date_vente, client,
                   SUM(quantite) AS total_qte,
                   SUM(montant_ht) AS total_ht,
                   SUM(montant_tva) AS total_tva
            FROM ventes.v_ventes_par_jour
            WHERE date_vente BETWEEN :dd AND :df
            GROUP BY date_vente, client
            ORDER BY date_vente DESC
        ", [':dd' => $dateDebut, ':df' => $dateFin]);
    }

    public function kpiDashboard(): array
    {
        $venteJour = $this->db->fetchOne("
            SELECT COALESCE(SUM(fc.montant_ttc),0) AS total
            FROM ventes.factures_client fc
            WHERE DATE(fc.date_facture) = CURRENT_DATE AND fc.supprime_le IS NULL
        ");
        $venteMois = $this->db->fetchOne("
            SELECT COALESCE(SUM(fc.montant_ttc),0) AS total
            FROM ventes.factures_client fc
            WHERE DATE_TRUNC('month', fc.date_facture) = DATE_TRUNC('month', CURRENT_DATE)
              AND fc.supprime_le IS NULL
        ");
        $comptantJour = $this->db->fetchOne("
            SELECT COALESCE(SUM(vc.montant_ttc),0) AS total
            FROM ventes.ventes_comptant vc
            WHERE DATE(vc.date_vente) = CURRENT_DATE AND vc.supprime_le IS NULL
        ");
        $facturesEnAttente = $this->db->fetchOne("
            SELECT COUNT(*) AS n, COALESCE(SUM(montant_ttc - montant_regle),0) AS total
            FROM ventes.factures_client
            WHERE statut IN ('NON_REGLE','PARTIEL') AND supprime_le IS NULL
        ");
        $commandesEnCours = $this->db->fetchOne("
            SELECT COUNT(*) AS n
            FROM ventes.commandes_client
            WHERE statut IN ('CONFIRME','EN_PREPARATION','LIVRE_PARTIEL') AND supprime_le IS NULL
        ");
        return [
            'vente_jour'          => $venteJour['total'],
            'vente_mois'          => $venteMois['total'],
            'comptant_jour'       => $comptantJour['total'],
            'factures_en_attente' => $facturesEnAttente,
            'commandes_en_cours'  => (int)$commandesEnCours['n'],
        ];
    }
}
