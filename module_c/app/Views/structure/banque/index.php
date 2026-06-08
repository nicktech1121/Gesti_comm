<!-- index.php -->
<div class="card-section mb-3">
    <div class="section-header">
        <h6><i class="bi bi-bank"></i> Banques</h6>
        <a href="<?= url('banque','creer') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nouvelle banque</a>
    </div>
    <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead class="table-dark"><tr><th>Code</th><th>Nom</th><th>Téléphone</th><th>Adresse</th><th class="text-end">Solde</th><th class="text-end">Total versé</th><th>Statut</th><th class="text-center">Actions</th></tr></thead>
        <tbody>
        <?php if (empty($banques)): ?><tr><td colspan="8" class="text-center py-4 text-muted">Aucune banque.</td></tr><?php endif; ?>
        <?php foreach ($banques as $b): ?>
        <tr>
            <td><span class="font-mono fw-semibold"><?= e($b['code']) ?></span></td>
            <td class="fw-semibold"><?= e($b['nom']) ?></td>
            <td><?= e($b['telephone']??'–') ?></td>
            <td><small class="text-muted"><?= e(mb_strimwidth($b['adresse']??'',0,40,'…')) ?></small></td>
            <td class="text-end fw-semibold text-primary"><?= money($b['solde']) ?></td>
            <td class="text-end"><?= money($b['total_verses']) ?></td>
            <td><?= $b['est_actif'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <a href="<?= url('banque','modifier',['id'=>$b['id']]) ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('versement','creer') ?>" class="btn btn-outline-info" title="Versement"><i class="bi bi-cash-coin"></i></a>
                    <a href="<?= url('banque','supprimer',['id'=>$b['id']]) ?>" class="btn btn-outline-danger" onclick="return confirm('Supprimer cette banque ?')"><i class="bi bi-trash3"></i></a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light fw-bold">
            <tr><td colspan="4" class="text-end">TOTAL SOLDES</td>
                <td class="text-end text-primary"><?= money(array_sum(array_column($banques,'solde'))) ?></td>
                <td class="text-end"><?= money(array_sum(array_column($banques,'total_verses'))) ?></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table></div>
    <?php if ($pagination['last_page']>1): ?><div class="p-3 border-top"><?= pagination($pagination,'banque','index') ?></div><?php endif; ?>
</div>
