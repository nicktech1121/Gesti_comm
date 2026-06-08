<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="commandeclient">
        <input type="hidden" name="action" value="index">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label-sm">Client</label>
                <select name="client_id" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach ($clients as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($filtres['client_id']==$c['id'])?'selected':'' ?>><?= e($c['raison_sociale']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label-sm">Statut</label>
                <select name="statut" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach (['BROUILLON','CONFIRME','EN_PREPARATION','LIVRE_PARTIEL','LIVRE_TOTAL','ANNULE'] as $s): ?>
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
                <a href="<?= url('commandeclient','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
                <a href="<?= url('commandeclient','creer') ?>" class="btn btn-success btn-sm ms-auto">
                    <i class="bi bi-plus-lg"></i> Nouvelle
                </a>
            </div>
        </div>
    </form>
</div>

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-file-earmark-text"></i> Commandes client</h6>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>N° Commande</th><th>Client</th><th>Date</th>
                    <th>Livraison prévue</th><th class="text-end">Montant TTC</th>
                    <th>Statut</th><th>Agent</th><th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($commandes)): ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">Aucune commande trouvée.</td></tr>
            <?php endif; ?>
            <?php foreach ($commandes as $cc): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($cc['numero']) ?></span></td>
                <td><?= e($cc['client_nom']) ?></td>
                <td><?= fmtDate($cc['date_commande']) ?></td>
                <td><?= fmtDate($cc['date_livraison']) ?></td>
                <td class="text-end fw-semibold"><?= money($cc['montant_ttc']) ?></td>
                <td><?= statutBadge($cc['statut']) ?></td>
                <td><small><?= e($cc['agent']) ?></small></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="<?= url('commandeclient','detail',['id'=>$cc['id']]) ?>" class="btn btn-outline-primary" title="Voir"><i class="bi bi-eye"></i></a>
                        <?php if (in_array($cc['statut'],['BROUILLON','CONFIRME'])): ?>
                        <a href="<?= url('commandeclient','modifier',['id'=>$cc['id']]) ?>" class="btn btn-outline-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                        <?php endif; ?>
                        <a href="<?= url('commandeclient','imprimer',['id'=>$cc['id']]) ?>" class="btn btn-outline-secondary" target="_blank" title="Imprimer"><i class="bi bi-printer"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination['last_page']>1): ?>
    <div class="p-3 border-top"><?= pagination($pagination,'commandeclient','index',$filtres) ?></div>
    <?php endif; ?>
</div>
