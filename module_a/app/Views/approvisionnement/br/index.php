<!-- Filtres -->
<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="bonreception">
        <input type="hidden" name="action" value="index">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label-sm">Fournisseur</label>
                <select name="fournisseur_id" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach ($fournisseurs as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= ($filtres['fournisseur_id']==$f['id'])?'selected':'' ?>>
                        <?= e($f['raison_sociale']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label-sm">Statut</label>
                <select name="statut" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach (['EN_COURS','VALIDE','ANNULE'] as $s): ?>
                    <option value="<?= $s ?>" <?= $filtres['statut']===$s?'selected':'' ?>><?= $s ?></option>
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
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
                <a href="<?= url('bonreception','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
                <a href="<?= url('bonreception','creer') ?>" class="btn btn-success btn-sm ms-auto">
                    <i class="bi bi-plus-lg"></i> Nouvelle réception
                </a>
            </div>
        </div>
    </form>
</div>

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-box-arrow-in-down"></i> Bons de réception fournisseur</h6>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>N° Réception</th>
                    <th>Fournisseur</th>
                    <th>BC lié</th>
                    <th>Date réception</th>
                    <th>Statut</th>
                    <th>Agent</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($bons)): ?>
                <tr><td colspan="7" class="text-center py-4 text-muted">Aucun bon de réception trouvé.</td></tr>
            <?php endif; ?>
            <?php foreach ($bons as $br): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($br['numero']) ?></span></td>
                <td><?= e($br['fournisseur_nom']) ?></td>
                <td>
                    <?php if ($br['bc_numero']): ?>
                    <a href="<?= url('boncommande','detail',['id'=>$br['bon_commande_id']]) ?>" class="font-mono small">
                        <?= e($br['bc_numero']) ?>
                    </a>
                    <?php else: ?>
                    <span class="text-muted small">–</span>
                    <?php endif; ?>
                </td>
                <td><?= fmtDate($br['date_reception']) ?></td>
                <td><?= statutBadge($br['statut']) ?></td>
                <td><small><?= e($br['agent']) ?></small></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="<?= url('bonreception','detail',['id'=>$br['id']]) ?>"
                           class="btn btn-outline-primary" title="Voir"><i class="bi bi-eye"></i></a>
                        <?php if ($br['statut'] === 'EN_COURS'): ?>
                        <a href="<?= url('bonreception','valider',['id'=>$br['id']]) ?>"
                           class="btn btn-outline-success" title="Valider"
                           onclick="return confirm('Valider et mettre à jour le stock ?')">
                            <i class="bi bi-check2-all"></i>
                        </a>
                        <?php endif; ?>
                        <a href="<?= url('bonreception','imprimer',['id'=>$br['id']]) ?>"
                           class="btn btn-outline-secondary" title="Imprimer" target="_blank">
                            <i class="bi bi-printer"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination['last_page'] > 1): ?>
    <div class="p-3 border-top"><?= pagination($pagination,'bonreception','index',$filtres) ?></div>
    <?php endif; ?>
</div>
