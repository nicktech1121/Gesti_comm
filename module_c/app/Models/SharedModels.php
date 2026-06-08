<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Banques
 */
class Banque extends Model
{
    protected string $table = 'structure.banques';

    public function liste(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;
        $total  = (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.banques WHERE supprime_le IS NULL"
        )['n'];

        $data = $this->db->fetchAll("
            SELECT b.*,
                   (SELECT COALESCE(SUM(vb.montant),0)
                    FROM structure.versements_banque vb
                    WHERE vb.banque_id = b.id AND vb.supprime_le IS NULL) AS total_verses
            FROM structure.banques b
            WHERE b.supprime_le IS NULL
            ORDER BY b.nom
            LIMIT $perPage OFFSET $offset
        ");

        return ['data' => $data, 'total' => $total,
                'per_page' => $perPage, 'current_page' => $page,
                'last_page' => (int)ceil($total / $perPage)];
    }

    public function creer(array $data, int $userId): int
    {
        if ($this->codeExiste($data['code'])) {
            throw new \RuntimeException("Le code banque « {$data['code']} » existe déjà.");
        }
        return $this->db->insert("
            INSERT INTO structure.banques (code, nom, adresse, telephone)
            VALUES (:code, :nom, :adresse, :tel)
        ", [
            ':code'    => strtoupper(trim($data['code'])),
            ':nom'     => $data['nom'],
            ':adresse' => $data['adresse'] ?: null,
            ':tel'     => $data['telephone'] ?: null,
        ]);
    }

    public function modifier(int $id, array $data): bool
    {
        return $this->db->execute("
            UPDATE structure.banques
            SET code = :code, nom = :nom, adresse = :adresse,
                telephone = :tel, est_actif = :actif
            WHERE id = :id AND supprime_le IS NULL
        ", [
            ':code'    => strtoupper(trim($data['code'])),
            ':nom'     => $data['nom'],
            ':adresse' => $data['adresse'] ?: null,
            ':tel'     => $data['telephone'] ?: null,
            ':actif'   => isset($data['est_actif']) ? 'true' : 'false',
            ':id'      => $id,
        ]) > 0;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool
    {
        return (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.banques
             WHERE code = :code AND id <> :id AND supprime_le IS NULL",
            [':code' => strtoupper(trim($code)), ':id' => $excludeId]
        )['n'] > 0;
    }
}

/**
 * Modèle – Versements en banque
 */
class VersementBanque extends Model
{
    protected string $table = 'structure.versements_banque';

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['vb.supprime_le IS NULL'];
        $params = [];
        if (!empty($filtres['banque_id'])) {
            $where[]        = 'vb.banque_id = :bid';
            $params[':bid'] = (int)$filtres['banque_id'];
        }
        if (!empty($filtres['date_debut'])) {
            $where[]       = 'vb.date_versement >= :dd';
            $params[':dd'] = $filtres['date_debut'];
        }
        if (!empty($filtres['date_fin'])) {
            $where[]       = 'vb.date_versement <= :df';
            $params[':df'] = $filtres['date_fin'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.versements_banque vb WHERE $whereSql", $params
        )['n'];

        $data = $this->db->fetchAll("
            SELECT vb.*, b.nom AS banque_nom, b.code AS banque_code,
                   u.nom || ' ' || u.prenom AS agent
            FROM structure.versements_banque vb
            JOIN structure.banques b             ON b.id = vb.banque_id
            JOIN utilisateurs.utilisateurs u     ON u.id = vb.utilisateur_id
            WHERE $whereSql
            ORDER BY vb.date_versement DESC, vb.id DESC
            LIMIT $perPage OFFSET $offset
        ", $params);

        return ['data' => $data, 'total' => $total,
                'per_page' => $perPage, 'current_page' => $page,
                'last_page' => (int)ceil($total / $perPage)];
    }

    public function creer(array $data, int $userId): int
    {
        $this->db->beginTransaction();
        try {
            $id = $this->db->insert("
                INSERT INTO structure.versements_banque
                    (banque_id, utilisateur_id, montant, date_versement, reference, motif)
                VALUES (:bid, :uid, :mt, :dv, :ref, :motif)
            ", [
                ':bid'   => $data['banque_id'],
                ':uid'   => $userId,
                ':mt'    => (float)$data['montant'],
                ':dv'    => $data['date_versement'],
                ':ref'   => $data['reference'] ?: null,
                ':motif' => $data['motif']     ?: null,
            ]);
            // Mettre à jour le solde de la banque
            $this->db->execute(
                "UPDATE structure.banques SET solde = solde + :mt WHERE id = :bid",
                [':mt' => (float)$data['montant'], ':bid' => $data['banque_id']]
            );
            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function etatParPeriode(string $dateDebut, string $dateFin): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM structure.v_versements_banque
             WHERE date_versement BETWEEN :dd AND :df",
            [':dd' => $dateDebut, ':df' => $dateFin]
        );
    }
}

/**
 * Modèle – Unités de mesure
 */
class UniteMesure extends Model
{
    protected string $table = 'structure.unites_mesure';

    public function toutes(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM structure.unites_mesure WHERE est_actif = TRUE ORDER BY libelle"
        );
    }
}
