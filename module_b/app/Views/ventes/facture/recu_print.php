<div class="print-doc recu-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Gestion des Ventes</p></div>
        <div class="print-doc-title"><h1>REÇU DE PAIEMENT</h1><div class="doc-number"><?= e($recu['reglement_numero']) ?></div></div>
    </div>
    <div class="recu-body">
        <p>Reçu de <strong><?= e($recu['client_nom']) ?></strong> la somme de :</p>
        <div class="recu-montant"><?= money($recu['montant_regle']) ?></div>
        <table class="print-info-table" style="margin-top:16px;">
            <tr><th>En règlement de la facture</th><td><?= e($recu['facture_numero']) ?></td></tr>
            <tr><th>Date de règlement</th><td><?= fmtDate($recu['date_reglement']) ?></td></tr>
            <tr><th>Mode de paiement</th><td><?= e($recu['mode_paiement']) ?></td></tr>
            <?php if ($recu['banque_nom']): ?><tr><th>Banque</th><td><?= e($recu['banque_nom']) ?></td></tr><?php endif; ?>
            <?php if ($recu['reference']): ?><tr><th>Référence</th><td><?= e($recu['reference']) ?></td></tr><?php endif; ?>
            <tr><th>Établi par</th><td><?= e($recu['agent']) ?></td></tr>
        </table>
    </div>
    <div class="print-signatures">
        <div class="signature-box"><div class="signature-label">Caissier / Agent</div><div class="signature-line"></div></div>
        <div class="signature-box"><div class="signature-label">Client (signature)</div><div class="signature-line"></div></div>
    </div>
</div>
