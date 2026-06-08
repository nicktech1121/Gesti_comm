<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Gestion des Ventes</p></div>
        <div class="print-doc-title"><h1>BON DE LIVRAISON</h1><div class="doc-number"><?= e($bl['numero']) ?></div></div>
    </div>
    <div class="print-parties">
        <div class="partie"><div class="partie-label">CLIENT</div><div class="partie-name"><?= e($bl['client_nom']) ?></div><div><?= nl2br(e($bl['client_adresse']??'')) ?></div><div>Tél : <?= e($bl['client_tel']??'–') ?></div></div>
        <div class="partie"><div class="partie-label">INFORMATIONS</div>
            <table class="print-info-table">
                <tr><th>Date livraison</th><td><?= fmtDate($bl['date_livraison']) ?></td></tr>
                <?php if ($bl['commande_numero']): ?><tr><th>Commande</th><td><?= e($bl['commande_numero']) ?></td></tr><?php endif; ?>
                <tr><th>Établi par</th><td><?= e($bl['agent']) ?></td></tr>
            </table>
        </div>
    </div>
    <table class="print-table">
        <thead><tr><th class="text-left">Code</th><th class="text-left">Désignation</th><th class="text-right">Qté</th><th class="text-right">Prix unit.</th><th class="text-right">Remise</th><th class="text-right">Montant HT</th><th class="text-right">Montant TTC</th></tr></thead>
        <tbody>
        <?php $tot=0; foreach ($bl['lignes'] as $l): $ttc=$l['montant_ht']+$l['montant_tva'];$tot+=$ttc; ?>
        <tr><td class="font-mono"><?= e($l['code_produit']) ?></td><td><?= e($l['designation']) ?></td><td class="text-right"><?= fmtNum($l['quantite_livree']) ?> <?= e($l['unite']??'') ?></td><td class="text-right"><?= money($l['prix_unitaire']) ?></td><td class="text-right"><?= $l['remise_taux'] ?>%</td><td class="text-right"><?= money($l['montant_ht']) ?></td><td class="text-right"><?= money($ttc) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr class="total-final"><td colspan="6" class="text-right">TOTAL TTC</td><td class="text-right"><?= money($tot) ?></td></tr></tfoot>
    </table>
    <div class="print-signatures">
        <div class="signature-box"><div class="signature-label">Livré par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Reçu par (client)</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Date de réception</div><div class="signature-line"></div></div>
    </div>
</div>
