<?php
/**
 * SCRIPT DE DIAGNOSTIC – Module C Structure
 * http://localhost/module_c/public/diagnostic.php
 * SUPPRIMER en production !
 */
?><!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Diagnostic – Module C</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding:30px;background:#f5f3f0;font-family:sans-serif}.container{max-width:820px}</style>
</head>
<body><div class="container">
<h3 class="mb-4">🔍 Diagnostic – Module C Structure</h3>
<?php
function chk(string $label, bool $ok, string $detail = ''): void {
    $col = $ok ? 'success' : 'danger';
    echo "<div class='alert alert-$col py-2 mb-2'><strong>".($ok?'✅':'❌')." $label</strong>";
    if ($detail) echo "<br><small>$detail</small>";
    echo "</div>";
}

chk('PHP '.PHP_VERSION, version_compare(PHP_VERSION,'8.1.0','>='));
chk('PDO',              extension_loaded('pdo'));
chk('pdo_pgsql',        extension_loaded('pdo_pgsql'),
    extension_loaded('pdo_pgsql')?'':'Activer extension=pdo_pgsql dans php.ini');
chk('mbstring',         extension_loaded('mbstring'));

$cfgFile = dirname(__DIR__).'/config/database.php';
chk('config/database.php', file_exists($cfgFile));

if (extension_loaded('pdo_pgsql') && file_exists($cfgFile)) {
    $cfg = require $cfgFile;
    try {
        $dsn = "pgsql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']}";
        $pdo = new PDO($dsn, $cfg['user'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        chk('Connexion PostgreSQL', true, "DB: {$cfg['dbname']} sur {$cfg['host']}:{$cfg['port']}");
        $pdo->exec("SET search_path TO structure, utilisateurs, audit, approvisionnement, ventes, public");

        // Schémas
        $schemas = $pdo->query(
            "SELECT schema_name FROM information_schema.schemata
             WHERE schema_name IN ('structure','utilisateurs','audit')"
        )->fetchAll(PDO::FETCH_COLUMN);
        foreach (['structure','utilisateurs','audit'] as $s) {
            chk("Schéma '$s'", in_array($s, $schemas),
                in_array($s,$schemas) ? '' : '→ Exécuter schema_complet.sql');
        }

        // Tables structure
        $tables = [
            'structure.familles_produits','structure.produits',
            'structure.unites_mesure','structure.regles_fractionnement',
            'structure.categories_clients','structure.clients',
            'structure.fournisseurs','structure.banques',
            'structure.versements_banque','structure.compteurs',
        ];
        foreach ($tables as $t) {
            [$sc,$tb] = explode('.',$t);
            $n = $pdo->query(
                "SELECT COUNT(*) FROM information_schema.tables
                 WHERE table_schema='$sc' AND table_name='$tb'"
            )->fetchColumn();
            chk("Table $t", (bool)$n);
        }

        // Vues structure
        $vues = ['v_produits_par_famille','v_versements_banque','v_tableau_bord_stock'];
        foreach ($vues as $v) {
            $n = $pdo->query(
                "SELECT COUNT(*) FROM information_schema.views
                 WHERE table_schema='structure' AND table_name='$v'"
            )->fetchColumn();
            chk("Vue structure.$v", (bool)$n);
        }

        // Fonctions
        foreach (['generer_numero','fn_maj_stock'] as $fn) {
            $n = $pdo->query(
                "SELECT COUNT(*) FROM pg_proc p JOIN pg_namespace n ON n.oid=p.pronamespace
                 WHERE n.nspname='structure' AND p.proname='$fn'"
            )->fetchColumn();
            chk("Fonction structure.$fn()", (bool)$n);
        }

        // Données
        $nbProd = $pdo->query("SELECT COUNT(*) FROM structure.produits WHERE supprime_le IS NULL")->fetchColumn();
        chk("Produits ($nbProd)", $nbProd > 0, $nbProd==0?'→ Exécuter database/seed_test.sql':'');

        $nbFourn = $pdo->query("SELECT COUNT(*) FROM structure.fournisseurs WHERE supprime_le IS NULL")->fetchColumn();
        chk("Fournisseurs ($nbFourn)", $nbFourn > 0, $nbFourn==0?'→ Exécuter database/seed_test.sql':'');

        $nbUnite = $pdo->query("SELECT COUNT(*) FROM structure.unites_mesure")->fetchColumn();
        chk("Unités de mesure ($nbUnite)", $nbUnite > 0);

        $nbCpt = $pdo->query("SELECT COUNT(*) FROM structure.compteurs")->fetchColumn();
        chk("Compteurs ($nbCpt)", $nbCpt >= 10);

    } catch (\Throwable $e) {
        chk('Connexion PostgreSQL', false, $e->getMessage());
    }
}
?>
<hr class="my-4">
<div class="alert alert-warning"><strong>⚠️</strong> Supprimer <code>diagnostic.php</code> en production !</div>
<h5 class="mt-4 mb-3">🔗 URLs de test</h5>
<div class="list-group">
<?php foreach ([
    ['index.php',                                                '🏠 Tableau de bord'],
    ['index.php?controller=familleproduit&action=index',         '📁 Familles de produits'],
    ['index.php?controller=familleproduit&action=creer',         '➕ Nouvelle famille'],
    ['index.php?controller=produit&action=index',                '📦 Produits'],
    ['index.php?controller=produit&action=creer',                '➕ Nouveau produit'],
    ['index.php?controller=produit&action=stock',                '📊 État du stock'],
    ['index.php?controller=fournisseur&action=index',            '🚛 Fournisseurs'],
    ['index.php?controller=client&action=index',                 '👥 Clients'],
    ['index.php?controller=client&action=categories',            '🏷️ Catégories clients'],
    ['index.php?controller=banque&action=index',                 '🏦 Banques'],
    ['index.php?controller=versement&action=index',              '💰 Versements'],
    ['index.php?controller=versement&action=etatperiode',        '📅 État par période'],
    ['index.php?controller=produit&action=imprimerliste',        '🖨️ Imprimer liste produits'],
] as [$href, $label]) {
    echo "<a href='$href' class='list-group-item list-group-item-action'>$label</a>";
}
?>
</div>
</div></body></html>
