<div class="row justify-content-center">
<div class="col-xl-7">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-receipt"></i> <?= e($vc['numero']) ?></h6>
        <div class="d-flex gap-2">
            <a href="<?= url('ventecomptant','imprimerticket',['id'=>$vc['id']]) ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
            <a href="<?= url('ventecomptant','index') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
    </div>
    <div class="p-4">
        <div class="row mb-3">
            <div class="col-6">
                <div class="fw-bold"><?= e($vc['client_nom']) ?></div>
                <?php if ($vc['client_tel']): ?><div class="text-muted small"><i class="bi bi-telephone"></i> <?= e($vc['client_tel']) ?></div><?php endif; ?>
            </div>
            <div class="col-6 text-end">
                <div><?= e(date('d/m/Y H:i', strtotime($vc['date_vente']))) ?></div>
                <div><span class="badge bg-secondary"><?= e($vc['mode_paiement']) ?></span></div>
                <div class="text-muted small"><?= e($vc['agent']) ?></div>
            </div>
        </div>

        <table class="table table-sm table-bordered">
            <thead class="table-dark"><tr><th>Article</th><th class="text-end">Qté</th><th class="text-end">Prix unit.</th><th class="text-end">Remise</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            <?php foreach ($vc['lignes'] as $l): ?>
            <tr>
                <td><?= e($l['designation']) ?> <small class="text-muted font-mono">(<?= e($l['code_produit']) ?>)</small></td>
                <td class="text-end"><?= fmtNum($l['quantite']) ?></td>
                <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                <td class="text-end"><?= $l['remise_taux'] ?>%</td>
                <td class="text-end fw-semibold"><?= money($l['montant_ht']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="row justify-content-end">
            <div class="col-md-6">
                <table class="table table-sm mb-0">
                    <tr><th class="text-muted fw-normal">Montant HT</th><td class="text-end"><?= money($vc['montant_ht']) ?></td></tr>
                    <tr><th class="text-muted fw-normal">TVA</th><td class="text-end"><?= money($vc['montant_tva']) ?></td></tr>
                    <?php if ($vc['montant_remise']>0): ?><tr><th class="text-muted fw-normal">Remise</th><td class="text-end text-danger">– <?= money($vc['montant_remise']) ?></td></tr><?php endif; ?>
                    <tr class="fw-bold fs-6"><th>TOTAL TTC</th><td class="text-end text-primary"><?= money($vc['montant_ttc']) ?></td></tr>
                    <tr><th class="text-muted fw-normal">Montant perçu</th><td class="text-end"><?= money($vc['montant_percu']) ?></td></tr>
                    <tr class="fw-bold text-success"><th>Monnaie rendue</th><td class="text-end"><?= money($vc['monnaie_rendue']) ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
</div>
