<!-- Filtres -->
<div class="card-section mb-3">
    <form method="get" action="<?= url('boncommande', 'index') ?>" class="p-3">
        <input type="hidden" name="controller" value="boncommande">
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
                    <?php foreach (['BROUILLON','CONFIRME','RECU_PARTIEL','RECU_TOTAL','ANNULE'] as $s): ?>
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
                <a href="<?= url('boncommande', 'index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
                <a href="<?= url('boncommande', 'creer') ?>" class="btn btn-success btn-sm ms-auto">
                    <i class="bi bi-plus-lg"></i> Nouveau
                </a>
            </div>
        </div>
    </form>
</div>

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-file-earmark-text"></i> Bons de commande fournisseur</h6>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>N° Commande</th>
                    <th>Fournisseur</th>
                    <th>Date</th>
                    <th>Livraison prévue</th>
                    <th class="text-end">Montant TTC</th>
                    <th>Statut</th>
                    <th>Agent</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($bons)): ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">Aucun bon de commande trouvé.</td></tr>
            <?php endif; ?>
            <?php foreach ($bons as $bc): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($bc['numero']) ?></span></td>
                <td><?= e($bc['fournisseur_nom']) ?></td>
                <td><?= fmtDate($bc['date_commande']) ?></td>
                <td><?= fmtDate($bc['date_livraison']) ?></td>
                <td class="text-end fw-semibold"><?= money($bc['montant_ttc']) ?></td>
                <td><?= statutBadge($bc['statut']) ?></td>
                <td><small><?= e($bc['agent']) ?></small></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="<?= url('boncommande', 'detail', ['id' => $bc['id']]) ?>"
                           class="btn btn-outline-primary" title="Voir"><i class="bi bi-eye"></i></a>
                        <?php if ($bc['statut'] === 'BROUILLON'): ?>
                        <a href="<?= url('boncommande', 'modifier', ['id' => $bc['id']]) ?>"
                           class="btn btn-outline-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                        <?php endif; ?>
                        <a href="<?= url('boncommande', 'imprimer', ['id' => $bc['id']]) ?>"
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
    <div class="p-3 border-top">
        <?= pagination($pagination, 'boncommande', 'index', $filtres) ?>
    </div>
    <?php endif; ?>
</div>
