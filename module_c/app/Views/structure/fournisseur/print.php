<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Structure</p></div>
        <div class="print-doc-title"><h1>LISTE DES FOURNISSEURS</h1><div class="doc-statut">Édité le <?= date('d/m/Y') ?></div></div>
    </div>
    <table class="print-table">
        <thead><tr><th class="text-left">Code</th><th class="text-left">Raison sociale</th><th class="text-left">Contact</th><th class="text-left">Téléphone</th><th class="text-left">Ville</th><th class="text-left">NIF</th><th class="text-right">Délai</th></tr></thead>
        <tbody>
        <?php foreach ($fournisseurs as $f): ?>
        <tr><td class="font-mono"><?= e($f['code']) ?></td><td><?= e($f['raison_sociale']) ?></td><td><?= e($f['nom_contact']??'') ?></td><td><?= e($f['telephone']??'') ?></td><td><?= e($f['ville']??'') ?></td><td><?= e($f['nif']??'') ?></td><td class="text-right"><?= $f['delai_livraison'] ?>j</td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr class="total-final"><td colspan="6" class="text-right">Total fournisseurs</td><td class="text-right"><?= count($fournisseurs) ?></td></tr></tfoot>
    </table>
</div>
