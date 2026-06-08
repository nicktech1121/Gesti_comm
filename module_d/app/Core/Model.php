<?php
namespace Core;

abstract class Model
{
    protected Database $db;
    protected string $table;
    protected string $schema;
    protected string $sequence;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function softDelete(int $id, int $parUserId): bool
    {
        return $this->db->execute(
            "UPDATE {$this->table} SET supprime_le = NOW(), supprime_par = :par WHERE id = :id AND supprime_le IS NULL",
            [':id' => $id, ':par' => $parUserId]
        ) > 0;
    }

    public function restaurer(int $id): bool
    {
        return $this->db->execute(
            "UPDATE {$this->table} SET supprime_le = NULL, supprime_par = NULL WHERE id = :id",
            [':id' => $id]
        ) > 0;
    }

    public function findById(int $id, bool $avecSupprimes = false): array|false
    {
        $where = $avecSupprimes ? '' : ' AND supprime_le IS NULL';
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE id = :id{$where}",
            [':id' => $id]
        );
    }

    public function findAll(bool $avecSupprimes = false, string $orderBy = 'id DESC'): array
    {
        $where = $avecSupprimes ? '' : ' WHERE supprime_le IS NULL';
        return $this->db->fetchAll("SELECT * FROM {$this->table}{$where} ORDER BY {$orderBy}");
    }

    public function exporterXml(int $id): string
    {
        $row = $this->findById($id, true);
        if (!$row) return '<objet/>';
        $xml = "<objet table=\"{$this->table}\" id=\"{$id}\" exporte_le=\"" . date('Y-m-d H:i:s') . "\">\n";
        foreach ($row as $col => $val) {
            $xml .= "  <{$col}>" . htmlspecialchars((string)$val, ENT_XML1) . "</{$col}>\n";
        }
        return $xml . "</objet>";
    }

    protected function enregistrerCorbeille(int $id, string $libelle, int $parUserId): void
    {
        $xml = $this->exporterXml($id);
        $tableName = str_contains($this->table, '.') ? explode('.', $this->table)[1] : $this->table;
        $this->db->execute(
            "INSERT INTO audit.corbeille (schema_cible, table_cible, objet_id, objet_libelle, donnees_xml, supprime_par)
             VALUES (:schema, :table, :id, :libelle, :xml::xml, :par)",
            [':schema' => $this->schema, ':table' => $tableName,
             ':id' => $id, ':libelle' => $libelle, ':xml' => $xml, ':par' => $parUserId]
        );
    }
}
