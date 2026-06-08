<div class="card-section mb-3"><form method="get" class="p-3">
    <input type="hidden" name="controller" value="versement"><input type="hidden" name="action" value="etatperiode">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label-sm required">Du</label>
            <input type="date" name="date_debut" class="form-control form-control-sm" required value="<?= e($dateDebut) ?>"></div>
        <div class="col-md-3"><label class="form-label-sm required">Au</label>
            <input type="date" name="date_fin" class="form-control form-control-sm" required value="<?= e($dateFin) ?>"></div>
        <div class="col-md-6 d-flex gap-2">
            <button class="btn btn-primary btn-sm"><i class="bi bi-bar-chart"></i> Afficher</button>
            <a href="<?= url('versement','imprimeretat',['date_debut'=>$dateDebut,'date_fin'=>$dateFin]) ?>"
               class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
        </div>
    </div>
</form></div>

<?php if (!empty($lignes)): ?>
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="kpi-card kpi-success">
            <div class="kpi-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= money($total) ?></div>
            <div class="kpi-label">Total versé sur la période</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card kpi-primary">
            <div class="kpi-icon"><i class="bi bi-hash"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= count($lignes) ?></div>
            <div class="kpi-label">Nombre de versements</div></div>
        </div>
    </div>
</div>

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-calendar-range"></i> État versements du <?= fmtDate($dateDebut) ?> au <?= fmtDate($dateFin) ?></h6>
    </div>
    <div class="table-responsive"><table class="table table-sm table-hover mb-0">
        <thead class="table-dark">
            <tr><th>Banque</th><th>Date</th><th>Référence</th><th>Motif</th><th class="text-end">Montant</th></tr>
        </thead>
        <tbody>
        <?php foreach ($lignes as $l): ?>
        <tr>
            <td class="fw-semibold"><?= e($l['banque']) ?></td>
            <td><?= fmtDate($l['date_versement']) ?></td>
            <td><small class="font-mono"><?= e($l['reference'] ?? '–') ?></small></td>
            <td><small class="text-muted"><?= e($l['motif'] ?? '–') ?></small></td>
            <td class="text-end fw-semibold text-success"><?= money($l['montant']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light fw-bold">
            <tr><td colspan="4" class="text-end">TOTAL</td><td class="text-end text-primary"><?= money($total) ?></td></tr>
        </tfoot>
    </table></div>
</div>
<?php else: ?>
<div class="alert alert-info"><i class="bi bi-info-circle"></i> Aucun versement sur cette période.</div>
<?php endif; ?>
