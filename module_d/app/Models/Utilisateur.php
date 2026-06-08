<?php

namespace Models;

use Core\Model;

/**
 * Modèle Utilisateur
 * Module D - Gestion des Utilisateurs
 */
class Utilisateur extends Model
{
    protected string $table    = 'utilisateurs.utilisateurs';
    protected string $schema   = 'utilisateurs';
    protected string $sequence = 'utilisateurs.utilisateurs_id_seq';

    /**
     * Tous les utilisateurs avec groupe
     */
    public function tousAvecGroupe(bool $avecSupprimes = false): array
    {
        $where = $avecSupprimes ? '' : 'WHERE u.supprime_le IS NULL';
        return $this->db->fetchAll(
            "SELECT u.*, g.nom AS groupe_nom
             FROM utilisateurs.utilisateurs u
             LEFT JOIN utilisateurs.groupes g ON g.id = u.groupe_id
             {$where}
             ORDER BY u.supprime_le NULLS FIRST, u.nom, u.prenom"
        );
    }

    /**
     * Trouver par login pour l'authentification
     */
    public function trouverParLogin(string $login): array|false
    {
        return $this->db->fetchOne(
            "SELECT u.*, g.nom AS groupe_nom
             FROM utilisateurs.utilisateurs u
             LEFT JOIN utilisateurs.groupes g ON g.id = u.groupe_id
             WHERE u.login = :login AND u.supprime_le IS NULL",
            [':login' => $login]
        );
    }

    /**
     * Vérifier le mot de passe (bcrypt via PostgreSQL)
     */
    public function verifierMotDePasse(string $login, string $motDePasse): array|false
    {
        // On récupère l'utilisateur et on vérifie avec password_verify côté PHP
        $user = $this->trouverParLogin($login);
        if (!$user) return false;
        if (!$user['est_actif']) return false;

        if (password_verify($motDePasse, $user['mot_de_passe'])) {
            // Mettre à jour la dernière connexion
            $this->db->execute(
                "UPDATE utilisateurs.utilisateurs SET derniere_cnx = NOW() WHERE id = :id",
                [':id' => $user['id']]
            );
            return $user;
        }
        return false;
    }

    /**
     * Charger les droits d'un utilisateur via son groupe
     */
    public function chargerDroits(int $userId): array
    {
        $rows = $this->db->fetchAll(
            "SELECT d.code
             FROM utilisateurs.droits d
             JOIN utilisateurs.groupe_droits gd ON gd.droit_id = d.id
             JOIN utilisateurs.utilisateurs u   ON u.groupe_id = gd.groupe_id
             WHERE u.id = :uid AND u.supprime_le IS NULL",
            [':uid' => $userId]
        );
        $droits = array_column($rows, 'code');

        // Administrateur = tous droits (groupe id=1)
        $user = $this->findById($userId);
        if ($user && $user['groupe_id'] == 1) {
            $droits[] = 'ALL';
        }
        return $droits;
    }

