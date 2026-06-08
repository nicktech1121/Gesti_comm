<?php
namespace App\Core;

/**
 * Modèle de base – accès simplifié à la base de données.
 */
abstract class Model
{
    protected Database $db;
    protected string $table  = '';   // ex: 'approvisionnement.bons_commande'
    protected string $schema = '';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // -----------------------------------------------------------------------
    // CRUD générique
    // -----------------------------------------------------------------------

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE id = :id AND supprime_le IS NULL",
            [':id' => $id]
        );
    }

    public function findAll(string $orderBy = 'id DESC'): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE supprime_le IS NULL ORDER BY {$orderBy}"
        );
    }

    public function findWhere(array $conditions, string $orderBy = 'id DESC'): array
    {
        $clauses = [];
        $params  = [];
        foreach ($conditions as $col => $val) {
            $clauses[] = "$col = :$col";
            $params[":$col"] = $val;
        }
        $where = implode(' AND ', $clauses);
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE $where AND supprime_le IS NULL ORDER BY $orderBy",
            $params
        );
    }

    /**
     * Pagination – retourne les données + métadonnées de pagination.
     */
    public function paginate(int $page = 1, int $perPage = 20, string $where = '1=1', array $params = []): array
    {
        $offset = ($page - 1) * $perPage;

        $total = (int) $this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM {$this->table} WHERE supprime_le IS NULL AND $where",
            $params
        )['n'];

        $data = $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE supprime_le IS NULL AND $where
             ORDER BY id DESC LIMIT $perPage OFFSET $offset",
            $params
        );

        return [
            'data'        => $data,
            'total'       => $total,
            'per_page'    => $perPage,
            'current_page'=> $page,
            'last_page'   => (int) ceil($total / $perPage),
        ];
    }

    // -----------------------------------------------------------------------
    // Soft delete via la fonction PostgreSQL
    // -----------------------------------------------------------------------

    public function softDelete(int $id, int $parUserId): bool
    {
        [$schema, $table] = $this->parseTable();
        $this->db->execute(
            "SELECT audit.fn_soft_delete(:schema, :table, :id, :par)",
            [':schema' => $schema, ':table' => $table, ':id' => $id, ':par' => $parUserId]
        );
        return true;
    }

    protected function parseTable(): array
    {
        $parts = explode('.', $this->table);
        return count($parts) === 2 ? $parts : ['public', $parts[0]];
    }
}
