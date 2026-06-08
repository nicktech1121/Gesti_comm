<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-clipboard-check"></i> Bons d'entrée stock</h6>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>N° Bon d'entrée</th>
                    <th>Source</th>
                    <th>Date</th>
                    <th>Agent</th>
                    <th>Notes</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($bons)): ?>
                <tr><td colspan="6" class="text-center py-4 text-muted">Aucun bon d'entrée.</td></tr>
            <?php endif; ?>
            <?php foreach ($bons as $be): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($be['numero']) ?></span></td>
                <td><?= statutBadge($be['source_type']) ?></td>
                <td><?= fmtDate($be['date_entree']) ?></td>
                <td><small><?= e($be['agent']) ?></small></td>
                <td><small class="text-muted"><?= e(mb_strimwidth($be['notes']??'',0,60,'…')) ?></small></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="<?= url('bonentree','detail',['id'=>$be['id']]) ?>"
                           class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="<?= url('bonentree','imprimer',['id'=>$be['id']]) ?>"
                           class="btn btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination['last_page'] > 1): ?>
    <div class="p-3 border-top"><?= pagination($pagination,'bonentree','index') ?></div>
    <?php endif; ?>
</div>
