<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Bons de livraison client
 * Table : ventes.bons_livraison_client
 */
class BonLivraisonClient extends Model
{
    protected string $table = 'ventes.bons_livraison_client';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['bl.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['statut'])) {
            $where[]           = 'bl.statut = :statut';
            $params[':statut'] = $filtres['statut'];
        }
        if (!empty($filtres['client_id'])) {
            $where[]        = 'bl.client_id = :cid';
            $params[':cid'] = (int)$filtres['client_id'];
        }
        if (!empty($filtres['date_debut'])) {
            $where[]       = 'bl.date_livraison >= :dd';
            $params[':dd'] = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]       = 'bl.date_livraison <= :df';
            $params[':df'] = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne("
            SELECT COUNT(*) AS n FROM ventes.bons_livraison_client bl WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT bl.*,
                   c.raison_sociale AS client_nom,
                   cc.numero        AS commande_numero,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.bons_livraison_client bl
            JOIN structure.clients c              ON c.id = bl.client_id
            LEFT JOIN ventes.commandes_client cc  ON cc.id = bl.commande_id
            JOIN utilisateurs.utilisateurs u      ON u.id = bl.utilisateur_id
            WHERE $whereSql
            ORDER BY bl.date_livraison DESC, bl.id DESC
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
        $bl = $this->db->fetchOne("
            SELECT bl.*,
                   c.raison_sociale AS client_nom, c.adresse AS client_adresse,
                   c.telephone AS client_tel, c.nif AS client_nif,
                   cc.numero AS commande_numero,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.bons_livraison_client bl
            JOIN structure.clients c              ON c.id = bl.client_id
            LEFT JOIN ventes.commandes_client cc  ON cc.id = bl.commande_id
            JOIN utilisateurs.utilisateurs u      ON u.id = bl.utilisateur_id
            WHERE bl.id = :id AND bl.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$bl) return null;

        $bl['lignes'] = $this->db->fetchAll("
            SELECT ll.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite,
                   (ll.quantite_livree * ll.prix_unitaire * (1 - ll.remise_taux/100)) AS montant_ht,
                   (ll.quantite_livree * ll.prix_unitaire * (1 - ll.remise_taux/100) * ll.tva_taux/100) AS montant_tva
            FROM ventes.lignes_livraison_client ll
            JOIN structure.produits p        ON p.id = ll.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE ll.bon_livraison_id = :id
        ", [':id' => $id]);

        return $bl;
    }

    public function creer(array $data, int $userId): int
    {
        $this->db->beginTransaction();
        try {
            // Vérifier stock suffisant pour chaque produit
            foreach ($data['lignes'] as $ligne) {
                if (empty($ligne['produit_id']) || empty($ligne['quantite_livree'])) continue;
                $produit = $this->db->fetchOne(
                    "SELECT stock_actuel, designation FROM structure.produits WHERE id = :id",
                    [':id' => $ligne['produit_id']]
                );
                if (!$produit) throw new \RuntimeException("Produit ID {$ligne['produit_id']} introuvable.");
                if ((float)$produit['stock_actuel'] < (float)$ligne['quantite_livree']) {
                    throw new \RuntimeException(
                        "Stock insuffisant pour « {$produit['designation']} » : "
                        . "disponible " . fmtNum($produit['stock_actuel'])
                        . ", demandé " . fmtNum($ligne['quantite_livree']) . "."
                    );
                }
            }

            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('BL_CLIENT') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO ventes.bons_livraison_client
                    (numero, commande_id, client_id, utilisateur_id, date_livraison, notes)
                VALUES (:num, :ccid, :cid, :uid, :dl, :notes)
            ", [
                ':num'   => $numero,
                ':ccid'  => $data['commande_id'] ?: null,
                ':cid'   => $data['client_id'],
                ':uid'   => $userId,
                ':dl'    => $data['date_livraison'],
                ':notes' => $data['notes'] ?: null,
            ]);

            foreach ($data['lignes'] as $ligne) {
                if (empty($ligne['produit_id']) || empty($ligne['quantite_livree'])) continue;
                $this->db->execute("
                    INSERT INTO ventes.lignes_livraison_client
                        (bon_livraison_id, produit_id, quantite_livree,
                         prix_unitaire, tva_taux, remise_taux)
                    VALUES (:blid, :pid, :qte, :pu, :tva, :remise)
                ", [
                    ':blid'   => $id,
                    ':pid'    => $ligne['produit_id'],
                    ':qte'    => $ligne['quantite_livree'],
                    ':pu'     => $ligne['prix_unitaire'],
                    ':tva'    => $ligne['tva_taux']    ?? 0,
                    ':remise' => $ligne['remise_taux'] ?? 0,
                ]);
            }

            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Valider la livraison → décrémenter stock + mettre à jour statut commande
     */
    public function valider(int $id, int $userId): bool
    {
        $bl = $this->detail($id);
        if (!$bl || $bl['statut'] !== 'EN_COURS') {
            throw new \RuntimeException('Bon de livraison déjà validé ou introuvable.');
        }

        $this->db->beginTransaction();
        try {
            // Statut BL → LIVRE
            $this->db->execute(
                "UPDATE ventes.bons_livraison_client SET statut = 'LIVRE' WHERE id = :id",
                [':id' => $id]
            );

            foreach ($bl['lignes'] as $ligne) {
                // Décrémenter le stock
                $this->db->execute(
                    "SELECT structure.fn_maj_stock(:pid, :qte, 'SORTIE')",
                    [':pid' => $ligne['produit_id'], ':qte' => $ligne['quantite_livree']]
                );

                // Mettre à jour quantite_livree sur la ligne de commande
                if ($bl['commande_id']) {
                    $this->db->execute("
                        UPDATE ventes.lignes_commande_client
                        SET quantite_livree = quantite_livree + :qte
                        WHERE commande_id = :ccid AND produit_id = :pid
                    ", [
                        ':qte'  => $ligne['quantite_livree'],
                        ':ccid' => $bl['commande_id'],
                        ':pid'  => $ligne['produit_id'],
                    ]);
                }
            }

            // Mettre à jour statut commande
            if ($bl['commande_id']) {
                $ccModel = new CommandeClient();
                $ccModel->mettreAJourStatut((int)$bl['commande_id']);
            }

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}
