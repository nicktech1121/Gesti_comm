<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Structure</p></div>
        <div class="print-doc-title"><h1>LISTE DES CLIENTS</h1><div class="doc-statut">Édité le <?= date('d/m/Y') ?></div></div>
    </div>
    <table class="print-table">
        <thead><tr><th class="text-left">Code</th><th class="text-left">Raison sociale</th><th class="text-left">Catégorie</th><th class="text-left">Téléphone</th><th class="text-left">Ville</th><th class="text-left">NIF</th><th class="text-right">Plafond</th></tr></thead>
        <tbody>
        <?php foreach ($clients as $c): ?>
        <tr><td class="font-mono"><?= e($c['code']) ?></td><td><?= e($c['raison_sociale']) ?></td><td><?= e($c['categorie']??'–') ?></td><td><?= e($c['telephone']??'') ?></td><td><?= e($c['ville']??'') ?></td><td><?= e($c['nif']??'') ?></td><td class="text-right"><?= money($c['plafond_credit']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr class="total-final"><td colspan="6" class="text-right">Total clients</td><td class="text-right"><?= count($clients) ?></td></tr></tfoot>
    </table>
</div>
