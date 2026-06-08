<div class="card-section mb-3"><form method="get" class="p-3">
    <input type="hidden" name="controller" value="versement"><input type="hidden" name="action" value="index">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label-sm">Banque</label>
            <select name="banque_id" class="form-select form-select-sm">
                <option value="">Toutes</option>
                <?php foreach ($banques as $b): ?>
                <option value="<?= $b['id'] ?>" <?= ($filtres['banque_id']==$b['id'])?'selected':'' ?>>
                    <?= e($b['nom']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label-sm">Du</label>
            <input type="date" name="date_debut" class="form-control form-control-sm" value="<?= e($filtres['date_debut']) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label-sm">Au</label>
            <input type="date" name="date_fin" class="form-control form-control-sm" value="<?= e($filtres['date_fin']) ?>">
        </div>
        <div class="col-md-5 d-flex gap-2">
            <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
            <a href="<?= url('versement','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
            <a href="<?= url('versement','etatperiode',['date_debut'=>$filtres['date_debut'],'date_fin'=>$filtres['date_fin']]) ?>"
               class="btn btn-outline-info btn-sm"><i class="bi bi-bar-chart"></i> État période</a>
            <a href="<?= url('versement','creer') ?>" class="btn btn-info btn-sm ms-auto text-white">
                <i class="bi bi-plus-lg"></i> Nouveau versement
            </a>
        </div>
    </div>
</form></div>

<div class="alert alert-success d-flex align-items-center mb-3">
    <i class="bi bi-cash-stack me-2 fs-5"></i>
    <strong>Total période :&nbsp;</strong><?= money($totalPeriode) ?>
</div>

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-cash-coin"></i> Versements en banque</h6>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> versement(s)</span>
    </div>
    <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead class="table-dark">
            <tr><th>N°</th><th>Banque</th><th>Date</th><th>Référence</th><th>Motif</th><th class="text-end">Montant</th><th>Agent</th></tr>
        </thead>
        <tbody>
        <?php if (empty($versements)): ?>
            <tr><td colspan="7" class="text-center py-4 text-muted">Aucun versement trouvé.</td></tr>
        <?php endif; ?>
        <?php foreach ($versements as $v): ?>
        <tr>
            <td><span class="font-mono fw-semibold"><?= e($v['id']) ?></span></td>
            <td>
                <span class="badge bg-primary"><?= e($v['banque_code']) ?></span>
                <small class="ms-1"><?= e($v['banque_nom']) ?></small>
            </td>
            <td><?= fmtDate($v['date_versement']) ?></td>
            <td><small class="font-mono"><?= e($v['reference'] ?? '–') ?></small></td>
            <td><small class="text-muted"><?= e(mb_strimwidth($v['motif'] ?? '', 0, 40, '…')) ?></small></td>
            <td class="text-end fw-semibold text-success"><?= money($v['montant']) ?></td>
            <td><small><?= e($v['agent']) ?></small></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php if ($pagination['last_page'] > 1): ?>
    <div class="p-3 border-top"><?= pagination($pagination, 'versement', 'index', $filtres) ?></div>
    <?php endif; ?>
</div>
