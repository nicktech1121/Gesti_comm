<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Approvisionnement</p></div>
        <div class="print-doc-title">
            <h1>BON D'ENTRÉE STOCK</h1>
            <div class="doc-number"><?= e($be['numero']) ?></div>
            <div class="doc-statut"><?= e($be['source_type']) ?></div>
        </div>
    </div>
    <table class="print-info-table" style="margin-bottom:16px;">
        <tr><th>Date d'entrée</th><td><?= fmtDate($be['date_entree']) ?></td>
            <th>Établi par</th><td><?= e($be['agent']) ?></td></tr>
    </table>
    <table class="print-table">
        <thead>
            <tr>
                <th class="text-left">Code</th>
                <th class="text-left">Désignation</th>
                <th class="text-right">Quantité</th>
                <th class="text-right">Prix unit.</th>
                <th class="text-center">Lot</th>
                <th class="text-center">Expiration</th>
                <th class="text-right">Valeur</th>
            </tr>
        </thead>
        <tbody>
        <?php $total=0; foreach ($be['lignes'] as $l): $val=$l['quantite']*$l['prix_unitaire']; $total+=$val; ?>
        <tr>
            <td class="font-mono"><?= e($l['code_produit']) ?></td>
            <td><?= e($l['designation']) ?></td>
            <td class="text-right"><?= fmtNum($l['quantite']) ?> <?= e($l['unite']??'') ?></td>
            <td class="text-right"><?= money($l['prix_unitaire']) ?></td>
            <td class="text-center"><?= e($l['lot']??'–') ?></td>
            <td class="text-center"><?= fmtDate($l['date_expiration']) ?></td>
            <td class="text-right"><?= money($val) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-final"><td colspan="6" class="text-right">TOTAL</td><td class="text-right"><?= money($total) ?></td></tr>
        </tfoot>
    </table>
    <?php if ($be['notes']): ?><div class="print-notes"><strong>Notes :</strong> <?= e($be['notes']) ?></div><?php endif; ?>
    <div class="print-signatures">
        <div class="signature-box"><div class="signature-label">Magasinier</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Responsable</div><div class="signature-line"></div></div>
    </div>
</div>
