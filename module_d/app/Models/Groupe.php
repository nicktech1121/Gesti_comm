<?php

namespace Models;

use Core\Model;

/**
 * Modèle Groupe d'utilisateurs
 * Module D - Gestion des Utilisateurs
 */
class Groupe extends Model
{
    protected string $table    = 'utilisateurs.groupes';
    protected string $schema   = 'utilisateurs';
    protected string $sequence = 'utilisateurs.groupes_id_seq';

    /**
     * Tous les groupes actifs
     */
    public function tousActifs(): array
    {
        return $this->db->fetchAll(
            "SELECT g.*, COUNT(u.id) AS nb_utilisateurs
             FROM utilisateurs.groupes g
             LEFT JOIN utilisateurs.utilisateurs u
                    ON u.groupe_id = g.id AND u.supprime_le IS NULL
             WHERE g.supprime_le IS NULL
             GROUP BY g.id
             ORDER BY g.nom"
        );
    }

    /**
     * Tous les groupes y compris supprimés (corbeille)
     */
    public function tousAvecSupprimes(): array
    {
        return $this->db->fetchAll(
            "SELECT g.*, COUNT(u.id) AS nb_utilisateurs
             FROM utilisateurs.groupes g
             LEFT JOIN utilisateurs.utilisateurs u ON u.groupe_id = g.id
             GROUP BY g.id
             ORDER BY g.supprime_le NULLS FIRST, g.nom"
        );
    }

    /**
     * Créer un groupe
     */
    public function creer(string $nom, string $description): int
    {
        $this->db->execute(
            "INSERT INTO utilisateurs.groupes (nom, description)
             VALUES (:nom, :desc)",
            [':nom' => $nom, ':desc' => $description]
        );
        return (int)$this->db->lastInsertId($this->sequence);
    }

    /**
     * Modifier un groupe
     */
    public function modifier(int $id, string $nom, string $description): bool
    {
        return $this->db->execute(
            "UPDATE utilisateurs.groupes
             SET nom = :nom, description = :desc, modifie_le = NOW()
             WHERE id = :id AND supprime_le IS NULL",
            [':id' => $id, ':nom' => $nom, ':desc' => $description]
        ) > 0;
    }

    /**
     * Supprimer (soft delete + XML)
     */
    public function supprimer(int $id, int $parUserId): bool
    {
        // Vérifier qu'il n'y a pas d'utilisateurs actifs
        $count = $this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM utilisateurs.utilisateurs
             WHERE groupe_id = :id AND supprime_le IS NULL",
            [':id' => $id]
        );
        if ($count && (int)$count['n'] > 0) {
            throw new \RuntimeException('Impossible : ce groupe contient des utilisateurs actifs.');
        }
        $groupe = $this->findById($id);
        $this->enregistrerCorbeille($id, $groupe['nom'] ?? '', $parUserId);
        return $this->softDelete($id, $parUserId);
    }

    /**
     * Droits d'un groupe
     */
    public function getDroits(int $groupeId): array
    {
        return $this->db->fetchAll(
            "SELECT d.* FROM utilisateurs.droits d
             JOIN utilisateurs.groupe_droits gd ON gd.droit_id = d.id
             WHERE gd.groupe_id = :gid
             ORDER BY d.module, d.action",
            [':gid' => $groupeId]
        );
    }

    /**
     * Tous les droits disponibles
     */
    public function getTousDroits(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM utilisateurs.droits ORDER BY module, action"
        );
    }

    /**
     * Droits d'un groupe indexés par droit_id
     */
    public function getDroitsIds(int $groupeId): array
    {
        $rows = $this->db->fetchAll(
            "SELECT droit_id FROM utilisateurs.groupe_droits WHERE groupe_id = :gid",
            [':gid' => $groupeId]
        );
        return array_column($rows, 'droit_id');
    }

    /**
     * Affecter les droits à un groupe (remplace tous les droits existants)
     */
    public function affecterDroits(int $groupeId, array $droitIds, int $parUserId): void
    {
        $this->db->beginTransaction();
        try {
            // Supprimer anciens droits
            $this->db->execute(
                "DELETE FROM utilisateurs.groupe_droits WHERE groupe_id = :gid",
                [':gid' => $groupeId]
            );
            // Insérer nouveaux droits
            foreach ($droitIds as $droitId) {
                $this->db->execute(
                    "INSERT INTO utilisateurs.groupe_droits (groupe_id, droit_id, accorde_par)
                     VALUES (:gid, :did, :par)",
                    [':gid' => $groupeId, ':did' => (int)$droitId, ':par' => $parUserId]
                );
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}
