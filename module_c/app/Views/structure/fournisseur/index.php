<!-- index.php -->
<div class="card-section mb-3"><form method="get" class="p-3">
    <input type="hidden" name="controller" value="fournisseur"><input type="hidden" name="action" value="index">
    <div class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label-sm">Recherche</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Code, raison sociale, ville..." value="<?= e($search) ?>"></div>
        <div class="col-md-7 d-flex gap-2">
            <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i> Rechercher</button>
            <a href="<?= url('fournisseur','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
            <a href="<?= url('fournisseur','imprimer') ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
            <a href="<?= url('fournisseur','creer') ?>" class="btn btn-warning btn-sm ms-auto"><i class="bi bi-plus-lg"></i> Nouveau fournisseur</a>
        </div>
    </div>
</form></div>

<div class="card-section">
    <div class="section-header"><h6><i class="bi bi-truck"></i> Fournisseurs</h6><span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span></div>
    <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead class="table-dark"><tr><th>Code</th><th>Raison sociale</th><th>Contact</th><th>Ville</th><th>Téléphone</th><th>Délai livr.</th><th class="text-end">Solde</th><th>Statut</th><th class="text-center">Actions</th></tr></thead>
        <tbody>
        <?php if (empty($fournisseurs)): ?><tr><td colspan="9" class="text-center py-4 text-muted">Aucun fournisseur trouvé.</td></tr><?php endif; ?>
        <?php foreach ($fournisseurs as $f): ?>
        <tr>
            <td><span class="font-mono fw-semibold"><?= e($f['code']) ?></span></td>
            <td class="fw-semibold"><?= e($f['raison_sociale']) ?></td>
            <td><small><?= e($f['nom_contact']??'–') ?></small></td>
            <td><?= e($f['ville']??'–') ?></td>
            <td><?= e($f['telephone']??'–') ?></td>
            <td class="text-center"><?= $f['delai_livraison'] ?>j</td>
            <td class="text-end <?= $f['solde']<0?'text-danger':'' ?>"><?= money($f['solde']) ?></td>
            <td><?= $f['est_actif'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>' ?></td>
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <a href="<?= url('fournisseur','modifier',['id'=>$f['id']]) ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('fournisseur','supprimer',['id'=>$f['id']]) ?>" class="btn btn-outline-danger" onclick="return confirm('Supprimer ce fournisseur ?')"><i class="bi bi-trash3"></i></a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php if ($pagination['last_page']>1): ?><div class="p-3 border-top"><?= pagination($pagination,'fournisseur','index',['search'=>$search]) ?></div><?php endif; ?>
</div>
