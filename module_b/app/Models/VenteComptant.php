<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Ventes comptant directes (sans commande préalable)
 * Table : ventes.ventes_comptant
 */
class VenteComptant extends Model
{
    protected string $table = 'ventes.ventes_comptant';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['vc.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['date_debut'])) {
            $where[]       = 'DATE(vc.date_vente) >= :dd';
            $params[':dd'] = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]       = 'DATE(vc.date_vente) <= :df';
            $params[':df'] = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne("
            SELECT COUNT(*) AS n FROM ventes.ventes_comptant vc WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT vc.*,
                   COALESCE(c.raison_sociale, 'Client anonyme') AS client_nom,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.ventes_comptant vc
            LEFT JOIN structure.clients c         ON c.id = vc.client_id
            JOIN utilisateurs.utilisateurs u      ON u.id = vc.utilisateur_id
            WHERE $whereSql
            ORDER BY vc.date_vente DESC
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
        $vc = $this->db->fetchOne("
            SELECT vc.*,
                   COALESCE(c.raison_sociale, 'Client anonyme') AS client_nom,
                   c.telephone AS client_tel,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.ventes_comptant vc
            LEFT JOIN structure.clients c         ON c.id = vc.client_id
            JOIN utilisateurs.utilisateurs u      ON u.id = vc.utilisateur_id
            WHERE vc.id = :id AND vc.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$vc) return null;

        $vc['lignes'] = $this->db->fetchAll("
            SELECT lvc.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite
            FROM ventes.lignes_vente_comptant lvc
            JOIN structure.produits p        ON p.id = lvc.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE lvc.vente_id = :id
        ", [':id' => $id]);

        return $vc;
    }

    public function creer(array $data, int $userId): int
    {
        // Vérifier stock disponible
        foreach ($data['lignes'] as $ligne) {
            if (empty($ligne['produit_id']) || empty($ligne['quantite'])) continue;
            $produit = $this->db->fetchOne(
                "SELECT stock_actuel, designation FROM structure.produits WHERE id = :id",
                [':id' => $ligne['produit_id']]
            );
            if (!$produit) throw new \RuntimeException("Produit introuvable.");
            if ((float)$produit['stock_actuel'] < (float)$ligne['quantite']) {
                throw new \RuntimeException(
                    "Stock insuffisant pour « {$produit['designation']} » : "
                    . "disponible " . fmtNum($produit['stock_actuel'])
                    . ", demandé " . fmtNum($ligne['quantite']) . "."
                );
            }
        }

        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('FACT_CLIENT') AS n"
            )['n'];

            // Calculer totaux
            $totHt = 0; $totTva = 0; $totRemise = 0;
            foreach ($data['lignes'] as $l) {
                if (empty($l['produit_id'])) continue;
                $ht        = $l['quantite'] * $l['prix_unitaire'] * (1 - ($l['remise_taux'] ?? 0) / 100);
                $totHt    += $ht;
                $totTva   += $ht * ($l['tva_taux'] ?? 0) / 100;
                $totRemise += $l['quantite'] * $l['prix_unitaire'] * ($l['remise_taux'] ?? 0) / 100;
            }
            $totTtc = $totHt + $totTva;
            $monnaie = (float)$data['montant_percu'] - $totTtc;

            if ($monnaie < -0.01) {
                throw new \RuntimeException(
                    "Montant perçu (" . money($data['montant_percu']) . ") inférieur au total (" . money($totTtc) . ")."
                );
            }

            $id = $this->db->insert("
                INSERT INTO ventes.ventes_comptant
                    (numero, client_id, utilisateur_id, date_vente,
                     montant_ht, montant_tva, montant_remise, montant_ttc,
                     montant_percu, mode_paiement, notes)
                VALUES (:num, :cid, :uid, NOW(),
                        :ht, :tva, :remise, :ttc, :percu, :mp, :notes)
            ", [
                ':num'    => $numero,
                ':cid'    => $data['client_id'] ?: null,
                ':uid'    => $userId,
                ':ht'     => $totHt,
                ':tva'    => $totTva,
                ':remise' => $totRemise,
                ':ttc'    => $totTtc,
                ':percu'  => $data['montant_percu'],
                ':mp'     => $data['mode_paiement'],
                ':notes'  => $data['notes'] ?: null,
            ]);

            foreach ($data['lignes'] as $ligne) {
                if (empty($ligne['produit_id']) || empty($ligne['quantite'])) continue;
                $this->db->execute("
                    INSERT INTO ventes.lignes_vente_comptant
                        (vente_id, produit_id, quantite, prix_unitaire, tva_taux, remise_taux)
                    VALUES (:vid, :pid, :qte, :pu, :tva, :remise)
                ", [
                    ':vid'    => $id,
                    ':pid'    => $ligne['produit_id'],
                    ':qte'    => $ligne['quantite'],
                    ':pu'     => $ligne['prix_unitaire'],
                    ':tva'    => $ligne['tva_taux']    ?? 0,
                    ':remise' => $ligne['remise_taux'] ?? 0,
                ]);

                // Décrémenter le stock immédiatement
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
