<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Structure</p></div>
        <div class="print-doc-title">
            <h1>ÉTAT DES VERSEMENTS EN BANQUE</h1>
            <div class="doc-number">Du <?= fmtDate($dateDebut) ?> au <?= fmtDate($dateFin) ?></div>
        </div>
    </div>
    <table class="print-table">
        <thead><tr>
            <th class="text-left">Banque</th><th class="text-left">Date</th>
            <th class="text-left">Référence</th><th class="text-left">Motif</th>
            <th class="text-right">Montant</th>
        </tr></thead>
        <tbody>
        <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= e($l['banque']) ?></td>
            <td><?= fmtDate($l['date_versement']) ?></td>
            <td class="font-mono"><?= e($l['reference'] ?? '–') ?></td>
            <td><?= e($l['motif'] ?? '–') ?></td>
            <td class="text-right"><?= money($l['montant']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-final">
                <td colspan="4" class="text-right">TOTAL VERSÉ</td>
                <td class="text-right"><?= money($total) ?></td>
            </tr>
        </tfoot>
    </table>
    <div style="text-align:right;margin-top:12px;font-size:10px;color:#666;">
        Édité le <?= date('d/m/Y à H:i') ?>
    </div>
</div>
