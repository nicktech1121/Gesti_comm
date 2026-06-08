<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Approvisionnement</p></div>
        <div class="print-doc-title">
            <h1>FACTURE FOURNISSEUR</h1>
            <div class="doc-number"><?= e($facture['numero']) ?></div>
            <div class="doc-statut"><?= e($facture['statut']) ?></div>
        </div>
    </div>
    <div class="print-parties">
        <div class="partie">
            <div class="partie-label">FOURNISSEUR</div>
            <div class="partie-name"><?= e($facture['fournisseur_nom']) ?></div>
            <div><?= nl2br(e($facture['fournisseur_adresse'] ?? '')) ?></div>
            <?php if ($facture['fournisseur_nif']): ?><div>NIF : <?= e($facture['fournisseur_nif']) ?></div><?php endif; ?>
        </div>
        <div class="partie">
            <div class="partie-label">INFORMATIONS</div>
            <table class="print-info-table">
                <tr><th>Date facture</th><td><?= fmtDate($facture['date_facture']) ?></td></tr>
                <tr><th>Échéance</th><td><?= fmtDate($facture['date_echeance']) ?></td></tr>
                <tr><th>BR lié</th><td><?= e($facture['br_numero']) ?></td></tr>
                <tr><th>Établi par</th><td><?= e($facture['agent']) ?></td></tr>
            </table>
        </div>
    </div>
    <table class="print-table">
        <thead>
            <tr>
                <th class="text-left">Désignation</th>
                <th class="text-right">Qté</th>
                <th class="text-right">Prix unit. HT</th>
                <th class="text-right">TVA %</th>
                <th class="text-right">Montant HT</th>
                <th class="text-right">Montant TTC</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($facture['lignes'] as $l): ?>
        <tr>
            <td><?= e($l['designation']) ?> <small class="font-mono">(<?= e($l['code_produit']) ?>)</small></td>
            <td class="text-right"><?= fmtNum($l['quantite_recue']) ?></td>
            <td class="text-right"><?= money($l['prix_unitaire']) ?></td>
            <td class="text-right"><?= $l['tva_taux'] ?>%</td>
            <td class="text-right"><?= money($l['montant_ht']) ?></td>
            <td class="text-right"><?= money($l['montant_ht'] + $l['montant_tva']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-row"><td colspan="4" class="text-right">Montant HT</td><td class="text-right"><?= money($facture['montant_ht']) ?></td><td></td></tr>
            <tr class="total-row"><td colspan="4" class="text-right">TVA</td><td class="text-right"><?= money($facture['montant_tva']) ?></td><td></td></tr>
            <tr class="total-final"><td colspan="4" class="text-right">TOTAL TTC</td><td colspan="2" class="text-right"><?= money($facture['montant_ttc']) ?></td></tr>
            <?php if ($facture['montant_regle'] > 0): ?>
            <tr class="total-row"><td colspan="4" class="text-right">Déjà réglé</td><td colspan="2" class="text-right"><?= money($facture['montant_regle']) ?></td></tr>
            <tr class="total-row"><td colspan="4" class="text-right"><strong>Restant dû</strong></td><td colspan="2" class="text-right"><strong><?= money($facture['montant_restant']) ?></strong></td></tr>
            <?php endif; ?>
        </tfoot>
    </table>
    <div class="print-signatures">
        <div class="signature-box"><div class="signature-label">Établi par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Approuvé par</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Fournisseur</div><div class="signature-line"></div></div>
    </div>
</div>
