<!-- banque/print.php -->
<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Structure</p></div>
        <div class="print-doc-title"><h1>LISTE DES BANQUES</h1><div class="doc-statut">Édité le <?= date('d/m/Y') ?></div></div>
    </div>
    <table class="print-table">
        <thead><tr><th class="text-left">Code</th><th class="text-left">Nom</th><th class="text-left">Téléphone</th><th class="text-left">Adresse</th><th class="text-right">Solde</th></tr></thead>
        <tbody>
        <?php foreach ($banques as $b): ?>
        <tr><td class="font-mono"><?= e($b['code']) ?></td><td><?= e($b['nom']) ?></td><td><?= e($b['telephone']??'') ?></td><td><?= e($b['adresse']??'') ?></td><td class="text-right"><?= money($b['solde']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr class="total-final"><td colspan="4" class="text-right">TOTAL SOLDES</td><td class="text-right"><?= money(array_sum(array_column($banques,'solde'))) ?></td></tr></tfoot>
    </table>
</div>
