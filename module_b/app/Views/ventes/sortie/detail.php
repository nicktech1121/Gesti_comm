<div class="row justify-content-center"><div class="col-xl-8">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-box-arrow-up-right"></i> <?= e($bs['numero']) ?></h6>
        <div class="d-flex gap-2">
            <?php $colors=['PERIME'=>'danger','CASSE'=>'warning','PERTE'=>'dark','AUTRE'=>'secondary']; ?>
            <span class="badge bg-<?= $colors[$bs['motif']]??'secondary' ?>"><?= e($bs['motif']) ?></span>
            <a href="<?= url('bonsortie','imprimer',['id'=>$bs['id']]) ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
            <a href="<?= url('bonsortie','index') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-dark"><tr><th>Produit</th><th class="text-end">Quantité</th><th class="text-end">Valeur unit.</th><th class="text-end">Valeur totale</th></tr></thead>
            <tbody>
            <?php $total=0; foreach ($bs['lignes'] as $l): $val=$l['quantite']*$l['valeur_unitaire'];$total+=$val; ?>
            <tr>
                <td><div class="fw-semibold"><?= e($l['designation']) ?></div><small class="font-mono text-muted"><?= e($l['code_produit']) ?></small></td>
                <td class="text-end"><?= fmtNum($l['quantite']) ?> <?= e($l['unite']??'') ?></td>
                <td class="text-end"><?= money($l['valeur_unitaire']) ?></td>
                <td class="text-end fw-semibold text-danger"><?= money($val) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold"><tr><td colspan="3" class="text-end">VALEUR TOTALE SORTIE</td><td class="text-end text-danger"><?= money($total) ?></td></tr></tfoot>
        </table>
    </div>
    <div class="p-3 border-top">
        <table class="table table-sm mb-0" style="width:auto">
            <tr><th class="text-muted fw-normal">Date</th><td><?= fmtDate($bs['date_sortie']) ?></td></tr>
            <tr><th class="text-muted fw-normal">Agent</th><td><?= e($bs['agent']) ?></td></tr>
            <?php if ($bs['notes']): ?><tr><th class="text-muted fw-normal">Notes</th><td><?= e($bs['notes']) ?></td></tr><?php endif; ?>
        </table>
        <div class="alert alert-danger mt-2 mb-0 py-2"><i class="bi bi-check2-all"></i> Stock décrémenté au moment de la création.</div>
    </div>
</div>
</div></div>
