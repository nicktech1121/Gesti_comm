<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Entrées produits issus de dons
 */
class EntreeDon extends Model
{
    protected string $table = 'approvisionnement.entrees_dons';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['ed.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['date_debut'])) {
            $where[]     = 'ed.date_entree >= :dd';
            $params[':dd'] = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]     = 'ed.date_entree <= :df';
            $params[':df'] = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int) $this->db->fetchOne("
            SELECT COUNT(*) AS n FROM approvisionnement.entrees_dons ed WHERE $whereSql
        ", $params)['n'];

        $data = $this->db->fetchAll("
            SELECT ed.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite,
                   u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.entrees_dons ed
            JOIN structure.produits p ON p.id = ed.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            JOIN utilisateurs.utilisateurs u ON u.id = ed.utilisateur_id
            WHERE $whereSql
            ORDER BY ed.date_entree DESC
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
        return $this->db->fetchOne("
            SELECT ed.*, p.code AS code_produit, p.designation,
                   um.libelle AS unite,
                   u.nom || ' ' || u.prenom AS agent
            FROM approvisionnement.entrees_dons ed
            JOIN structure.produits p ON p.id = ed.produit_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            JOIN utilisateurs.utilisateurs u ON u.id = ed.utilisateur_id
            WHERE ed.id = :id AND ed.supprime_le IS NULL
        ", [':id' => $id]);
    }

    public function creer(array $data, int $userId): int
    {
        // Vérifier que le produit est de type DON
        $produit = $this->db->fetchOne(
            "SELECT * FROM structure.produits WHERE id = :id AND est_actif = TRUE",
            [':id' => $data['produit_id']]
        );
        if (!$produit) throw new \RuntimeException('Produit introuvable.');

        $this->db->beginTransaction();
        try {
            $numero = $this->db->fetchOne(
                "SELECT structure.generer_numero('BON_ENTREE') AS n"
            )['n'];

            $id = $this->db->insert("
                INSERT INTO approvisionnement.entrees_dons
                    (numero, produit_id, utilisateur_id, donateur, date_entree,
                     quantite, valeur_unitaire, date_expiration, lot, notes)
                VALUES (:num, :pid, :uid, :don, :de, :qte, :vu, :exp, :lot, :notes)
            ", [
                ':num'   => $numero,
                ':pid'   => $data['produit_id'],
                ':uid'   => $userId,
                ':don'   => $data['donateur'] ?: null,
                ':de'    => $data['date_entree'],
                ':qte'   => $data['quantite'],
                ':vu'    => $data['valeur_unitaire'] ?? 0,
                ':exp'   => $data['date_expiration'] ?: null,
                ':lot'   => $data['lot'] ?: null,
                ':notes' => $data['notes'] ?: null,
            ]);

            // Mettre à jour le stock
            $this->db->execute(
                "SELECT structure.fn_maj_stock(:pid, :qte, 'ENTREE')",
                [':pid' => $data['produit_id'], ':qte' => $data['quantite']]
            );

            // Créer un bon d'entrée lié
            $beNumero = $this->db->fetchOne(
                "SELECT structure.generer_numero('BON_ENTREE') AS n"
            )['n'];

            $beId = $this->db->insert("
                INSERT INTO approvisionnement.bons_entree
                    (numero, source_type, source_id, utilisateur_id, date_entree, notes)
                VALUES (:num, 'DON', :src, :uid, :de, :notes)
            ", [
                ':num'   => $beNumero,
                ':src'   => $id,
                ':uid'   => $userId,
                ':de'    => $data['date_entree'],
                ':notes' => 'Don de ' . ($data['donateur'] ?? 'donateur inconnu'),
            ]);

            $this->db->execute("
                INSERT INTO approvisionnement.lignes_bon_entree
                    (bon_entree_id, produit_id, quantite, prix_unitaire, lot, date_expiration)
                VALUES (:beid, :pid, :qte, :pu, :lot, :exp)
            ", [
                ':beid' => $beId,
                ':pid'  => $data['produit_id'],
                ':qte'  => $data['quantite'],
                ':pu'   => $data['valeur_unitaire'] ?? 0,
                ':lot'  => $data['lot'] ?: null,
                ':exp'  => $data['date_expiration'] ?: null,
            ]);

            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}
