<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2></div>
        <div class="print-doc-title"><h1>ÉTAT DES VENTES PAR JOUR</h1><div class="doc-number">Du <?= fmtDate($dateDebut) ?> au <?= fmtDate($dateFin) ?></div></div>
    </div>
    <table class="print-table">
        <thead><tr><th class="text-left">Date</th><th class="text-left">Client</th><th class="text-left">Produit</th><th class="text-right">Qté</th><th class="text-right">Prix unit.</th><th class="text-right">HT</th><th class="text-right">TVA</th></tr></thead>
        <tbody>
        <?php $curDate=null; foreach ($lignes as $l): ?>
        <?php if ($l['date_vente']!==$curDate): $curDate=$l['date_vente']; ?>
        <tr style="background:#f0f0f0;font-weight:bold;"><td colspan="7"><?= fmtDate($l['date_vente']) ?></td></tr>
        <?php endif; ?>
        <tr><td></td><td><?= e($l['client']) ?></td><td><?= e($l['produit']) ?> <small>(<?= e($l['code_produit']) ?>)</small></td><td class="text-right"><?= fmtNum($l['quantite']) ?></td><td class="text-right"><?= money($l['prix_unitaire']) ?></td><td class="text-right"><?= money($l['montant_ht']) ?></td><td class="text-right"><?= money($l['montant_tva']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-row"><td colspan="5" class="text-right">Total HT</td><td class="text-right"><?= money($total) ?></td><td class="text-right"><?= money($totalTva) ?></td></tr>
            <tr class="total-final"><td colspan="5" class="text-right">TOTAL TTC</td><td colspan="2" class="text-right"><?= money($total+$totalTva) ?></td></tr>
        </tfoot>
    </table>
    <div style="text-align:right;margin-top:12px;font-size:10px;color:#666;">Édité le <?= date('d/m/Y à H:i') ?></div>
</div>
