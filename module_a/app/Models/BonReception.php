<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Bons de réception fournisseur
 */
class BonReception extends Model
{
    protected string $table = 'approvisionnement.bons_reception';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['br.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['fournisseur_id'])) {
            $where[]       = 'br.fournisseur_id = :fid';
            $params[':fid'] = (int) $filtres['fournisseur_id'];
        }
        if (!empty($filtres['statut'])) {
            $where[]          = 'br.statut = :statut';
            $params[':statut'] = $filtres['statut'];
        }
        if (!empty($filtres['date_debut'])) {
            $where[]     = 'br.date_reception >= :dd';
            $params[':dd'] = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]     = 'br.date_reception <= :df';
            $params[':df'] = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int) $this->db->fetchOne("
            SELECT COUNT(*) AS n FROM approvisionnement.bons_reception br WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT br.*, f.raison_sociale AS fournisseur_nom,
                   bc.numero AS bc_numero,
                   u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.bons_reception br
            JOIN structure.fournisseurs f   ON f.id = br.fournisseur_id
            LEFT JOIN approvisionnement.bons_commande bc ON bc.id = br.bon_commande_id
            JOIN utilisateurs.utilisateurs u ON u.id = br.utilisateur_id
            WHERE $whereSql
            ORDER BY br.date_reception DESC, br.id DESC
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
        $br = $this->db->fetchOne("
            SELECT br.*, f.raison_sociale AS fournisseur_nom,
                   f.adresse AS fournisseur_adresse, f.telephone AS fournisseur_tel,
                   f.nif AS fournisseur_nif,
                   bc.numero AS bc_numero,
                   u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.bons_reception br
            JOIN structure.fournisseurs f   ON f.id = br.fournisseur_id
            LEFT JOIN approvisionnement.bons_commande bc ON bc.id = br.bon_commande_id
            JOIN utilisateurs.utilisateurs u ON u.id = br.utilisateur_id
            WHERE br.id = :id AND br.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$br) return null;

        $br['lignes'] = $this->db->fetchAll("
            SELECT lr.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite
            FROM approvisionnement.lignes_reception lr
            JOIN structure.produits p ON p.id = lr.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE lr.bon_reception_id = :id
        ", [':id' => $id]);

        return $br;
    }

    public function creer(array $data, int $userId): int
    {
        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('BR_FOURN') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO approvisionnement.bons_reception
                    (numero, bon_commande_id, fournisseur_id, utilisateur_id, date_reception, notes)
                VALUES (:num, :bcid, :fid, :uid, :dr, :notes)
            ", [
                ':num'   => $numero,
                ':bcid'  => $data['bon_commande_id'] ?: null,
                ':fid'   => $data['fournisseur_id'],
                ':uid'   => $userId,
                ':dr'    => $data['date_reception'],
                ':notes' => $data['notes'] ?: null,
            ]);

            foreach ($data['lignes'] as $ligne) {
                if (empty($ligne['produit_id']) || empty($ligne['quantite_recue'])) continue;
                $this->db->execute("
                    INSERT INTO approvisionnement.lignes_reception
                        (bon_reception_id, produit_id, quantite_recue, prix_unitaire, tva_taux, date_expiration, lot)
                    VALUES (:brid, :pid, :qte, :pu, :tva, :exp, :lot)
                ", [
                    ':brid' => $id,
                    ':pid'  => $ligne['produit_id'],
                    ':qte'  => $ligne['quantite_recue'],
                    ':pu'   => $ligne['prix_unitaire'],
                    ':tva'  => $ligne['tva_taux'] ?? 0,
                    ':exp'  => $ligne['date_expiration'] ?: null,
                    ':lot'  => $ligne['lot'] ?: null,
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
     * Validation du bon de réception → met à jour le stock et le statut BC.
     */
    public function valider(int $id, int $userId): bool
    {
        $br = $this->detail($id);
        if (!$br || $br['statut'] !== 'EN_COURS') {
            throw new \RuntimeException('Réception déjà validée ou introuvable.');
        }

        $this->db->beginTransaction();
        try {
            // Mettre à jour statut réception
            $this->db->execute(
                "UPDATE approvisionnement.bons_reception SET statut = 'VALIDE' WHERE id = :id",
                [':id' => $id]
            );

            // Mettre à jour le stock pour chaque ligne
            foreach ($br['lignes'] as $ligne) {
                $this->db->execute(
                    "SELECT structure.fn_maj_stock(:pid, :qte, 'ENTREE')",
                    [':pid' => $ligne['produit_id'], ':qte' => $ligne['quantite_recue']]
                );
            }

            // Mettre à jour quantité reçue sur les lignes BC si lié
            if ($br['bon_commande_id']) {
                foreach ($br['lignes'] as $ligne) {
                    $this->db->execute("
                        UPDATE approvisionnement.lignes_commande
                        SET quantite_recue = quantite_recue + :qte
                        WHERE bon_commande_id = :bcid AND produit_id = :pid
                    ", [
                        ':qte'  => $ligne['quantite_recue'],
                        ':bcid' => $br['bon_commande_id'],
                        ':pid'  => $ligne['produit_id'],
                    ]);
                }
                // Mettre à jour statut BC
                $this->mettreAJourStatutBC((int)$br['bon_commande_id']);
            }

            // Créer bon d'entrée automatiquement
            $this->creerBonEntree($id, $br['lignes'], $userId);

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    private function mettreAJourStatutBC(int $bcId): void
    {
        $lignes = $this->db->fetchAll(
            "SELECT quantite_cmd, quantite_recue FROM approvisionnement.lignes_commande WHERE bon_commande_id = :id",
            [':id' => $bcId]
        );

        $totalCmd  = array_sum(array_column($lignes, 'quantite_cmd'));
        $totalRecu = array_sum(array_column($lignes, 'quantite_recue'));

        $statut = $totalRecu >= $totalCmd ? 'RECU_TOTAL' : 'RECU_PARTIEL';
        $this->db->execute(
            "UPDATE approvisionnement.bons_commande SET statut = :s WHERE id = :id",
            [':s' => $statut, ':id' => $bcId]
        );
    }

    private function creerBonEntree(int $brId, array $lignes, int $userId): void
    {
        $numero = $this->db->fetchOne(
            "SELECT structure.generer_numero('BON_ENTREE') AS n"
        )['n'];

        $beId = $this->db->insert("
            INSERT INTO approvisionnement.bons_entree
                (numero, source_type, source_id, utilisateur_id, date_entree)
            VALUES (:num, 'COMMANDE', :src, :uid, CURRENT_DATE)
        ", [':num' => $numero, ':src' => $brId, ':uid' => $userId]);

        foreach ($lignes as $ligne) {
            $this->db->execute("
                INSERT INTO approvisionnement.lignes_bon_entree
                    (bon_entree_id, produit_id, quantite, prix_unitaire, lot, date_expiration)
                VALUES (:beid, :pid, :qte, :pu, :lot, :exp)
            ", [
                ':beid' => $beId,
                ':pid'  => $ligne['produit_id'],
                ':qte'  => $ligne['quantite_recue'],
                ':pu'   => $ligne['prix_unitaire'],
                ':lot'  => $ligne['lot'] ?? null,
                ':exp'  => $ligne['date_expiration'] ?? null,
            ]);
        }
    }
}
