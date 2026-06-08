<!-- par_famille.php -->
<div class="card-section mb-3">
    <div class="section-header">
        <h6><i class="bi bi-folder2-open"></i> <?= e($famille['libelle']) ?> <small class="text-muted">(<?= e($famille['code']) ?>)</small></h6>
        <div class="d-flex gap-2">
            <a href="<?= url('produit','creer',['famille_id'=>$famille['id']]) ?>" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Ajouter produit</a>
            <a href="<?= url('produit','imprimerliste',['famille_id'=>$famille['id']]) ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i></a>
            <a href="<?= url('familleproduit','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
    </div>
    <?php if (empty($produits)): ?>
    <div class="p-4 text-center text-muted">Aucun produit dans cette famille.</div>
    <?php else: ?>
    <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead class="table-dark"><tr><th>Code</th><th>Désignation</th><th>Type</th><th class="text-end">Prix achat</th><th class="text-end">Prix vente</th><th class="text-end">Stock</th><th>État</th><th class="text-center">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($produits as $p): ?>
        <tr>
            <td><span class="font-mono fw-semibold"><?= e($p['code']) ?></span></td>
            <td><?= e($p['designation']) ?></td>
            <td><span class="badge bg-<?= $p['type_produit']==='STANDARD'?'primary':($p['type_produit']==='DON'?'info':'warning text-dark') ?>"><?= $p['type_produit'] ?></span></td>
            <td class="text-end"><?= money($p['prix_achat']) ?></td>
            <td class="text-end"><?= money($p['prix_vente']) ?></td>
            <td class="text-end fw-semibold <?= $p['etat_stock']==='RUPTURE'?'text-danger':($p['etat_stock']==='CRITIQUE'?'text-warning':'text-success') ?>"><?= fmtNum($p['stock_actuel'],0) ?> <?= e($p['unite']??'') ?></td>
            <td><span class="badge bg-<?= $p['etat_stock']==='OK'?'success':($p['etat_stock']==='CRITIQUE'?'warning text-dark':'danger') ?>"><?= $p['etat_stock'] ?></span></td>
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <a href="<?= url('produit','detail',['id'=>$p['id']]) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                    <a href="<?= url('produit','modifier',['id'=>$p['id']]) ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light fw-bold">
            <tr>
                <td colspan="5" class="text-end">Valeur stock total (achat)</td>
                <td class="text-end"><?= money(array_sum(array_map(fn($p) => $p['stock_actuel'] * $p['prix_achat'], $produits))) ?></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table></div>
    <?php endif; ?>
</div>
