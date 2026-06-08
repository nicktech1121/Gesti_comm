<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Fournisseurs
 * Table : structure.fournisseurs
 */
class Fournisseur extends Model
{
    protected string $table = 'structure.fournisseurs';

    public function liste(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $where  = ['f.supprime_le IS NULL'];
        $params = [];
        if ($search !== '') {
            $where[]      = "(f.code ILIKE :s OR f.raison_sociale ILIKE :s OR f.ville ILIKE :s)";
            $params[':s'] = "%$search%";
        }
        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.fournisseurs f WHERE $whereSql", $params
        )['n'];

        $data = $this->db->fetchAll("
            SELECT f.*,
                   (SELECT COUNT(*) FROM approvisionnement.bons_commande bc
                    WHERE bc.fournisseur_id = f.id AND bc.supprime_le IS NULL) AS nb_commandes
            FROM structure.fournisseurs f
            WHERE $whereSql
            ORDER BY f.raison_sociale
            LIMIT $perPage OFFSET $offset
        ", $params);

        return ['data' => $data, 'total' => $total,
                'per_page' => $perPage, 'current_page' => $page,
                'last_page' => (int)ceil($total / $perPage)];
    }

    public function creer(array $data, int $userId): int
    {
        if ($this->codeExiste($data['code'])) {
            throw new \RuntimeException("Le code fournisseur « {$data['code']} » existe déjà.");
        }
        return $this->db->insert("
            INSERT INTO structure.fournisseurs
                (code, raison_sociale, nom_contact, adresse, ville,
                 telephone, email, nif, rc, delai_livraison)
            VALUES (:code, :rs, :contact, :adresse, :ville,
                    :tel, :email, :nif, :rc, :delai)
        ", [
            ':code'    => strtoupper(trim($data['code'])),
            ':rs'      => $data['raison_sociale'],
            ':contact' => $data['nom_contact']    ?: null,
            ':adresse' => $data['adresse']         ?: null,
            ':ville'   => $data['ville']           ?: null,
            ':tel'     => $data['telephone']       ?: null,
            ':email'   => $data['email']           ?: null,
            ':nif'     => $data['nif']             ?: null,
            ':rc'      => $data['rc']              ?: null,
            ':delai'   => (int)($data['delai_livraison'] ?? 0),
        ]);
    }

    public function modifier(int $id, array $data): bool
    {
        return $this->db->execute("
            UPDATE structure.fournisseurs
            SET code = :code, raison_sociale = :rs, nom_contact = :contact,
                adresse = :adresse, ville = :ville, telephone = :tel,
                email = :email, nif = :nif, rc = :rc,
                delai_livraison = :delai, est_actif = :actif
            WHERE id = :id AND supprime_le IS NULL
        ", [
            ':code'    => strtoupper(trim($data['code'])),
            ':rs'      => $data['raison_sociale'],
            ':contact' => $data['nom_contact']    ?: null,
            ':adresse' => $data['adresse']         ?: null,
            ':ville'   => $data['ville']           ?: null,
            ':tel'     => $data['telephone']       ?: null,
            ':email'   => $data['email']           ?: null,
            ':nif'     => $data['nif']             ?: null,
            ':rc'      => $data['rc']              ?: null,
            ':delai'   => (int)($data['delai_livraison'] ?? 0),
            ':actif'   => isset($data['est_actif']) ? 'true' : 'false',
            ':id'      => $id,
        ]) > 0;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool
    {
        return (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.fournisseurs
             WHERE code = :code AND id <> :id AND supprime_le IS NULL",
            [':code' => strtoupper(trim($code)), ':id' => $excludeId]
        )['n'] > 0;
    }
}
