<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * Classe Database – Singleton PDO pour PostgreSQL
 * Pattern Singleton : une seule connexion partagée dans tout le module.
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $cfg = require ROOT_PATH . '/config/database.php';

        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $cfg['host'],
            $cfg['port'],
            $cfg['dbname']
        );

        try {
            $this->pdo = new PDO($dsn, $cfg['user'], $cfg['password'], $cfg['options']);
            // Toujours travailler en UTF-8
            $this->pdo->exec("SET NAMES 'UTF8'");
            // Schéma de recherche : les schémas du projet + schéma public
            $this->pdo->exec("SET search_path TO approvisionnement, structure, utilisateurs, audit, public");
        } catch (PDOException $e) {
            // Ne jamais exposer les détails de connexion en prod
            error_log('[DB] Erreur connexion : ' . $e->getMessage());
            throw new \RuntimeException('Impossible de se connecter à la base de données.');
        }
    }

    /** Empêche le clonage */
    private function __clone() {}

    /**
     * Retourne l'instance unique.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Accès direct à l'objet PDO sous-jacent.
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    // -----------------------------------------------------------------------
    // Méthodes d'aide courantes
    // -----------------------------------------------------------------------

    /**
     * Exécute une requête SELECT et retourne tous les résultats.
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Exécute une requête SELECT et retourne une seule ligne.
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Exécute INSERT / UPDATE / DELETE et retourne le nombre de lignes affectées.
     */
    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * INSERT avec récupération du dernier ID inséré (RETURNING id).
     */
    public function insert(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql . ' RETURNING id');
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int) ($row['id'] ?? 0);
    }

    /** Début de transaction */
    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    /** Commit */
    public function commit(): void
    {
        $this->pdo->commit();
    }

    /** Rollback */
    public function rollback(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }
}
