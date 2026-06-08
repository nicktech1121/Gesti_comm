<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Commandes client
 * Table : ventes.commandes_client
 */
class CommandeClient extends Model
{
    protected string $table = 'ventes.commandes_client';

    // ── Lecture ────────────────────────────────────────────────

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['cc.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['statut'])) {
            $where[]           = 'cc.statut = :statut';
            $params[':statut'] = $filtres['statut'];
        }
        if (!empty($filtres['client_id'])) {
            $where[]           = 'cc.client_id = :cid';
            $params[':cid']    = (int)$filtres['client_id'];
        }
        if (!empty($filtres['date_debut'])) {
            $where[]           = 'cc.date_commande >= :dd';
            $params[':dd']     = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]           = 'cc.date_commande <= :df';
            $params[':df']     = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne("
            SELECT COUNT(*) AS n
            FROM ventes.commandes_client cc
            WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT cc.*,
                   c.raison_sociale AS client_nom,
                   c.telephone      AS client_tel,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.commandes_client cc
            JOIN structure.clients c         ON c.id = cc.client_id
            JOIN utilisateurs.utilisateurs u ON u.id = cc.utilisateur_id
            WHERE $whereSql
            ORDER BY cc.date_commande DESC, cc.id DESC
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
        $cc = $this->db->fetchOne("
            SELECT cc.*,
                   c.raison_sociale AS client_nom, c.adresse AS client_adresse,
                   c.telephone AS client_tel, c.email AS client_email,
                   c.nif AS client_nif, c.rc AS client_rc,
                   cat.remise_taux AS categorie_remise,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.commandes_client cc
            JOIN structure.clients c              ON c.id = cc.client_id
            LEFT JOIN structure.categories_clients cat ON cat.id = c.categorie_id
            JOIN utilisateurs.utilisateurs u      ON u.id = cc.utilisateur_id
            WHERE cc.id = :id AND cc.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$cc) return null;

        $cc['lignes'] = $this->db->fetchAll("
            SELECT lcc.*, p.code AS code_produit, p.designation,
                   p.stock_actuel, um.libelle AS unite
            FROM ventes.lignes_commande_client lcc
            JOIN structure.produits p        ON p.id = lcc.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE lcc.commande_id = :id
        ", [':id' => $id]);

        return $cc;
    }

    // ── Écriture ───────────────────────────────────────────────

    public function creer(array $data, int $userId): int
    {
        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('BC_CLIENT') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO ventes.commandes_client
                    (numero, client_id, utilisateur_id, date_commande, date_livraison,
                     montant_remise, notes)
                VALUES (:num, :cid, :uid, :dc, :dl, :remise, :notes)
            ", [
                ':num'    => $numero,
                ':cid'    => $data['client_id'],
                ':uid'    => $userId,
                ':dc'     => $data['date_commande'],
                ':dl'     => $data['date_livraison'] ?: null,
                ':remise' => 0,
                ':notes'  => $data['notes'] ?: null,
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
        $cc = $this->findById($id);
        if (!$cc || !in_array($cc['statut'], ['BROUILLON', 'CONFIRME'])) {
            throw new \RuntimeException('Commande non modifiable dans son état actuel.');
        }

        $this->db->beginTransaction();
        try {
            $this->db->execute("
                UPDATE ventes.commandes_client
                SET client_id = :cid, date_commande = :dc,
                    date_livraison = :dl, notes = :notes
                WHERE id = :id
            ", [
                ':cid'   => $data['client_id'],
                ':dc'    => $data['date_commande'],
                ':dl'    => $data['date_livraison'] ?: null,
                ':notes' => $data['notes'] ?: null,
                ':id'    => $id,
            ]);

            $this->db->execute(
                "DELETE FROM ventes.lignes_commande_client WHERE commande_id = :id",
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
            UPDATE ventes.commandes_client
            SET statut = 'CONFIRME'
            WHERE id = :id AND statut = 'BROUILLON' AND supprime_le IS NULL
        ", [':id' => $id]) > 0;
    }

    public function annuler(int $id): bool
    {
        return $this->db->execute("
            UPDATE ventes.commandes_client
            SET statut = 'ANNULE'
            WHERE id = :id AND statut NOT IN ('LIVRE_TOTAL','ANNULE') AND supprime_le IS NULL
        ", [':id' => $id]) > 0;
    }

    // ── Privé ──────────────────────────────────────────────────

    private function insertLignes(int $ccId, array $lignes): void
    {
        foreach ($lignes as $ligne) {
            if (empty($ligne['produit_id']) || empty($ligne['quantite_cmd'])) continue;
            $this->db->execute("
                INSERT INTO ventes.lignes_commande_client
                    (commande_id, produit_id, quantite_cmd, prix_unitaire, tva_taux, remise_taux)
                VALUES (:ccid, :pid, :qte, :pu, :tva, :remise)
            ", [
                ':ccid'   => $ccId,
                ':pid'    => $ligne['produit_id'],
                ':qte'    => $ligne['quantite_cmd'],
                ':pu'     => $ligne['prix_unitaire'],
                ':tva'    => $ligne['tva_taux']    ?? 0,
                ':remise' => $ligne['remise_taux'] ?? 0,
            ]);
        }
    }

    private function recalculerTotaux(int $id): void
    {
        $this->db->execute("
            UPDATE ventes.commandes_client cc
            SET montant_ht     = (SELECT COALESCE(SUM(montant_ht),0)
                                  FROM ventes.lignes_commande_client WHERE commande_id = cc.id),
                montant_tva    = (SELECT COALESCE(SUM(montant_tva),0)
                                  FROM ventes.lignes_commande_client WHERE commande_id = cc.id),
                montant_remise = (SELECT COALESCE(SUM(quantite_cmd * prix_unitaire * remise_taux/100),0)
                                  FROM ventes.lignes_commande_client WHERE commande_id = cc.id),
                montant_ttc    = (SELECT COALESCE(SUM(montant_ht + montant_tva),0)
                                  FROM ventes.lignes_commande_client WHERE commande_id = cc.id)
            WHERE id = :id
        ", [':id' => $id]);
    }

    /** Met à jour le statut selon les quantités livrées */
    public function mettreAJourStatut(int $id): void
    {
        $lignes = $this->db->fetchAll(
            "SELECT quantite_cmd, quantite_livree FROM ventes.lignes_commande_client WHERE commande_id = :id",
            [':id' => $id]
        );

        if (empty($lignes)) return;

        $totalCmd   = array_sum(array_column($lignes, 'quantite_cmd'));
        $totalLivre = array_sum(array_column($lignes, 'quantite_livree'));

        if ($totalLivre <= 0) {
            $statut = 'CONFIRME';
        } elseif ($totalLivre >= $totalCmd) {
            $statut = 'LIVRE_TOTAL';
        } else {
            $statut = 'LIVRE_PARTIEL';
        }

        $this->db->execute(
            "UPDATE ventes.commandes_client SET statut = :s WHERE id = :id",
            [':s' => $statut, ':id' => $id]
        );
    }
}
