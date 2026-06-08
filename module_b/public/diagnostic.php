<?php
/**
 * SCRIPT DE DIAGNOSTIC – Module B Gestion des Ventes
 * Accès : http://localhost/module_b/public/diagnostic.php
 * SUPPRIMER ce fichier en production !
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Diagnostic – Module B Ventes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding:30px;background:#f4f6f9;font-family:sans-serif}.container{max-width:820px}</style>
</head>
<body>
<div class="container">
<h3 class="mb-4">🔍 Diagnostic – Module B Gestion des Ventes</h3>

<?php
function chk(string $label, bool $ok, string $detail = ''): void {
    $icon = $ok ? '✅' : '❌';
    $col  = $ok ? 'success' : 'danger';
    echo "<div class='alert alert-$col py-2 mb-2'><strong>$icon $label</strong>";
    if ($detail) echo "<br><small>$detail</small>";
    echo "</div>";
}

chk('PHP ' . PHP_VERSION, version_compare(PHP_VERSION, '8.1.0', '>='), '');
chk('Extension PDO',       extension_loaded('pdo'),        '');
chk('Extension pdo_pgsql', extension_loaded('pdo_pgsql'),
    extension_loaded('pdo_pgsql') ? '' : 'Activer extension=pdo_pgsql dans php.ini');
chk('Extension mbstring',  extension_loaded('mbstring'),   '');

$cfgFile = dirname(__DIR__) . '/config/database.php';
chk('config/database.php', file_exists($cfgFile), $cfgFile);

if (extension_loaded('pdo_pgsql') && file_exists($cfgFile)) {
    $cfg = require $cfgFile;
    try {
        $dsn = "pgsql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']}";
        $pdo = new PDO($dsn, $cfg['user'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        chk('Connexion PostgreSQL', true, "Host: {$cfg['host']}:{$cfg['port']} / DB: {$cfg['dbname']}");
        $pdo->exec("SET search_path TO ventes, structure, utilisateurs, audit, public");

        // Schémas
        $schemas = $pdo->query(
            "SELECT schema_name FROM information_schema.schemata
             WHERE schema_name IN ('ventes','structure','utilisateurs','audit')"
        )->fetchAll(PDO::FETCH_COLUMN);
        foreach (['ventes','structure','utilisateurs','audit'] as $s) {
            chk("Schéma '$s'", in_array($s, $schemas),
                in_array($s, $schemas) ? '' : 'Exécuter schema_complet.sql');
        }

        // Tables ventes
        $tables = [
            'ventes.commandes_client',
            'ventes.lignes_commande_client',
            'ventes.bons_livraison_client',
            'ventes.lignes_livraison_client',
            'ventes.factures_client',
            'ventes.lignes_facture_client',
            'ventes.reglements_client',
            'ventes.recus_client',
            'ventes.ventes_comptant',
            'ventes.lignes_vente_comptant',
            'ventes.bons_sortie',
            'ventes.lignes_bon_sortie',
        ];
        foreach ($tables as $t) {
            [$sc, $tb] = explode('.', $t);
            $exists = $pdo->query(
                "SELECT COUNT(*) FROM information_schema.tables
                 WHERE table_schema='$sc' AND table_name='$tb'"
            )->fetchColumn();
            chk("Table $t", (bool)$exists);
        }

        // Vues
        $vues = ['ventes.v_ventes_par_jour','ventes.v_ventes_annuel'];
        foreach ($vues as $v) {
            [$sc, $vn] = explode('.', $v);
            $exists = $pdo->query(
                "SELECT COUNT(*) FROM information_schema.views
                 WHERE table_schema='$sc' AND table_name='$vn'"
            )->fetchColumn();
            chk("Vue $v", (bool)$exists);
        }

        // Données structure
        $produits = $pdo->query(
            "SELECT COUNT(*) FROM structure.produits WHERE supprime_le IS NULL"
        )->fetchColumn();
        chk("Produits ($produits)", $produits > 0,
            $produits == 0 ? 'Exécuter database/seed_test.sql' : '');

        $clients = $pdo->query(
            "SELECT COUNT(*) FROM structure.clients WHERE supprime_le IS NULL"
        )->fetchColumn();
        chk("Clients ($clients)", $clients > 0,
            $clients == 0 ? 'Exécuter database/seed_test.sql' : '');

        // Compteurs
        $compteurs = ['BC_CLIENT','BL_CLIENT','FACT_CLIENT','BON_SORTIE','RECU_CLIENT'];
        foreach ($compteurs as $c) {
            $exists = $pdo->query(
                "SELECT COUNT(*) FROM structure.compteurs WHERE code = '$c'"
            )->fetchColumn();
            chk("Compteur '$c'", (bool)$exists,
                $exists ? '' : 'Exécuter schema_complet.sql (section compteurs)');
        }

        // Fonction stock
        $fnStock = $pdo->query(
            "SELECT COUNT(*) FROM pg_proc p JOIN pg_namespace n ON n.oid=p.pronamespace
             WHERE n.nspname='structure' AND p.proname='fn_maj_stock'"
        )->fetchColumn();
        chk('Fonction structure.fn_maj_stock()', (bool)$fnStock);

    } catch (\Throwable $e) {
        chk('Connexion PostgreSQL', false, $e->getMessage());
    }
}
?>

<hr class="my-4">
<div class="alert alert-warning">
    <strong>⚠️ Sécurité :</strong> Supprimer <code>diagnostic.php</code> avant la mise en production !
</div>

<h5 class="mt-4 mb-3">🔗 URLs de test rapide</h5>
<div class="list-group">
    <?php
    $links = [
        ['index.php',                                               '🏠 Tableau de bord'],
        ['index.php?controller=commandeclient&action=index',        '📋 Commandes client'],
        ['index.php?controller=commandeclient&action=creer',        '➕ Nouvelle commande'],
        ['index.php?controller=bonlivraisonclient&action=index',    '🚛 Bons de livraison'],
        ['index.php?controller=factureclient&action=index',         '🧾 Factures client'],
        ['index.php?controller=ventecomptant&action=creer',         '💰 Caisse – Vente comptant'],
        ['index.php?controller=ventecomptant&action=index',         '📒 Historique ventes comptant'],
        ['index.php?controller=bonsortie&action=index',             '📦 Bons de sortie'],
        ['index.php?controller=etatvente&action=parjour',           '📊 État ventes par jour'],
        ['index.php?controller=etatvente&action=annuel',            '📈 État ventes annuel'],
    ];
    foreach ($links as [$href, $label]) {
        echo "<a href='$href' class='list-group-item list-group-item-action'>$label</a>";
    }
    ?>
</div>
</div>
</body>
</html>
