<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Factures fournisseur
 */
class FactureFourn extends Model
{
    protected string $table = 'approvisionnement.factures_fourn';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['ff.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['statut'])) {
            $where[]           = 'ff.statut = :statut';
            $params[':statut'] = $filtres['statut'];
        }
        if (!empty($filtres['fournisseur_id'])) {
            $where[]       = 'ff.fournisseur_id = :fid';
            $params[':fid'] = (int) $filtres['fournisseur_id'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int) $this->db->fetchOne("
            SELECT COUNT(*) AS n FROM approvisionnement.factures_fourn ff WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT ff.*, f.raison_sociale AS fournisseur_nom,
                   br.numero AS br_numero,
                   u.nom || ' ' || u.prenom AS agent,
                   (ff.montant_ttc - ff.montant_regle) AS montant_restant
            FROM approvisionnement.factures_fourn ff
            JOIN structure.fournisseurs f   ON f.id = ff.fournisseur_id
            JOIN approvisionnement.bons_reception br ON br.id = ff.bon_reception_id
            JOIN utilisateurs.utilisateurs u ON u.id = ff.utilisateur_id
            WHERE $whereSql
            ORDER BY ff.date_facture DESC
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
        $ff = $this->db->fetchOne("
            SELECT ff.*, f.raison_sociale AS fournisseur_nom,
                   f.adresse AS fournisseur_adresse, f.telephone AS fournisseur_tel,
                   f.nif AS fournisseur_nif,
                   br.numero AS br_numero,
                   u.nom || ' ' || u.prenom AS agent,
                   (ff.montant_ttc - ff.montant_regle) AS montant_restant
            FROM approvisionnement.factures_fourn ff
            JOIN structure.fournisseurs f   ON f.id = ff.fournisseur_id
            JOIN approvisionnement.bons_reception br ON br.id = ff.bon_reception_id
            JOIN utilisateurs.utilisateurs u ON u.id = ff.utilisateur_id
            WHERE ff.id = :id AND ff.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$ff) return null;

        // Lignes de réception liées
        $ff['lignes'] = $this->db->fetchAll("
            SELECT lr.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite,
                   (lr.quantite_recue * lr.prix_unitaire) AS montant_ht,
                   (lr.quantite_recue * lr.prix_unitaire * lr.tva_taux / 100) AS montant_tva
            FROM approvisionnement.lignes_reception lr
            JOIN structure.produits p ON p.id = lr.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE lr.bon_reception_id = :brid
        ", [':brid' => $ff['bon_reception_id']]);

        // Règlements liés
        $ff['reglements'] = $this->db->fetchAll("
            SELECT rf.*, b.nom AS banque_nom
            FROM approvisionnement.reglements_fourn rf
            LEFT JOIN structure.banques b ON b.id = rf.banque_id
            WHERE rf.facture_id = :fid AND rf.supprime_le IS NULL
        ", [':fid' => $id]);

        return $ff;
    }

    /**
     * Crée une facture à partir d'un bon de réception validé.
     */
    public function creerDepuisReception(int $brId, array $data, int $userId): int
    {
        // Vérifier que la réception est validée
        $br = $this->db->fetchOne(
            "SELECT * FROM approvisionnement.bons_reception WHERE id = :id AND statut = 'VALIDE'",
            [':id' => $brId]
        );
        if (!$br) throw new \RuntimeException('Réception introuvable ou non validée.');

        // Vérifier qu'il n'existe pas déjà une facture pour cette réception
        $existing = $this->db->fetchOne(
            "SELECT id FROM approvisionnement.factures_fourn WHERE bon_reception_id = :id AND supprime_le IS NULL",
            [':id' => $brId]
        );
        if ($existing) throw new \RuntimeException('Une facture existe déjà pour cette réception.');

        // Calculer les montants depuis les lignes de réception
        $totaux = $this->db->fetchOne("
            SELECT COALESCE(SUM(quantite_recue * prix_unitaire), 0) AS montant_ht,
                   COALESCE(SUM(quantite_recue * prix_unitaire * tva_taux / 100), 0) AS montant_tva,
                   COALESCE(SUM(quantite_recue * prix_unitaire * (1 + tva_taux / 100)), 0) AS montant_ttc
            FROM approvisionnement.lignes_reception
            WHERE bon_reception_id = :id
        ", [':id' => $brId]);

        $numero = $this->db->fetchOne(
            "SELECT structure.generer_numero('FACT_FOURN') AS n"
        )['n'];

        return $this->db->insert("
            INSERT INTO approvisionnement.factures_fourn
                (numero, bon_reception_id, fournisseur_id, utilisateur_id,
                 date_facture, date_echeance, montant_ht, montant_tva, montant_ttc, notes)
            VALUES (:num, :brid, :fid, :uid, :df, :de, :ht, :tva, :ttc, :notes)
        ", [
            ':num'   => $numero,
            ':brid'  => $brId,
            ':fid'   => $br['fournisseur_id'],
            ':uid'   => $userId,
            ':df'    => $data['date_facture'],
            ':de'    => $data['date_echeance'] ?: null,
            ':ht'    => $totaux['montant_ht'],
            ':tva'   => $totaux['montant_tva'],
            ':ttc'   => $totaux['montant_ttc'],
            ':notes' => $data['notes'] ?: null,
        ]);
    }
}

// ---------------------------------------------------------------------------

/**
 * Modèle – Règlements factures fournisseur
 */
class ReglementFourn extends Model
{
    protected string $table = 'approvisionnement.reglements_fourn';

    public function regler(int $factureId, array $data, int $userId): int
    {
        $facture = $this->db->fetchOne("
            SELECT * FROM approvisionnement.factures_fourn
            WHERE id = :id AND statut NOT IN ('REGLE','ANNULE') AND supprime_le IS NULL
        ", [':id' => $factureId]);

        if (!$facture) throw new \RuntimeException('Facture introuvable ou déjà réglée.');

        $restant = (float)$facture['montant_ttc'] - (float)$facture['montant_regle'];
        if ((float)$data['montant'] > $restant + 0.01) {
            throw new \RuntimeException("Montant saisi (" . money($data['montant']) . ") supérieur au restant dû (" . money($restant) . ").");
        }

        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('RECU_FOURN') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO approvisionnement.reglements_fourn
                    (numero, facture_id, fournisseur_id, banque_id, utilisateur_id,
                     date_reglement, mode_paiement, montant, reference)
                VALUES (:num, :fid, :fouid, :bid, :uid, :dr, :mp, :mt, :ref)
            ", [
                ':num'   => $numero,
                ':fid'   => $factureId,
                ':fouid' => $facture['fournisseur_id'],
                ':bid'   => $data['banque_id'] ?: null,
                ':uid'   => $userId,
                ':dr'    => $data['date_reglement'],
                ':mp'    => $data['mode_paiement'],
                ':mt'    => $data['montant'],
                ':ref'   => $data['reference'] ?: null,
            ]);

            // Mettre à jour montant réglé + statut
            $nouveauRegle = (float)$facture['montant_regle'] + (float)$data['montant'];
            $nouveauStatut = ($nouveauRegle >= (float)$facture['montant_ttc'] - 0.01) ? 'REGLE' : 'PARTIEL';

            $this->db->execute("
                UPDATE approvisionnement.factures_fourn
                SET montant_regle = :mr, statut = :st
                WHERE id = :id
            ", [':mr' => $nouveauRegle, ':st' => $nouveauStatut, ':id' => $factureId]);

            // Mettre à jour le solde fournisseur
            $this->db->execute("
                UPDATE structure.fournisseurs
                SET solde = solde - :mt
                WHERE id = :fid
            ", [':mt' => $data['montant'], ':fid' => $facture['fournisseur_id']]);

            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}
