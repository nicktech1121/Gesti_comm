<?php
namespace App\Models;

use App\Core\Model;

/**
 * Modèle – Produits (père, fils, fractionnement)
 * Table : structure.produits
 */
class Produit extends Model
{
    protected string $table = 'structure.produits';

    // ── Lecture ────────────────────────────────────────────

    public function liste(int $page = 1, int $perPage = 20, array $filtres = []): array
    {
        $where  = ['p.supprime_le IS NULL'];
        $params = [];

        if (!empty($filtres['famille_id'])) {
            $where[]        = 'p.famille_id = :fam';
            $params[':fam'] = (int)$filtres['famille_id'];
        }
        if (!empty($filtres['type_produit'])) {
            $where[]         = 'p.type_produit = :tp';
            $params[':tp']   = $filtres['type_produit'];
        }
        if (!empty($filtres['search'])) {
            $where[]         = "(p.code ILIKE :s OR p.designation ILIKE :s)";
            $params[':s']    = '%' . $filtres['search'] . '%';
        }
        if (isset($filtres['alerte_stock']) && $filtres['alerte_stock']) {
            $where[] = 'p.stock_actuel <= p.stock_min';
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = (int)$this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.produits p WHERE $whereSql", $params
        )['n'];

        $data = $this->db->fetchAll("
            SELECT p.*, fp.libelle AS famille, fp.code AS famille_code,
                   um.libelle AS unite,
                   pp.designation AS produit_pere_nom,
                   CASE WHEN p.stock_actuel <= 0          THEN 'RUPTURE'
                        WHEN p.stock_actuel <= p.stock_min THEN 'CRITIQUE'
                        ELSE 'OK' END AS etat_stock
            FROM structure.produits p
            JOIN structure.familles_produits fp ON fp.id = p.famille_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            LEFT JOIN structure.produits pp      ON pp.id = p.produit_pere_id
            WHERE $whereSql
            ORDER BY fp.libelle, p.designation
            LIMIT $perPage OFFSET $offset
        ", $params);

        return ['data' => $data, 'total' => $total,
                'per_page' => $perPage, 'current_page' => $page,
                'last_page' => (int)ceil($total / $perPage)];
    }

    public function detail(int $id): ?array
    {
        $p = $this->db->fetchOne("
            SELECT p.*, fp.libelle AS famille, fp.code AS famille_code,
                   um.libelle AS unite, um.code AS unite_code,
                   pp.designation AS produit_pere_nom, pp.code AS produit_pere_code,
                   CASE WHEN p.stock_actuel <= 0          THEN 'RUPTURE'
                        WHEN p.stock_actuel <= p.stock_min THEN 'CRITIQUE'
                        ELSE 'OK' END AS etat_stock
            FROM structure.produits p
            JOIN structure.familles_produits fp ON fp.id = p.famille_id
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            LEFT JOIN structure.produits pp      ON pp.id = p.produit_pere_id
            WHERE p.id = :id AND p.supprime_le IS NULL
        ", [':id' => $id]);

        if (!$p) return null;

        // Règles de fractionnement (si produit père)
        $p['regles_fractionnement'] = $this->db->fetchAll("
            SELECT rf.*, pf.code AS fils_code, pf.designation AS fils_nom,
                   um.libelle AS fils_unite
            FROM structure.regles_fractionnement rf
            JOIN structure.produits pf        ON pf.id = rf.produit_fils_id
            LEFT JOIN structure.unites_mesure um ON um.id = pf.unite_id
            WHERE rf.produit_pere_id = :id AND rf.est_actif = TRUE
        ", [':id' => $id]);

        // Produits fils directs
        $p['produits_fils'] = $this->db->fetchAll("
            SELECT p2.*, um.libelle AS unite
            FROM structure.produits p2
            LEFT JOIN structure.unites_mesure um ON um.id = p2.unite_id
            WHERE p2.produit_pere_id = :id AND p2.supprime_le IS NULL
        ", [':id' => $id]);

        return $p;
    }

    public function parFamille(int $familleId): array
    {
        return $this->db->fetchAll("
            SELECT p.*, um.libelle AS unite,
                   CASE WHEN p.stock_actuel <= 0          THEN 'RUPTURE'
                        WHEN p.stock_actuel <= p.stock_min THEN 'CRITIQUE'
                        ELSE 'OK' END AS etat_stock
            FROM structure.produits p
            LEFT JOIN structure.unites_mesure um ON um.id = p.unite_id
            WHERE p.famille_id = :fid AND p.supprime_le IS NULL
            ORDER BY p.designation
        ", [':fid' => $familleId]);
    }

    // ── Écriture ───────────────────────────────────────────

    public function creer(array $data, int $userId): int
    {
        if ($this->codeExiste($data['code'])) {
            throw new \RuntimeException("Le code produit « {$data['code']} » existe déjà.");
        }
        return $this->db->insert("
            INSERT INTO structure.produits
                (famille_id, produit_pere_id, code, designation, description,
                 unite_id, type_produit, prix_achat, prix_vente, tva_taux,
                 stock_min, est_perissable)
            VALUES (:fam, :pere, :code, :desig, :desc,
                    :unite, :type, :pa, :pv, :tva, :smin, :peris)
        ", [
            ':fam'   => $data['famille_id'],
            ':pere'  => $data['produit_pere_id'] ?: null,
            ':code'  => strtoupper(trim($data['code'])),
            ':desig' => $data['designation'],
            ':desc'  => $data['description'] ?: null,
            ':unite' => $data['unite_id'] ?: null,
            ':type'  => $data['type_produit'] ?? 'STANDARD',
            ':pa'    => (float)$data['prix_achat'],
            ':pv'    => (float)$data['prix_vente'],
            ':tva'   => (float)($data['tva_taux'] ?? 0),
            ':smin'  => (float)($data['stock_min'] ?? 0),
            ':peris' => isset($data['est_perissable']) ? 'true' : 'false',
        ]);
    }

    public function modifier(int $id, array $data): bool
    {
        return $this->db->execute("
            UPDATE structure.produits
            SET famille_id = :fam, code = :code, designation = :desig,
                description = :desc, unite_id = :unite, type_produit = :type,
                prix_achat = :pa, prix_vente = :pv, tva_taux = :tva,
                stock_min = :smin, est_perissable = :peris, est_actif = :actif
            WHERE id = :id AND supprime_le IS NULL
        ", [
            ':fam'   => $data['famille_id'],
            ':code'  => strtoupper(trim($data['code'])),
            ':desig' => $data['designation'],
            ':desc'  => $data['description'] ?: null,
            ':unite' => $data['unite_id'] ?: null,
            ':type'  => $data['type_produit'] ?? 'STANDARD',
            ':pa'    => (float)$data['prix_achat'],
            ':pv'    => (float)$data['prix_vente'],
            ':tva'   => (float)($data['tva_taux'] ?? 0),
            ':smin'  => (float)($data['stock_min'] ?? 0),
            ':peris' => isset($data['est_perissable']) ? 'true' : 'false',
            ':actif' => isset($data['est_actif'])      ? 'true' : 'false',
            ':id'    => $id,
        ]) > 0;
    }

    // ── Fractionnement ─────────────────────────────────────

    /**
     * Fractionner un produit père en produits fils.
     * Transfère du stock père vers les fils selon les règles définies.
     */
    public function fractionner(int $pereId, float $quantitePere, int $userId): array
    {
        $pere = $this->detail($pereId);
        if (!$pere) throw new \RuntimeException('Produit père introuvable.');
        if ($pere['type_produit'] !== 'FRACTIONNE') {
            throw new \RuntimeException('Ce produit n\'est pas de type FRACTIONNE.');
        }
        if ((float)$pere['stock_actuel'] < $quantitePere) {
            throw new \RuntimeException(
                "Stock père insuffisant : disponible " . fmtNum($pere['stock_actuel'])
                . ", demandé " . fmtNum($quantitePere) . "."
            );
        }
        if (empty($pere['regles_fractionnement'])) {
            throw new \RuntimeException('Aucune règle de fractionnement définie pour ce produit.');
        }

        $this->db->beginTransaction();
        try {
            // Décrémenter stock père
            $this->db->execute(
                "SELECT structure.fn_maj_stock(:id, :qte, 'SORTIE')",
                [':id' => $pereId, ':qte' => $quantitePere]
            );

            $resultats = [];
            foreach ($pere['regles_fractionnement'] as $regle) {
                $qteFils = $quantitePere * (float)$regle['quantite_fils'];
                // Incrémenter stock fils
                $this->db->execute(
                    "SELECT structure.fn_maj_stock(:id, :qte, 'ENTREE')",
                    [':id' => $regle['produit_fils_id'], ':qte' => $qteFils]
                );
                $resultats[] = [
                    'fils_nom'  => $regle['fils_nom'],
                    'fils_code' => $regle['fils_code'],
                    'quantite'  => $qteFils,
                    'unite'     => $regle['fils_unite'],
                ];
            }

            $this->db->commit();
            return $resultats;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    // ── Règles de fractionnement ───────────────────────────

    public function ajouterRegle(int $pereId, int $filsId, float $qte): bool
    {
        $existing = $this->db->fetchOne(
            "SELECT id FROM structure.regles_fractionnement
             WHERE produit_pere_id = :p AND produit_fils_id = :f",
            [':p' => $pereId, ':f' => $filsId]
        );
        if ($existing) {
            return $this->db->execute(
                "UPDATE structure.regles_fractionnement
                 SET quantite_fils = :qte, est_actif = TRUE
                 WHERE produit_pere_id = :p AND produit_fils_id = :f",
                [':qte' => $qte, ':p' => $pereId, ':f' => $filsId]
            ) > 0;
        }
        return $this->db->execute(
            "INSERT INTO structure.regles_fractionnement
                 (produit_pere_id, produit_fils_id, quantite_fils)
             VALUES (:p, :f, :qte)",
            [':p' => $pereId, ':f' => $filsId, ':qte' => $qte]
        ) > 0;
    }

    public function supprimerRegle(int $regleId): bool
    {
        return $this->db->execute(
            "UPDATE structure.regles_fractionnement SET est_actif = FALSE WHERE id = :id",
            [':id' => $regleId]
        ) > 0;
    }

    // ── Helpers ────────────────────────────────────────────

    public function codeExiste(string $code, int $excludeId = 0): bool
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) AS n FROM structure.produits
             WHERE code = :code AND id <> :id AND supprime_le IS NULL",
            [':code' => strtoupper(trim($code)), ':id' => $excludeId]
        );
        return (int)$row['n'] > 0;
    }

    public function tableauBordStock(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM structure.v_tableau_bord_stock ORDER BY etat_stock, famille, designation"
        );
    }

    public function alertesStock(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM structure.v_tableau_bord_stock
             WHERE etat_stock IN ('RUPTURE','CRITIQUE')
             ORDER BY etat_stock, designation"
        );
    }
}
