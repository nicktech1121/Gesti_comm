<div class="row g-4">
<div class="col-lg-8">
    <div class="card-section">
        <div class="section-header">
            <h6><i class="bi bi-truck"></i> <?= e($bl['numero']) ?></h6>
            <div class="d-flex gap-2 align-items-center">
                <?= statutBadge($bl['statut']) ?>
                <?php if ($bl['statut']==='EN_COURS'): ?>
                <a href="<?= url('bonlivraisonclient','valider',['id'=>$bl['id']]) ?>" class="btn btn-sm btn-success" onclick="return confirm('Valider et décrémenter le stock ?')"><i class="bi bi-check2-all"></i> Valider</a>
                <?php endif; ?>
                <a href="<?= url('bonlivraisonclient','imprimer',['id'=>$bl['id']]) ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-dark"><tr><th>Produit</th><th class="text-end">Qté livrée</th><th class="text-end">Prix unit.</th><th class="text-end">Remise</th><th class="text-end">TVA</th><th class="text-end">Montant HT</th><th class="text-end">Montant TTC</th></tr></thead>
                <tbody>
                <?php $totHt=0;$totTtc=0; foreach ($bl['lignes'] as $l):
                    $totHt+=$l['montant_ht'];$totTtc+=($l['montant_ht']+$l['montant_tva']); ?>
                <tr>
                    <td><div class="fw-semibold"><?= e($l['designation']) ?></div><small class="text-muted font-mono"><?= e($l['code_produit']) ?></small></td>
                    <td class="text-end"><?= fmtNum($l['quantite_livree']) ?> <?= e($l['unite']??'') ?></td>
                    <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                    <td class="text-end"><?= $l['remise_taux'] ?>%</td>
                    <td class="text-end"><?= $l['tva_taux'] ?>%</td>
                    <td class="text-end"><?= money($l['montant_ht']) ?></td>
                    <td class="text-end fw-semibold"><?= money($l['montant_ht']+$l['montant_tva']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr><td colspan="5" class="text-end">Total HT</td><td class="text-end"><?= money($totHt) ?></td><td></td></tr>
                    <tr><td colspan="5" class="text-end fs-6">Total TTC</td><td colspan="2" class="text-end text-primary fs-6"><?= money($totTtc) ?></td></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<div class="col-lg-4">
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-person"></i> Client</h6></div>
        <div class="p-3">
            <div class="fw-bold"><?= e($bl['client_nom']) ?></div>
            <div class="text-muted small"><?= e($bl['client_adresse']??'') ?></div>
            <?php if ($bl['client_tel']): ?><div><i class="bi bi-telephone"></i> <?= e($bl['client_tel']) ?></div><?php endif; ?>
        </div>
    </div>
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-info-circle"></i> Informations</h6></div>
        <div class="p-3">
            <table class="table table-sm mb-0">
                <tr><th class="text-muted fw-normal">Date livraison</th><td><?= fmtDate($bl['date_livraison']) ?></td></tr>
                <?php if ($bl['commande_numero']): ?><tr><th class="text-muted fw-normal">Commande</th><td><a href="<?= url('commandeclient','detail',['id'=>$bl['commande_id']]) ?>" class="font-mono"><?= e($bl['commande_numero']) ?></a></td></tr><?php endif; ?>
                <tr><th class="text-muted fw-normal">Agent</th><td><?= e($bl['agent']) ?></td></tr>
            </table>
        </div>
    </div>
    <?php if ($bl['statut']==='LIVRE'): ?>
    <a href="<?= url('factureclient','creer',['bl_id'=>$bl['id']]) ?>" class="btn btn-primary w-100">
        <i class="bi bi-receipt"></i> Créer la facture client
    </a>
    <?php endif; ?>
</div>
</div>
