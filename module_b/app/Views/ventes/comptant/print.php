<div class="print-doc recu-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Vente comptant</p></div>
        <div class="print-doc-title"><h1>TICKET DE CAISSE</h1><div class="doc-number"><?= e($vc['numero']) ?></div></div>
    </div>
    <div class="print-parties">
        <div class="partie"><div class="partie-label">CLIENT</div><div class="partie-name"><?= e($vc['client_nom']) ?></div></div>
        <div class="partie"><div class="partie-label">INFORMATIONS</div>
            <table class="print-info-table">
                <tr><th>Date/Heure</th><td><?= e(date('d/m/Y H:i', strtotime($vc['date_vente']))) ?></td></tr>
                <tr><th>Mode paiement</th><td><?= e($vc['mode_paiement']) ?></td></tr>
                <tr><th>Agent</th><td><?= e($vc['agent']) ?></td></tr>
            </table>
        </div>
    </div>
    <table class="print-table">
        <thead><tr><th class="text-left">Article</th><th class="text-right">Qté</th><th class="text-right">Prix unit.</th><th class="text-right">Remise</th><th class="text-right">Total HT</th></tr></thead>
        <tbody>
        <?php foreach ($vc['lignes'] as $l): ?>
        <tr><td><?= e($l['designation']) ?></td><td class="text-right"><?= fmtNum($l['quantite']) ?></td><td class="text-right"><?= money($l['prix_unitaire']) ?></td><td class="text-right"><?= $l['remise_taux'] ?>%</td><td class="text-right"><?= money($l['montant_ht']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-row"><td colspan="4" class="text-right">Montant HT</td><td class="text-right"><?= money($vc['montant_ht']) ?></td></tr>
            <tr class="total-row"><td colspan="4" class="text-right">TVA</td><td class="text-right"><?= money($vc['montant_tva']) ?></td></tr>
            <tr class="total-final"><td colspan="4" class="text-right">TOTAL TTC</td><td class="text-right"><?= money($vc['montant_ttc']) ?></td></tr>
            <tr class="total-row"><td colspan="4" class="text-right">Montant perçu</td><td class="text-right"><?= money($vc['montant_percu']) ?></td></tr>
            <tr class="total-row"><td colspan="4" class="text-right"><strong>Monnaie rendue</strong></td><td class="text-right"><strong><?= money($vc['monnaie_rendue']) ?></strong></td></tr>
        </tfoot>
    </table>
    <div style="text-align:center;margin-top:20px;font-size:11px;color:#666;">Merci de votre confiance !</div>
</div>