    /**
     * Créer un utilisateur
     */
    public function creer(array $data): int
    {
        $hash = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => 12]);

        $this->db->execute(
            "INSERT INTO utilisateurs.utilisateurs
             (groupe_id, nom, prenom, login, mot_de_passe, email, telephone, est_actif)
             VALUES (:gid, :nom, :prenom, :login, :mdp, :email, :tel, :actif)",
            [
                ':gid'    => $data['groupe_id'],
                ':nom'    => $data['nom'],
                ':prenom' => $data['prenom'],
                ':login'  => $data['login'],
                ':mdp'    => $hash,
                ':email'  => $data['email'] ?? null,
                ':tel'    => $data['telephone'] ?? null,
                ':actif'  => isset($data['est_actif']) ? 'true' : 'false',
            ]
        );
        $id = (int)$this->db->lastInsertId($this->sequence);

        // Créer les paramètres de connexion par défaut
        $this->db->execute(
            "INSERT INTO utilisateurs.parametres_connexion (utilisateur_id)
             VALUES (:uid) ON CONFLICT (utilisateur_id) DO NOTHING",
            [':uid' => $id]
        );

        return $id;
    }

    /**
     * Modifier un utilisateur
     */
    public function modifier(int $id, array $data): bool
    {
        $sql = "UPDATE utilisateurs.utilisateurs
                SET groupe_id = :gid, nom = :nom, prenom = :prenom,
                    email = :email, telephone = :tel, est_actif = :actif,
                    modifie_le = NOW()
                WHERE id = :id AND supprime_le IS NULL";

        return $this->db->execute($sql, [
            ':id'    => $id,
            ':gid'   => $data['groupe_id'],
            ':nom'   => $data['nom'],
            ':prenom'=> $data['prenom'],
            ':email' => $data['email'] ?? null,
            ':tel'   => $data['telephone'] ?? null,
            ':actif' => isset($data['est_actif']) ? 'true' : 'false',
        ]) > 0;
    }

    /**
     * Changer le mot de passe
     */
    public function changerMotDePasse(int $id, string $nouveauMdp): bool
    {
        $hash = password_hash($nouveauMdp, PASSWORD_BCRYPT, ['cost' => 12]);
        return $this->db->execute(
            "UPDATE utilisateurs.utilisateurs
             SET mot_de_passe = :mdp, modifie_le = NOW()
             WHERE id = :id AND supprime_le IS NULL",
            [':id' => $id, ':mdp' => $hash]
        ) > 0;
    }

    /**
     * Soft delete
     */
    public function supprimer(int $id, int $parUserId): bool
    {
        $user = $this->findById($id);
        if (!$user) return false;
        $this->enregistrerCorbeille($id, $user['login'], $parUserId);
        return $this->softDelete($id, $parUserId);
    }

    /**
     * Basculer actif/inactif
     */
    public function toggleActif(int $id): bool
    {
        return $this->db->execute(
            "UPDATE utilisateurs.utilisateurs
             SET est_actif = NOT est_actif, modifie_le = NOW()
             WHERE id = :id AND supprime_le IS NULL",
            [':id' => $id]
        ) > 0;
    }

    /**
     * Journal de connexion
     */
    public function journaliserConnexion(int|null $userId, string $login, bool $succes, string $ip, string $motif = ''): void
    {
        $this->db->execute(
            "INSERT INTO utilisateurs.journal_connexions
             (utilisateur_id, login_tente, ip_adresse, succes, motif_echec)
             VALUES (:uid, :login, :ip, :succes, :motif)",
            [
                ':uid'    => $userId,
                ':login'  => $login,
                ':ip'     => $ip,
                ':succes' => $succes ? 'true' : 'false',
                ':motif'  => $motif,
            ]
        );
    }

    /**
     * Obtenir les paramètres de connexion
     */
    public function getParametres(int $userId): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM utilisateurs.parametres_connexion WHERE utilisateur_id = :uid",
            [':uid' => $userId]
        );
    }

    /**
     * Mettre à jour les paramètres de connexion
     */
    public function majParametres(int $userId, array $data): bool
    {
        return $this->db->execute(
            "UPDATE utilisateurs.parametres_connexion
             SET tentatives_max = :tmax, duree_session = :dsess,
                 theme_ui = :theme, langue = :langue, modifie_le = NOW()
             WHERE utilisateur_id = :uid",
            [
                ':uid'   => $userId,
                ':tmax'  => (int)($data['tentatives_max'] ?? 5),
                ':dsess' => (int)($data['duree_session'] ?? 30),
                ':theme' => $data['theme_ui'] ?? 'light',
                ':langue'=> $data['langue'] ?? 'fr',
            ]
        ) > 0;
    }

    /**
     * Journal des connexions récentes
     */
    public function getJournal(int $limit = 50): array
    {
        return $this->db->fetchAll(
            "SELECT jc.*, u.nom, u.prenom
             FROM utilisateurs.journal_connexions jc
             LEFT JOIN utilisateurs.utilisateurs u ON u.id = jc.utilisateur_id
             ORDER BY jc.connecte_le DESC
             LIMIT :lim",
            [':lim' => $limit]
        );
    }

    /**
     * Statistiques dashboard
     */
    public function getStats(): array
    {
        return $this->db->fetchOne(
            "SELECT
                COUNT(*) FILTER (WHERE supprime_le IS NULL)        AS total,
                COUNT(*) FILTER (WHERE est_actif AND supprime_le IS NULL) AS actifs,
                COUNT(*) FILTER (WHERE NOT est_actif AND supprime_le IS NULL) AS inactifs,
                COUNT(*) FILTER (WHERE supprime_le IS NOT NULL)    AS supprimes,
                COUNT(*) FILTER (WHERE derniere_cnx > NOW() - INTERVAL '7 days'
                                   AND supprime_le IS NULL)        AS actifs_semaine
             FROM utilisateurs.utilisateurs"
        );
    }
}
