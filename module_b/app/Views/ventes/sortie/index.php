<!-- index.php -->
<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="bonsortie"><input type="hidden" name="action" value="index">
        <div class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label-sm">Motif</label>
                <select name="motif" class="form-select form-select-sm"><option value="">Tous</option>
                    <?php foreach (['PERIME','CASSE','PERTE','AUTRE'] as $m): ?><option value="<?= $m ?>" <?= $filtres['motif']===$m?'selected':'' ?>><?= $m ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-md-2"><label class="form-label-sm">Du</label><input type="date" name="date_debut" class="form-control form-control-sm" value="<?= e($filtres['date_debut']) ?>"></div>
            <div class="col-md-2"><label class="form-label-sm">Au</label><input type="date" name="date_fin" class="form-control form-control-sm" value="<?= e($filtres['date_fin']) ?>"></div>
            <div class="col-md-5 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
                <a href="<?= url('bonsortie','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
                <a href="<?= url('bonsortie','creer') ?>" class="btn btn-warning btn-sm ms-auto text-white"><i class="bi bi-plus-lg"></i> Nouveau bon de sortie</a>
            </div>
        </div>
    </form>
</div>
<div class="card-section">
    <div class="section-header"><h6><i class="bi bi-box-arrow-up-right"></i> Bons de sortie stock</h6><span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span></div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark"><tr><th>N°</th><th>Date</th><th>Motif</th><th class="text-end">Valeur totale</th><th>Agent</th><th>Notes</th><th class="text-center">Actions</th></tr></thead>
            <tbody>
            <?php if (empty($bons)): ?><tr><td colspan="7" class="text-center py-4 text-muted">Aucun bon de sortie.</td></tr><?php endif; ?>
            <?php foreach ($bons as $bs): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($bs['numero']) ?></span></td>
                <td><?= fmtDate($bs['date_sortie']) ?></td>
                <td><?php
                    $colors = ['PERIME'=>'danger','CASSE'=>'warning','PERTE'=>'dark','AUTRE'=>'secondary'];
                    echo '<span class="badge bg-'.($colors[$bs['motif']]??'secondary').'">'.e($bs['motif']).'</span>';
                ?></td>
                <td class="text-end text-danger fw-semibold"><?= money($bs['valeur_totale']) ?></td>
                <td><small><?= e($bs['agent']) ?></small></td>
                <td><small class="text-muted"><?= e(mb_strimwidth($bs['notes']??'',0,50,'…')) ?></small></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="<?= url('bonsortie','detail',['id'=>$bs['id']]) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="<?= url('bonsortie','imprimer',['id'=>$bs['id']]) ?>" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination['last_page']>1): ?><div class="p-3 border-top"><?= pagination($pagination,'bonsortie','index',$filtres) ?></div><?php endif; ?>
</div>
