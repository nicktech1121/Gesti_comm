<div class="card-section mb-3"><form method="get" class="p-3">
    <input type="hidden" name="controller" value="produit"><input type="hidden" name="action" value="index">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label-sm">Famille</label>
            <select name="famille_id" class="form-select form-select-sm"><option value="">Toutes</option>
                <?php foreach ($familles as $f): ?>
                <option value="<?= $f['id'] ?>" <?= ($filtres['famille_id']==$f['id'])?'selected':'' ?>><?= e($f['libelle']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="col-md-2"><label class="form-label-sm">Type</label>
            <select name="type_produit" class="form-select form-select-sm"><option value="">Tous</option>
                <?php foreach (['STANDARD','DON','FRACTIONNE'] as $t): ?>
                <option value="<?= $t ?>" <?= $filtres['type_produit']===$t?'selected':'' ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="col-md-3"><label class="form-label-sm">Recherche</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Code ou désignation..." value="<?= e($filtres['search']) ?>"></div>
        <div class="col-md-1"><label class="form-label-sm">Alerte stock</label>
            <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="alerte_stock" value="1" <?= $filtres['alerte_stock']?'checked':'' ?>></div></div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
            <a href="<?= url('produit','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
            <a href="<?= url('produit','creer') ?>" class="btn btn-success btn-sm ms-auto"><i class="bi bi-plus-lg"></i> Nouveau</a>
        </div>
    </div>
</form></div>

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-box-seam"></i> Produits</h6>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span>
            <a href="<?= url('produit','imprimerliste') ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
        </div>
    </div>
    <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead class="table-dark"><tr><th>Code</th><th>Désignation</th><th>Famille</th><th>Type</th><th class="text-end">Prix achat</th><th class="text-end">Prix vente</th><th class="text-end">Stock</th><th>État stock</th><th>Statut</th><th class="text-center">Actions</th></tr></thead>
        <tbody>
        <?php if (empty($produits)): ?><tr><td colspan="10" class="text-center py-4 text-muted">Aucun produit trouvé.</td></tr><?php endif; ?>
        <?php foreach ($produits as $p): ?>
        <tr>
            <td><span class="font-mono fw-semibold"><?= e($p['code']) ?></span></td>
            <td>
                <?= e($p['designation']) ?>
                <?php if ($p['produit_pere_nom']): ?><br><small class="text-muted"><i class="bi bi-diagram-2"></i> Fils de <?= e($p['produit_pere_nom']) ?></small><?php endif; ?>
            </td>
            <td><small><?= e($p['famille']) ?></small></td>
            <td><span class="badge bg-<?= $p['type_produit']==='STANDARD'?'primary':($p['type_produit']==='DON'?'info':'warning text-dark') ?>"><?= $p['type_produit'] ?></span></td>
            <td class="text-end"><?= money($p['prix_achat']) ?></td>
            <td class="text-end"><?= money($p['prix_vente']) ?></td>
            <td class="text-end <?= $p['etat_stock']==='RUPTURE'?'text-danger fw-bold':($p['etat_stock']==='CRITIQUE'?'text-warning fw-semibold':'') ?>"><?= fmtNum($p['stock_actuel'],0) ?></td>
            <td><span class="badge bg-<?= $p['etat_stock']==='OK'?'success':($p['etat_stock']==='CRITIQUE'?'warning text-dark':'danger') ?>"><?= $p['etat_stock'] ?></span></td>
            <td><?= $p['est_actif'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>' ?></td>
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <a href="<?= url('produit','detail',['id'=>$p['id']]) ?>" class="btn btn-outline-primary" title="Voir"><i class="bi bi-eye"></i></a>
                    <a href="<?= url('produit','modifier',['id'=>$p['id']]) ?>" class="btn btn-outline-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('produit','supprimer',['id'=>$p['id']]) ?>" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Supprimer ce produit ?')"><i class="bi bi-trash3"></i></a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php if ($pagination['last_page']>1): ?><div class="p-3 border-top"><?= pagination($pagination,'produit','index',$filtres) ?></div><?php endif; ?>
</div>
