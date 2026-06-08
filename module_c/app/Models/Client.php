<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Catégories clients
 */
class CategorieClient extends Model
{
    protected string $table = 'structure.categories_clients';

    public function toutes(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM structure.categories_clients
             WHERE supprime_le IS NULL ORDER BY libelle"
        );
    }

    public function creer(array $data): int
    {
        return $this->db->insert("
            INSERT INTO structure.categories_clients
                (code, libelle, remise_taux, description)
            VALUES (:code, :libelle, :remise, :desc)
        ", [
            ':code'    => strtoupper(trim($data['code'])),
            ':libelle' => $data['libelle'],
            ':remise'  => (float)($data['remise_taux'] ?? 0),
            ':desc'    => $data['description'] ?: null,
        ]);
    }

    public function modifier(int $id, array $data): bool
    {
        return $this->db->execute("
            UPDATE structure.categories_clients
            SET code = :code, libelle = :libelle, remise_taux = :remise,
                description = :desc, est_actif = :actif
            WHERE id = :id AND supprime_le IS NULL
        ", [
            ':code'    => strtoupper(trim($data['code'])),
            ':libelle' => $data['libelle'],
            ':remise'  => (float)($data['remise_taux'] ?? 0),
            ':desc'    => $data['description'] ?: null,
            ':actif'   => isset($data['est_actif']) ? 'true' : 'false',
            ':id'      => $id,
        ]) > 0;
    }
}

/**
 * Modèle – Clients
 * Table : structure.clients
 */
class Client extends Model
{
    protected string $table = 'structure.clients';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['c.supprime_le IS NULL'];
        $params = [];
        if (!empty($filtres['categorie_id'])) {
            $where[]       = 'c.categorie_id = :cat';
            $params[':cat'] = (int)$filtres['categorie_id'];
        }
        if (!empty($filtres['search'])) {
            $where[]      = "(c.code ILIKE :s OR c.raison_sociale ILIKE :s OR c.ville ILIKE :s)";
            $params[':s'] = '%' . $filtres['search'] . '%';
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.clients c WHERE $whereSql", $params
        )['n'];

        $data = $this->db->fetchAll("
            SELECT c.*, cat.libelle AS categorie, cat.remise_taux
            FROM structure.clients c
            LEFT JOIN structure.categories_clients cat ON cat.id = c.categorie_id
            WHERE $whereSql
            ORDER BY c.raison_sociale
            LIMIT $perPage OFFSET $offset
        ", $params);

        return ['data' => $data, 'total' => $total,
                'per_page' => $perPage, 'current_page' => $page,
                'last_page' => (int)ceil($total / $perPage)];
    }

    public function creer(array $data, int $userId): int
    {
        if ($this->codeExiste($data['code'])) {
            throw new \RuntimeException("Le code client « {$data['code']} » existe déjà.");
        }
        return $this->db->insert("
            INSERT INTO structure.clients
                (categorie_id, code, raison_sociale, nom_contact,
                 adresse, ville, telephone, email, nif, rc, plafond_credit)
            VALUES (:cat, :code, :rs, :contact,
                    :adresse, :ville, :tel, :email, :nif, :rc, :plafond)
        ", [
            ':cat'     => $data['categorie_id'] ?: null,
            ':code'    => strtoupper(trim($data['code'])),
            ':rs'      => $data['raison_sociale'],
            ':contact' => $data['nom_contact']   ?: null,
            ':adresse' => $data['adresse']        ?: null,
            ':ville'   => $data['ville']          ?: null,
            ':tel'     => $data['telephone']      ?: null,
            ':email'   => $data['email']          ?: null,
            ':nif'     => $data['nif']            ?: null,
            ':rc'      => $data['rc']             ?: null,
            ':plafond' => (float)($data['plafond_credit'] ?? 0),
        ]);
    }

    public function modifier(int $id, array $data): bool
    {
        return $this->db->execute("
            UPDATE structure.clients
            SET categorie_id = :cat, code = :code, raison_sociale = :rs,
                nom_contact = :contact, adresse = :adresse, ville = :ville,
                telephone = :tel, email = :email, nif = :nif, rc = :rc,
                plafond_credit = :plafond, est_actif = :actif
            WHERE id = :id AND supprime_le IS NULL
        ", [
            ':cat'     => $data['categorie_id']  ?: null,
            ':code'    => strtoupper(trim($data['code'])),
            ':rs'      => $data['raison_sociale'],
            ':contact' => $data['nom_contact']   ?: null,
            ':adresse' => $data['adresse']        ?: null,
            ':ville'   => $data['ville']          ?: null,
            ':tel'     => $data['telephone']      ?: null,
            ':email'   => $data['email']          ?: null,
            ':nif'     => $data['nif']            ?: null,
            ':rc'      => $data['rc']             ?: null,
            ':plafond' => (float)($data['plafond_credit'] ?? 0),
            ':actif'   => isset($data['est_actif']) ? 'true' : 'false',
            ':id'      => $id,
        ]) > 0;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool
    {
        return (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.clients
             WHERE code = :code AND id <> :id AND supprime_le IS NULL",
            [':code' => strtoupper(trim($code)), ':id' => $excludeId]
        )['n'] > 0;
    }
}
