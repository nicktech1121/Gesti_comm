<div class="print-doc">
    <div class="print-header">
        <div class="print-company">
            <h2><?= e(APP_NAME) ?></h2>
            <p>Module Approvisionnement</p>
        </div>
        <div class="print-doc-title">
            <h1>BON DE COMMANDE</h1>
            <div class="doc-number"><?= e($bc['numero']) ?></div>
            <div class="doc-statut"><?= e($bc['statut']) ?></div>
        </div>
    </div>

    <div class="print-parties">
        <div class="partie">
            <div class="partie-label">FOURNISSEUR</div>
            <div class="partie-name"><?= e($bc['fournisseur_nom']) ?></div>
            <div><?= nl2br(e($bc['fournisseur_adresse'] ?? '')) ?></div>
            <div>Tél : <?= e($bc['fournisseur_tel'] ?? '–') ?></div>
            <?php if ($bc['fournisseur_nif']): ?><div>NIF : <?= e($bc['fournisseur_nif']) ?></div><?php endif; ?>
        </div>
        <div class="partie">
            <div class="partie-label">INFORMATIONS</div>
            <table class="print-info-table">
                <tr><th>Date commande</th><td><?= fmtDate($bc['date_commande']) ?></td></tr>
                <tr><th>Livraison prévue</th><td><?= fmtDate($bc['date_livraison']) ?></td></tr>
                <tr><th>Établi par</th><td><?= e($bc['agent']) ?></td></tr>
            </table>
        </div>
    </div>

    <table class="print-table">
        <thead>
            <tr>
                <th class="text-left">Code</th>
                <th class="text-left">Désignation</th>
                <th class="text-right">Quantité</th>
                <th class="text-right">Prix unit. HT</th>
                <th class="text-right">TVA %</th>
                <th class="text-right">Montant HT</th>
                <th class="text-right">Montant TTC</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($bc['lignes'] as $l): ?>
        <tr>
            <td class="font-mono"><?= e($l['code_produit']) ?></td>
            <td><?= e($l['designation']) ?></td>
            <td class="text-right"><?= fmtNum($l['quantite_cmd']) ?> <?= e($l['unite']??'') ?></td>
            <td class="text-right"><?= money($l['prix_unitaire']) ?></td>
            <td class="text-right"><?= $l['tva_taux'] ?>%</td>
            <td class="text-right"><?= money($l['montant_ht']) ?></td>
            <td class="text-right"><?= money($l['montant_ttc']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-row"><td colspan="5" class="text-right">Total HT</td><td class="text-right"><?= money($bc['montant_ht']) ?></td><td></td></tr>
            <tr class="total-row"><td colspan="5" class="text-right">TVA</td><td class="text-right"><?= money($bc['montant_tva']) ?></td><td></td></tr>
            <tr class="total-final"><td colspan="5" class="text-right">TOTAL TTC</td><td colspan="2" class="text-right"><?= money($bc['montant_ttc']) ?></td></tr>
        </tfoot>
    </table>

    <?php if ($bc['notes']): ?>
    <div class="print-notes"><strong>Notes :</strong> <?= e($bc['notes']) ?></div>
    <?php endif; ?>

    <div class="print-signatures">
        <div class="signature-box"><div class="signature-label">Établi par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Validé par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Fournisseur</div><div class="signature-line"></div></div>
    </div>
</div>
