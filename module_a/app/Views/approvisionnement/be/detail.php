<div class="row g-4">
<div class="col-lg-8">
    <div class="card-section">
        <div class="section-header">
            <h6><i class="bi bi-clipboard-check"></i> <?= e($be['numero']) ?></h6>
            <div class="d-flex gap-2">
                <?= statutBadge($be['source_type']) ?>
                <a href="<?= url('bonentree','imprimer',['id'=>$be['id']]) ?>"
                   class="btn btn-sm btn-outline-secondary" target="_blank">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
                <a href="<?= url('bonentree','index') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Produit</th>
                        <th class="text-end">Quantité</th>
                        <th class="text-end">Prix unit.</th>
                        <th>Lot</th>
                        <th>Expiration</th>
                        <th class="text-end">Valeur</th>
                    </tr>
                </thead>
                <tbody>
                <?php $total=0; foreach ($be['lignes'] as $l): $val=$l['quantite']*$l['prix_unitaire']; $total+=$val; ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= e($l['designation']) ?></div>
                        <small class="text-muted font-mono"><?= e($l['code_produit']) ?></small>
                    </td>
                    <td class="text-end"><?= fmtNum($l['quantite']) ?> <?= e($l['unite']??'') ?></td>
                    <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                    <td><?= e($l['lot']??'–') ?></td>
                    <td><?= fmtDate($l['date_expiration']) ?></td>
                    <td class="text-end"><?= money($val) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="5" class="text-end">TOTAL</td>
                        <td class="text-end text-primary"><?= money($total) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<div class="col-lg-4">
    <div class="card-section">
        <div class="section-header"><h6><i class="bi bi-info-circle"></i> Informations</h6></div>
        <div class="p-3">
            <table class="table table-sm mb-0">
                <tr><th class="text-muted fw-normal">Date</th><td><?= fmtDate($be['date_entree']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Source</th><td><?= e($be['source_type']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Agent</th><td><?= e($be['agent']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Créé le</th><td><?= fmtDate($be['cree_le']) ?></td></tr>
            </table>
            <?php if ($be['notes']): ?>
            <div class="alert alert-light mt-2 mb-0 py-1"><small><?= e($be['notes']) ?></small></div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>
