<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Familles de produits
 * Table : structure.familles_produits
 */
class FamilleProduit extends Model
{
    protected string $table = 'structure.familles_produits';

    public function liste(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $where  = ['fp.supprime_le IS NULL'];
        $params = [];
        if ($search !== '') {
            $where[]           = "(fp.code ILIKE :s OR fp.libelle ILIKE :s)";
            $params[':s']      = "%$search%";
        }
        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.familles_produits fp WHERE $whereSql", $params
        )['n'];

        $data = $this->db->fetchAll("
            SELECT fp.*,
                   COUNT(p.id) AS nb_produits
            FROM structure.familles_produits fp
            LEFT JOIN structure.produits p
                   ON p.famille_id = fp.id AND p.supprime_le IS NULL
            WHERE $whereSql
            GROUP BY fp.id
            ORDER BY fp.libelle
            LIMIT $perPage OFFSET $offset
        ", $params);

        return ['data' => $data, 'total' => $total,
                'per_page' => $perPage, 'current_page' => $page,
                'last_page' => (int)ceil($total / $perPage)];
    }

    public function creer(array $data, int $userId): int
    {
        return $this->db->insert("
            INSERT INTO structure.familles_produits (code, libelle, description)
            VALUES (:code, :libelle, :desc)
        ", [':code' => strtoupper(trim($data['code'])),
            ':libelle' => $data['libelle'],
            ':desc'    => $data['description'] ?: null]);
    }

    public function modifier(int $id, array $data): bool
    {
        return $this->db->execute("
            UPDATE structure.familles_produits
            SET code = :code, libelle = :libelle, description = :desc,
                est_actif = :actif
            WHERE id = :id AND supprime_le IS NULL
        ", [':code'    => strtoupper(trim($data['code'])),
            ':libelle' => $data['libelle'],
            ':desc'    => $data['description'] ?: null,
            ':actif'   => isset($data['est_actif']) ? 'true' : 'false',
            ':id'      => $id]) > 0;
    }

    public function toggleActif(int $id): bool
    {
        return $this->db->execute("
            UPDATE structure.familles_produits
            SET est_actif = NOT est_actif
            WHERE id = :id AND supprime_le IS NULL
        ", [':id' => $id]) > 0;
    }

    public function codexiste(string $code, int $excludeId = 0): bool
    {
        $row = $this->db->fetchOne("
            SELECT COUNT(*) AS n FROM structure.familles_produits
            WHERE code = :code AND id <> :id AND supprime_le IS NULL
        ", [':code' => strtoupper(trim($code)), ':id' => $excludeId]);
        return (int)$row['n'] > 0;
    }
}
