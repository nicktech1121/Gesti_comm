<!-- index.php -->
<div class="card-section mb-3"><form method="get" class="p-3">
    <input type="hidden" name="controller" value="client"><input type="hidden" name="action" value="index">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label-sm">Catégorie</label>
            <select name="categorie_id" class="form-select form-select-sm"><option value="">Toutes</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($filtres['categorie_id']==$cat['id'])?'selected':'' ?>><?= e($cat['libelle']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="col-md-5"><label class="form-label-sm">Recherche</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Code, raison sociale, ville..." value="<?= e($filtres['search']) ?>"></div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
            <a href="<?= url('client','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
            <a href="<?= url('client','imprimer') ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i></a>
            <a href="<?= url('client','creer') ?>" class="btn btn-success btn-sm ms-auto"><i class="bi bi-plus-lg"></i> Nouveau</a>
        </div>
    </div>
</form></div>

<div class="card-section">
    <div class="section-header"><h6><i class="bi bi-people"></i> Clients</h6><span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span></div>
    <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead class="table-dark"><tr><th>Code</th><th>Raison sociale</th><th>Catégorie</th><th>Ville</th><th>Téléphone</th><th class="text-end">Plafond crédit</th><th class="text-end">Solde</th><th>Statut</th><th class="text-center">Actions</th></tr></thead>
        <tbody>
        <?php if (empty($clients)): ?><tr><td colspan="9" class="text-center py-4 text-muted">Aucun client trouvé.</td></tr><?php endif; ?>
        <?php foreach ($clients as $c): ?>
        <tr>
            <td><span class="font-mono fw-semibold"><?= e($c['code']) ?></span></td>
            <td class="fw-semibold"><?= e($c['raison_sociale']) ?></td>
            <td><?php if ($c['categorie']): ?><span class="badge bg-info text-dark"><?= e($c['categorie']) ?></span><?php else: ?><span class="text-muted">–</span><?php endif; ?></td>
            <td><?= e($c['ville']??'–') ?></td>
            <td><?= e($c['telephone']??'–') ?></td>
            <td class="text-end"><?= money($c['plafond_credit']) ?></td>
            <td class="text-end <?= $c['solde']>0?'text-success':'' ?>"><?= money($c['solde']) ?></td>
            <td><?= $c['est_actif'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>' ?></td>
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <a href="<?= url('client','modifier',['id'=>$c['id']]) ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('client','supprimer',['id'=>$c['id']]) ?>" class="btn btn-outline-danger" onclick="return confirm('Supprimer ce client ?')"><i class="bi bi-trash3"></i></a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php if ($pagination['last_page']>1): ?><div class="p-3 border-top"><?= pagination($pagination,'client','index',$filtres) ?></div><?php endif; ?>
</div>
