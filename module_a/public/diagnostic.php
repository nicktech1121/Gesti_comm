<?php
/**
 * SCRIPT DE DIAGNOSTIC – Module A
 * Accès : http://localhost/module_a/public/diagnostic.php
 * SUPPRIMER ce fichier en production !
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Diagnostic – Module A</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding:30px;background:#f4f6f5;font-family:sans-serif}</style>
</head>
<body>
<div class="container" style="max-width:800px">
<h3 class="mb-4">🔍 Diagnostic – Module A Approvisionnement</h3>

<?php
function check(string $label, bool $ok, string $detail = ''): void {
    $icon  = $ok ? '✅' : '❌';
    $color = $ok ? 'success' : 'danger';
    echo "<div class='alert alert-$color py-2 mb-2'><strong>$icon $label</strong>";
    if ($detail) echo "<br><small>$detail</small>";
    echo "</div>";
}

// 1. Version PHP
$phpOk = version_compare(PHP_VERSION, '8.1.0', '>=');
check('PHP ' . PHP_VERSION, $phpOk, $phpOk ? '' : 'PHP 8.1+ requis');

// 2. Extension PDO
check('Extension PDO', extension_loaded('pdo'), '');

// 3. Extension PDO PostgreSQL
$pdoPgOk = extension_loaded('pdo_pgsql');
check('Extension pdo_pgsql', $pdoPgOk,
    $pdoPgOk ? '' : 'Activer extension=pdo_pgsql dans php.ini puis redémarrer Apache');

// 4. Extension mbstring
check('Extension mbstring', extension_loaded('mbstring'), '');

// 5. Fichier de config
$cfgFile = dirname(__DIR__) . '/config/database.php';
check('Fichier config/database.php', file_exists($cfgFile), $cfgFile);

// 6. Connexion PostgreSQL
if ($pdoPgOk && file_exists($cfgFile)) {
    $cfg = require $cfgFile;
    try {
        $dsn = "pgsql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']}";
        $pdo = new PDO($dsn, $cfg['user'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        check('Connexion PostgreSQL', true, "Host: {$cfg['host']}:{$cfg['port']} / DB: {$cfg['dbname']}");

        // 7. Schémas
        $schemas = $pdo->query("SELECT schema_name FROM information_schema.schemata WHERE schema_name IN ('structure','approvisionnement','utilisateurs','audit','ventes')")->fetchAll(PDO::FETCH_COLUMN);
        $expected = ['structure', 'approvisionnement', 'utilisateurs', 'audit'];
        foreach ($expected as $s) {
            check("Schéma '$s'", in_array($s, $schemas),
                in_array($s, $schemas) ? '' : "Schéma manquant → exécuter schema_complet.sql");
        }

        // 8. Tables principales
        $tables = [
            'approvisionnement.bons_commande',
            'approvisionnement.bons_reception',
            'approvisionnement.factures_fourn',
            'approvisionnement.entrees_dons',
            'approvisionnement.bons_entree',
            'structure.produits',
            'structure.fournisseurs',
            'structure.banques',
            'utilisateurs.utilisateurs',
        ];
        foreach ($tables as $t) {
            [$sc, $tb] = explode('.', $t);
            $exists = $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$sc' AND table_name='$tb'")->fetchColumn();
            check("Table $t", (bool)$exists);
        }

        // 9. Utilisateur admin
        $pdo->exec("SET search_path TO utilisateurs, structure, approvisionnement, audit, public");
        $admin = $pdo->query("SELECT COUNT(*) FROM utilisateurs.utilisateurs WHERE login='admin'")->fetchColumn();
        check('Utilisateur admin', (bool)$admin, $admin ? '' : "Exécuter seed: INSERT INTO utilisateurs.utilisateurs ...");

        // 10. Compteurs
        $cptrs = $pdo->query("SELECT COUNT(*) FROM structure.compteurs")->fetchColumn();
        check('Compteurs de numérotation (' . $cptrs . ')', $cptrs >= 10, '');

        // 11. Produits de test
        $prods = $pdo->query("SELECT COUNT(*) FROM structure.produits WHERE supprime_le IS NULL")->fetchColumn();
        check("Produits dans la BD ($prods)", $prods > 0,
            $prods == 0 ? "Exécuter database/seed_test.sql pour avoir des données de test" : '');

        // 12. Fournisseurs de test
        $fourns = $pdo->query("SELECT COUNT(*) FROM structure.fournisseurs WHERE supprime_le IS NULL")->fetchColumn();
        check("Fournisseurs dans la BD ($fourns)", $fourns > 0,
            $fourns == 0 ? "Exécuter database/seed_test.sql" : '');

    } catch (\Throwable $e) {
        check('Connexion PostgreSQL', false, $e->getMessage());
    }
} else {
    echo "<div class='alert alert-warning'>⚠️ Impossible de tester la connexion DB (pdo_pgsql non chargé ou config manquante).</div>";
}

// 13. Droits d'écriture sur les logs (si applicable)
check('Répertoire public/ accessible', is_readable(__DIR__), '');
?>

<hr>
<div class="alert alert-warning">
    <strong>⚠️ Sécurité :</strong> Supprimer ce fichier <code>diagnostic.php</code> avant la mise en production !
</div>

<h5 class="mt-4">URLs de test rapide</h5>
<ul>
    <li><a href="index.php">🏠 Tableau de bord</a></li>
    <li><a href="index.php?controller=boncommande&action=index">📋 Bons de commande</a></li>
    <li><a href="index.php?controller=boncommande&action=creer">➕ Créer un BC</a></li>
    <li><a href="index.php?controller=bonreception&action=index">📦 Réceptions</a></li>
    <li><a href="index.php?controller=facturefournisseur&action=index">🧾 Factures</a></li>
    <li><a href="index.php?controller=entreedon&action=index">🎁 Dons</a></li>
    <li><a href="index.php?controller=bonentree&action=index">📥 Bons d'entrée</a></li>
    <li><a href="index.php?controller=etatachat&action=parjour">📊 État par jour</a></li>
    <li><a href="index.php?controller=etatachat&action=annuel">📈 État annuel</a></li>
</ul>
</div>
</body>
</html>
