<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Règlements factures client + Reçus
 * Table : ventes.reglements_client
 */
class ReglementClient extends Model
{
    protected string $table = 'ventes.reglements_client';

    public function regler(int $factureId, array $data, int $userId): int
    {
        $facture = $this->db->fetchOne("
            SELECT * FROM ventes.factures_client
            WHERE id = :id AND statut NOT IN ('REGLE','ANNULE') AND supprime_le IS NULL
        ", [':id' => $factureId]);

        if (!$facture) throw new \RuntimeException('Facture introuvable ou déjà réglée.');

        $restant = (float)$facture['montant_ttc'] - (float)$facture['montant_regle'];
        if ((float)$data['montant'] > $restant + 0.01) {
            throw new \RuntimeException(
                "Montant saisi (" . money($data['montant']) . ") supérieur au restant dû (" . money($restant) . ")."
            );
        }

        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('RECU_CLIENT') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO ventes.reglements_client
                    (numero, facture_id, client_id, banque_id, utilisateur_id,
                     date_reglement, mode_paiement, montant, reference)
                VALUES (:num, :fid, :cid, :bid, :uid, :dr, :mp, :mt, :ref)
            ", [
                ':num'  => $numero,
                ':fid'  => $factureId,
                ':cid'  => $facture['client_id'],
                ':bid'  => $data['banque_id'] ?: null,
                ':uid'  => $userId,
                ':dr'   => $data['date_reglement'],
                ':mp'   => $data['mode_paiement'],
                ':mt'   => $data['montant'],
                ':ref'  => $data['reference'] ?: null,
            ]);

            $nouveauRegle  = (float)$facture['montant_regle'] + (float)$data['montant'];
            $nouveauStatut = ($nouveauRegle >= (float)$facture['montant_ttc'] - 0.01) ? 'REGLE' : 'PARTIEL';

            // Mettre à jour montant réglé + statut facture
            $this->db->execute("
                UPDATE ventes.factures_client
                SET montant_regle = :mr, statut = :st WHERE id = :id
            ", [':mr' => $nouveauRegle, ':st' => $nouveauStatut, ':id' => $factureId]);

            // Mettre à jour le solde client (augmenter le montant réglé)
            $this->db->execute(
                "UPDATE structure.clients SET solde = solde + :mt WHERE id = :cid",
                [':mt' => $data['montant'], ':cid' => $facture['client_id']]
            );

            // Créer le reçu automatiquement
            $recuNum = $this->db->fetchOne(
                "SELECT structure.generer_numero('RECU_CLIENT') AS n"
            )['n'];

            $this->db->insert("
                INSERT INTO ventes.recus_client
                    (numero, reglement_id, client_id, utilisateur_id, date_recu, montant)
                VALUES (:num, :rid, :cid, :uid, :dr, :mt)
            ", [
                ':num' => $recuNum,
                ':rid' => $id,
                ':cid' => $facture['client_id'],
                ':uid' => $userId,
                ':dr'  => $data['date_reglement'],
                ':mt'  => $data['montant'],
            ]);

            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function detailRecu(int $reglementId): ?array
    {
        return $this->db->fetchOne("
            SELECT rc.*, r.montant AS montant_regle, r.mode_paiement, r.reference,
                   r.date_reglement, r.numero AS reglement_numero,
                   fc.numero AS facture_numero, fc.montant_ttc,
                   c.raison_sociale AS client_nom, c.adresse AS client_adresse,
                   c.telephone AS client_tel, c.nif AS client_nif,
                   b.nom AS banque_nom,
                   u.nom || ' ' || u.prenom AS agent
            FROM ventes.recus_client rc
            JOIN ventes.reglements_client r   ON r.id  = rc.reglement_id
            JOIN ventes.factures_client fc    ON fc.id = r.facture_id
            JOIN structure.clients c          ON c.id  = rc.client_id
            LEFT JOIN structure.banques b     ON b.id  = r.banque_id
            JOIN utilisateurs.utilisateurs u  ON u.id  = rc.utilisateur_id
            WHERE rc.reglement_id = :id
        ", [':id' => $reglementId]);
    }
}
