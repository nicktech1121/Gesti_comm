<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Approvisionnement</p></div>
        <div class="print-doc-title">
            <h1>BON DE RÉCEPTION</h1>
            <div class="doc-number"><?= e($br['numero']) ?></div>
            <div class="doc-statut"><?= e($br['statut']) ?></div>
        </div>
    </div>
    <div class="print-parties">
        <div class="partie">
            <div class="partie-label">FOURNISSEUR</div>
            <div class="partie-name"><?= e($br['fournisseur_nom']) ?></div>
            <div><?= nl2br(e($br['fournisseur_adresse'] ?? '')) ?></div>
            <div>Tél : <?= e($br['fournisseur_tel'] ?? '–') ?></div>
        </div>
        <div class="partie">
            <div class="partie-label">INFORMATIONS</div>
            <table class="print-info-table">
                <tr><th>Date réception</th><td><?= fmtDate($br['date_reception']) ?></td></tr>
                <?php if ($br['bc_numero']): ?>
                <tr><th>BC lié</th><td><?= e($br['bc_numero']) ?></td></tr>
                <?php endif; ?>
                <tr><th>Établi par</th><td><?= e($br['agent']) ?></td></tr>
            </table>
        </div>
    </div>
    <table class="print-table">
        <thead>
            <tr>
                <th class="text-left">Code</th>
                <th class="text-left">Désignation</th>
                <th class="text-right">Qté reçue</th>
                <th class="text-right">Prix unit. HT</th>
                <th class="text-center">Lot</th>
                <th class="text-center">Expiration</th>
                <th class="text-right">Montant HT</th>
            </tr>
        </thead>
        <tbody>
        <?php $total = 0; foreach ($br['lignes'] as $l): ?>
        <?php $ht = $l['quantite_recue'] * $l['prix_unitaire']; $total += $ht; ?>
        <tr>
            <td class="font-mono"><?= e($l['code_produit']) ?></td>
            <td><?= e($l['designation']) ?></td>
            <td class="text-right"><?= fmtNum($l['quantite_recue']) ?> <?= e($l['unite']??'') ?></td>
            <td class="text-right"><?= money($l['prix_unitaire']) ?></td>
            <td class="text-center"><?= e($l['lot'] ?? '–') ?></td>
            <td class="text-center"><?= fmtDate($l['date_expiration']) ?></td>
            <td class="text-right"><?= money($ht) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-final"><td colspan="6" class="text-right">TOTAL HT</td><td class="text-right"><?= money($total) ?></td></tr>
        </tfoot>
    </table>
    <?php if ($br['notes']): ?>
    <div class="print-notes"><strong>Notes :</strong> <?= e($br['notes']) ?></div>
    <?php endif; ?>
    <div class="print-signatures">
        <div class="signature-box"><div class="signature-label">Réceptionné par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Contrôlé par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Fournisseur</div><div class="signature-line"></div></div>
    </div>
</div>
