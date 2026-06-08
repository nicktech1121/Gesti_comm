<!-- index.php -->
<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="entreedon">
        <input type="hidden" name="action" value="index">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label-sm">Du</label>
                <input type="date" name="date_debut" class="form-control form-control-sm" value="<?= e($filtres['date_debut']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label-sm">Au</label>
                <input type="date" name="date_fin" class="form-control form-control-sm" value="<?= e($filtres['date_fin']) ?>">
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
                <a href="<?= url('entreedon','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
                <a href="<?= url('entreedon','creer') ?>" class="btn btn-info btn-sm ms-auto text-white">
                    <i class="bi bi-gift"></i> Nouvelle entrée par don
                </a>
            </div>
        </div>
    </form>
</div>
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-gift"></i> Entrées de produits par don</h6>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>N° Entrée</th>
                    <th>Produit</th>
                    <th>Donateur</th>
                    <th>Date</th>
                    <th class="text-end">Quantité</th>
                    <th class="text-end">Valeur unit.</th>
                    <th>Agent</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($dons)): ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">Aucune entrée par don trouvée.</td></tr>
            <?php endif; ?>
            <?php foreach ($dons as $d): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($d['numero']) ?></span></td>
                <td>
                    <div><?= e($d['designation']) ?></div>
                    <small class="text-muted font-mono"><?= e($d['code_produit']) ?></small>
                </td>
                <td><?= e($d['donateur'] ?? '–') ?></td>
                <td><?= fmtDate($d['date_entree']) ?></td>
                <td class="text-end"><?= fmtNum($d['quantite']) ?> <?= e($d['unite']??'') ?></td>
                <td class="text-end"><?= money($d['valeur_unitaire']) ?></td>
                <td><small><?= e($d['agent']) ?></small></td>
                <td class="text-center">
                    <a href="<?= url('entreedon','detail',['id'=>$d['id']]) ?>"
                       class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination['last_page'] > 1): ?>
    <div class="p-3 border-top"><?= pagination($pagination,'entreedon','index',$filtres) ?></div>
    <?php endif; ?>
</div>
