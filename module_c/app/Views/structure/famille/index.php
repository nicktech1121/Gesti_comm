<!-- index.php -->
<div class="card-section mb-3"><form method="get" class="p-3">
    <input type="hidden" name="controller" value="familleproduit"><input type="hidden" name="action" value="index">
    <div class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label-sm">Recherche</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Code ou libellé..." value="<?= e($search) ?>"></div>
        <div class="col-md-7 d-flex gap-2">
            <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i> Rechercher</button>
            <a href="<?= url('familleproduit','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
            <a href="<?= url('familleproduit','creer') ?>" class="btn btn-success btn-sm ms-auto"><i class="bi bi-plus-lg"></i> Nouvelle famille</a>
        </div>
    </div>
</form></div>

<div class="card-section">
    <div class="section-header"><h6><i class="bi bi-folder2-open"></i> Familles de produits</h6><span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span></div>
    <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead class="table-dark"><tr><th>Code</th><th>Libellé</th><th>Description</th><th class="text-center">Nb produits</th><th>Statut</th><th class="text-center">Actions</th></tr></thead>
        <tbody>
        <?php if (empty($familles)): ?><tr><td colspan="6" class="text-center py-4 text-muted">Aucune famille trouvée.</td></tr><?php endif; ?>
        <?php foreach ($familles as $f): ?>
        <tr>
            <td><span class="font-mono fw-semibold"><?= e($f['code']) ?></span></td>
            <td class="fw-semibold"><?= e($f['libelle']) ?></td>
            <td><small class="text-muted"><?= e(mb_strimwidth($f['description']??'',0,60,'…')) ?></small></td>
            <td class="text-center"><span class="badge bg-primary"><?= $f['nb_produits'] ?></span></td>
            <td><?= $f['est_actif'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>' ?></td>
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <a href="<?= url('produit','parFamille',['famille_id'=>$f['id']]) ?>" class="btn btn-outline-primary" title="Voir produits"><i class="bi bi-eye"></i></a>
                    <a href="<?= url('familleproduit','modifier',['id'=>$f['id']]) ?>" class="btn btn-outline-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('familleproduit','supprimer',['id'=>$f['id']]) ?>" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Supprimer cette famille et tous ses produits ?')"><i class="bi bi-trash3"></i></a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php if ($pagination['last_page']>1): ?><div class="p-3 border-top"><?= pagination($pagination,'familleproduit','index',['search'=>$search]) ?></div><?php endif; ?>
</div>
