<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Factures client
 * Table : ventes.factures_client
 */
class FactureClient extends Model
{
    protected string $table = 'ventes.factures_client';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['fc.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['statut'])) {
            $where[]           = 'fc.statut = :statut';
            $params[':statut'] = $filtres['statut'];
        }
        if (!empty($filtres['client_id'])) {
            $where[]        = 'fc.client_id = :cid';
            $params[':cid'] = (int)$filtres['client_id'];
        }
        if (!empty($filtres['type_vente'])) {
            $where[]           = 'fc.type_vente = :tv';
            $params[':tv']     = $filtres['type_vente'];
        }
        if (!empty($filtres['date_debut'])) {
            $where[]       = 'fc.date_facture >= :dd';
            $params[':dd'] = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]       = 'fc.date_facture <= :df';
            $params[':df'] = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne("
            SELECT COUNT(*) AS n FROM ventes.factures_client fc WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT fc.*,
                   c.raison_sociale AS client_nom,
                   (fc.montant_ttc - fc.montant_regle) AS montant_restant,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.factures_client fc
            JOIN structure.clients c              ON c.id = fc.client_id
            JOIN utilisateurs.utilisateurs u      ON u.id = fc.utilisateur_id
            WHERE $whereSql
            ORDER BY fc.date_facture DESC, fc.id DESC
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
        $fc = $this->db->fetchOne("
            SELECT fc.*,
                   c.raison_sociale AS client_nom, c.adresse AS client_adresse,
                   c.telephone AS client_tel, c.email AS client_email,
                   c.nif AS client_nif, c.rc AS client_rc,
                   (fc.montant_ttc - fc.montant_regle) AS montant_restant,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.factures_client fc
            JOIN structure.clients c              ON c.id = fc.client_id
            JOIN utilisateurs.utilisateurs u      ON u.id = fc.utilisateur_id
            WHERE fc.id = :id AND fc.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$fc) return null;

        $fc['lignes'] = $this->db->fetchAll("
            SELECT lfc.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite
            FROM ventes.lignes_facture_client lfc
            JOIN structure.produits p        ON p.id = lfc.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE lfc.facture_id = :id
        ", [':id' => $id]);

        $fc['reglements'] = $this->db->fetchAll("
            SELECT rc.*, b.nom AS banque_nom
            FROM ventes.reglements_client rc
            LEFT JOIN structure.banques b ON b.id = rc.banque_id
            WHERE rc.facture_id = :id AND rc.supprime_le IS NULL
            ORDER BY rc.date_reglement
        ", [':id' => $id]);

        return $fc;
    }

    /**
     * Créer une facture depuis un bon de livraison validé.
     */
    public function creerDepuisLivraison(int $blId, array $data, int $userId): int
    {
        $bl = $this->db->fetchOne(
            "SELECT * FROM ventes.bons_livraison_client WHERE id = :id AND statut = 'LIVRE' AND supprime_le IS NULL",
            [':id' => $blId]
        );
        if (!$bl) throw new \RuntimeException('Bon de livraison introuvable ou non validé.');

        $existing = $this->db->fetchOne(
            "SELECT id FROM ventes.factures_client WHERE bon_livraison_id = :id AND supprime_le IS NULL",
            [':id' => $blId]
        );
        if ($existing) throw new \RuntimeException('Une facture existe déjà pour ce bon de livraison.');

        // Récupérer les lignes de livraison
        $lignes = $this->db->fetchAll(
            "SELECT * FROM ventes.lignes_livraison_client WHERE bon_livraison_id = :id",
            [':id' => $blId]
        );

        $totHt     = 0; $totTva = 0; $totRemise = 0;
        foreach ($lignes as $l) {
            $ht        = $l['quantite_livree'] * $l['prix_unitaire'] * (1 - $l['remise_taux'] / 100);
            $tva       = $ht * $l['tva_taux'] / 100;
            $remise    = $l['quantite_livree'] * $l['prix_unitaire'] * $l['remise_taux'] / 100;
            $totHt    += $ht;
            $totTva   += $tva;
            $totRemise += $remise;
        }

        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('FACT_CLIENT') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO ventes.factures_client
                    (numero, commande_id, bon_livraison_id, client_id, utilisateur_id,
                     date_facture, date_echeance, type_vente,
                     montant_ht, montant_tva, montant_remise, montant_ttc, notes)
                VALUES (:num, :ccid, :blid, :cid, :uid, :df, :de, :tv,
                        :ht, :tva, :remise, :ttc, :notes)
            ", [
                ':num'    => $numero,
                ':ccid'   => $bl['commande_id'],
                ':blid'   => $blId,
                ':cid'    => $bl['client_id'],
                ':uid'    => $userId,
                ':df'     => $data['date_facture'],
                ':de'     => $data['date_echeance'] ?: null,
                ':tv'     => $data['type_vente'] ?? 'CREDIT',
                ':ht'     => $totHt,
                ':tva'    => $totTva,
                ':remise' => $totRemise,
                ':ttc'    => $totHt + $totTva,
                ':notes'  => $data['notes'] ?: null,
            ]);

            // Copier les lignes de livraison vers les lignes de facture
            foreach ($lignes as $l) {
                $this->db->execute("
                    INSERT INTO ventes.lignes_facture_client
                        (facture_id, produit_id, quantite, prix_unitaire, tva_taux, remise_taux)
                    VALUES (:fid, :pid, :qte, :pu, :tva, :remise)
                ", [
                    ':fid'    => $id,
                    ':pid'    => $l['produit_id'],
                    ':qte'    => $l['quantite_livree'],
                    ':pu'     => $l['prix_unitaire'],
                    ':tva'    => $l['tva_taux'],
                    ':remise' => $l['remise_taux'],
                ]);
            }

            // Si vente comptant → mettre à jour le solde client immédiatement
            if (($data['type_vente'] ?? 'CREDIT') === 'COMPTANT') {
                $this->db->execute(
                    "UPDATE structure.clients SET solde = solde + :ttc WHERE id = :cid",
                    [':ttc' => $totHt + $totTva, ':cid' => $bl['client_id']]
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
