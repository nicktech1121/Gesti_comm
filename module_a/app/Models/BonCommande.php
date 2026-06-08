<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Bons de commande fournisseur
 * Table : approvisionnement.bons_commande
 */
class BonCommande extends Model
{
    protected string $table = 'approvisionnement.bons_commande';

    // -----------------------------------------------------------------------
    // Lecture
    // -----------------------------------------------------------------------

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['bc.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['statut'])) {
            $where[]            = 'bc.statut = :statut';
            $params[':statut']  = $filtres['statut'];
        }
        if (!empty($filtres['fournisseur_id'])) {
            $where[]                   = 'bc.fournisseur_id = :fid';
            $params[':fid']            = (int) $filtres['fournisseur_id'];
        }
        if (!empty($filtres['date_debut'])) {
            $where[]                   = 'bc.date_commande >= :dd';
            $params[':dd']             = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]                   = 'bc.date_commande <= :df';
            $params[':df']             = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int) $this->db->fetchOne("
            SELECT COUNT(*) AS n
            FROM approvisionnement.bons_commande bc
            WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT bc.*, f.raison_sociale AS fournisseur_nom,
                   u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.bons_commande bc
            JOIN structure.fournisseurs f  ON f.id = bc.fournisseur_id
            JOIN utilisateurs.utilisateurs u ON u.id = bc.utilisateur_id
            WHERE $whereSql
            ORDER BY bc.date_commande DESC, bc.id DESC
            LIMIT $perPage OFFSET $offset
        ", $params);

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
        $bc = $this->db->fetchOne("
            SELECT bc.*, f.raison_sociale AS fournisseur_nom,
                   f.adresse AS fournisseur_adresse, f.telephone AS fournisseur_tel,
                   f.nif AS fournisseur_nif,
                   u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.bons_commande bc
            JOIN structure.fournisseurs f   ON f.id = bc.fournisseur_id
            JOIN utilisateurs.utilisateurs u ON u.id = bc.utilisateur_id
            WHERE bc.id = :id AND bc.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$bc) return null;

        $bc['lignes'] = $this->db->fetchAll("
            SELECT lc.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite
            FROM approvisionnement.lignes_commande lc
            JOIN structure.produits p ON p.id = lc.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE lc.bon_commande_id = :id
        ", [':id' => $id]);

        return $bc;
    }

    // -----------------------------------------------------------------------
    // Écriture
    // -----------------------------------------------------------------------

    public function creer(array $data, int $userId): int
    {
        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('BC_FOURN') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO approvisionnement.bons_commande
                    (numero, fournisseur_id, utilisateur_id, date_commande, date_livraison, notes)
                VALUES (:num, :fid, :uid, :dc, :dl, :notes)
            ", [
                ':num'   => $numero,
                ':fid'   => $data['fournisseur_id'],
                ':uid'   => $userId,
                ':dc'    => $data['date_commande'],
                ':dl'    => $data['date_livraison'] ?: null,
                ':notes' => $data['notes'] ?: null,
            ]);

            $this->insertLignes($id, $data['lignes']);
            $this->recalculerTotaux($id);

            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function modifier(int $id, array $data): bool
    {
        $bc = $this->findById($id);
        if (!$bc || !in_array($bc['statut'], ['BROUILLON'])) {
            throw new \RuntimeException('Seuls les brouillons peuvent être modifiés.');
        }

        $this->db->beginTransaction();
        try {
            $this->db->execute("
                UPDATE approvisionnement.bons_commande
                SET fournisseur_id = :fid, date_commande = :dc,
                    date_livraison = :dl, notes = :notes
                WHERE id = :id
            ", [
                ':fid'   => $data['fournisseur_id'],
                ':dc'    => $data['date_commande'],
                ':dl'    => $data['date_livraison'] ?: null,
                ':notes' => $data['notes'] ?: null,
                ':id'    => $id,
            ]);

            // Supprimer les anciennes lignes puis ré-insérer
            $this->db->execute(
                "DELETE FROM approvisionnement.lignes_commande WHERE bon_commande_id = :id",
                [':id' => $id]
            );
            $this->insertLignes($id, $data['lignes']);
            $this->recalculerTotaux($id);

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function confirmer(int $id): bool
    {
        return $this->db->execute("
            UPDATE approvisionnement.bons_commande
            SET statut = 'CONFIRME'
            WHERE id = :id AND statut = 'BROUILLON' AND supprime_le IS NULL
        ", [':id' => $id]) > 0;
    }

    public function annuler(int $id, int $userId): bool
    {
        return $this->db->execute("
            UPDATE approvisionnement.bons_commande
            SET statut = 'ANNULE'
            WHERE id = :id AND statut NOT IN ('RECU_TOTAL','ANNULE') AND supprime_le IS NULL
        ", [':id' => $id]) > 0;
    }

    // -----------------------------------------------------------------------
    // Privé
    // -----------------------------------------------------------------------

    private function insertLignes(int $bcId, array $lignes): void
    {
        foreach ($lignes as $ligne) {
            if (empty($ligne['produit_id']) || empty($ligne['quantite_cmd'])) continue;
            $this->db->execute("
                INSERT INTO approvisionnement.lignes_commande
                    (bon_commande_id, produit_id, quantite_cmd, prix_unitaire, tva_taux)
                VALUES (:bcid, :pid, :qte, :pu, :tva)
            ", [
                ':bcid' => $bcId,
                ':pid'  => $ligne['produit_id'],
                ':qte'  => $ligne['quantite_cmd'],
                ':pu'   => $ligne['prix_unitaire'],
                ':tva'  => $ligne['tva_taux'] ?? 0,
            ]);
        }
    }

    private function recalculerTotaux(int $id): void
    {
        $this->db->execute("
            UPDATE approvisionnement.bons_commande bc
            SET montant_ht  = (SELECT COALESCE(SUM(montant_ht),0)  FROM approvisionnement.lignes_commande WHERE bon_commande_id = bc.id),
                montant_tva = (SELECT COALESCE(SUM(montant_tva),0) FROM approvisionnement.lignes_commande WHERE bon_commande_id = bc.id),
                montant_ttc = (SELECT COALESCE(SUM(montant_ttc),0) FROM approvisionnement.lignes_commande WHERE bon_commande_id = bc.id)
            WHERE id = :id
        ", [':id' => $id]);
    }
}
