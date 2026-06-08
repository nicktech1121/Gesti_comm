<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Gestion des Ventes</p></div>
        <div class="print-doc-title">
            <h1>BON DE COMMANDE CLIENT</h1>
            <div class="doc-number"><?= e($cc['numero']) ?></div>
            <div class="doc-statut"><?= e($cc['statut']) ?></div>
        </div>
    </div>
    <div class="print-parties">
        <div class="partie">
            <div class="partie-label">CLIENT</div>
            <div class="partie-name"><?= e($cc['client_nom']) ?></div>
            <div><?= nl2br(e($cc['client_adresse']??'')) ?></div>
            <div>Tél : <?= e($cc['client_tel']??'–') ?></div>
            <?php if ($cc['client_nif']): ?><div>NIF : <?= e($cc['client_nif']) ?></div><?php endif; ?>
        </div>
        <div class="partie">
            <div class="partie-label">INFORMATIONS</div>
            <table class="print-info-table">
                <tr><th>Date commande</th><td><?= fmtDate($cc['date_commande']) ?></td></tr>
                <tr><th>Livraison prévue</th><td><?= fmtDate($cc['date_livraison']) ?></td></tr>
                <tr><th>Établi par</th><td><?= e($cc['agent']) ?></td></tr>
            </table>
        </div>
    </div>
    <table class="print-table">
        <thead>
            <tr><th class="text-left">Code</th><th class="text-left">Désignation</th><th class="text-right">Qté</th><th class="text-right">Prix unit.</th><th class="text-right">Remise</th><th class="text-right">TVA</th><th class="text-right">Montant HT</th></tr>
        </thead>
        <tbody>
        <?php foreach ($cc['lignes'] as $l): ?>
        <tr>
            <td class="font-mono"><?= e($l['code_produit']) ?></td>
            <td><?= e($l['designation']) ?></td>
            <td class="text-right"><?= fmtNum($l['quantite_cmd']) ?> <?= e($l['unite']??'') ?></td>
            <td class="text-right"><?= money($l['prix_unitaire']) ?></td>
            <td class="text-right"><?= $l['remise_taux'] ?>%</td>
            <td class="text-right"><?= $l['tva_taux'] ?>%</td>
            <td class="text-right"><?= money($l['montant_ht']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-row"><td colspan="6" class="text-right">Montant HT</td><td class="text-right"><?= money($cc['montant_ht']) ?></td></tr>
            <tr class="total-row"><td colspan="6" class="text-right">TVA</td><td class="text-right"><?= money($cc['montant_tva']) ?></td></tr>
            <tr class="total-final"><td colspan="6" class="text-right">TOTAL TTC</td><td class="text-right"><?= money($cc['montant_ttc']) ?></td></tr>
        </tfoot>
    </table>
    <?php if ($cc['notes']): ?><div class="print-notes"><strong>Notes :</strong> <?= e($cc['notes']) ?></div><?php endif; ?>
    <div class="print-signatures">
        <div class="signature-box"><div class="signature-label">Établi par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Validé par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Client (bon pour accord)</div><div class="signature-line"></div></div>
    </div>
</div>
