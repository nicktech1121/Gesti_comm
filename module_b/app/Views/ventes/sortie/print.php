<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Gestion des Ventes</p></div>
        <div class="print-doc-title"><h1>BON DE SORTIE STOCK</h1><div class="doc-number"><?= e($bs['numero']) ?></div><div class="doc-statut">Motif : <?= e($bs['motif']) ?></div></div>
    </div>
    <table class="print-info-table" style="margin-bottom:16px;">
        <tr><th>Date de sortie</th><td><?= fmtDate($bs['date_sortie']) ?></td><th>Établi par</th><td><?= e($bs['agent']) ?></td></tr>
        <?php if ($bs['notes']): ?><tr><th>Notes</th><td colspan="3"><?= e($bs['notes']) ?></td></tr><?php endif; ?>
    </table>
    <table class="print-table">
        <thead><tr><th class="text-left">Code</th><th class="text-left">Désignation</th><th class="text-right">Quantité</th><th class="text-right">Valeur unit.</th><th class="text-right">Valeur totale</th></tr></thead>
        <tbody>
        <?php $total=0; foreach ($bs['lignes'] as $l): $val=$l['quantite']*$l['valeur_unitaire'];$total+=$val; ?>
        <tr><td class="font-mono"><?= e($l['code_produit']) ?></td><td><?= e($l['designation']) ?></td><td class="text-right"><?= fmtNum($l['quantite']) ?> <?= e($l['unite']??'') ?></td><td class="text-right"><?= money($l['valeur_unitaire']) ?></td><td class="text-right"><?= money($val) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr class="total-final"><td colspan="4" class="text-right">VALEUR TOTALE</td><td class="text-right"><?= money($total) ?></td></tr></tfoot>
    </table>
    <div class="print-signatures">
        <div class="signature-box"><div class="signature-label">Établi par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Approuvé par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Magasinier</div><div class="signature-line"></div></div>
    </div>
</div>
