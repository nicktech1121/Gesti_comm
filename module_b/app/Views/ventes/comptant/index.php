<!-- index.php -->
<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="ventecomptant"><input type="hidden" name="action" value="index">
        <div class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label-sm">Du</label><input type="date" name="date_debut" class="form-control form-control-sm" value="<?= e($filtres['date_debut']) ?>"></div>
            <div class="col-md-3"><label class="form-label-sm">Au</label><input type="date" name="date_fin" class="form-control form-control-sm" value="<?= e($filtres['date_fin']) ?>"></div>
            <div class="col-md-6 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
                <a href="<?= url('ventecomptant','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
                <a href="<?= url('ventecomptant','creer') ?>" class="btn btn-success btn-sm ms-auto"><i class="bi bi-cash-register"></i> Nouvelle vente</a>
            </div>
        </div>
    </form>
</div>
<div class="alert alert-success d-flex align-items-center mb-3">
    <i class="bi bi-cash-stack me-2 fs-5"></i>
    <strong>Caisse du jour :&nbsp;</strong> <?= money($totalJour) ?>
</div>
<div class="card-section">
    <div class="section-header"><h6><i class="bi bi-journal-text"></i> Historique des ventes comptant</h6><span class="badge bg-secondary"><?= $pagination['total'] ?> vente(s)</span></div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark"><tr><th>N°</th><th>Client</th><th>Date/Heure</th><th>Mode paiement</th><th class="text-end">TTC</th><th class="text-end">Perçu</th><th class="text-end">Monnaie</th><th>Agent</th><th class="text-center">Actions</th></tr></thead>
            <tbody>
            <?php if (empty($ventes)): ?><tr><td colspan="9" class="text-center py-4 text-muted">Aucune vente trouvée.</td></tr><?php endif; ?>
            <?php foreach ($ventes as $vc): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($vc['numero']) ?></span></td>
                <td><?= e($vc['client_nom']) ?></td>
                <td><?= e(date('d/m/Y H:i', strtotime($vc['date_vente']))) ?></td>
                <td><span class="badge bg-secondary"><?= e($vc['mode_paiement']) ?></span></td>
                <td class="text-end fw-semibold"><?= money($vc['montant_ttc']) ?></td>
                <td class="text-end"><?= money($vc['montant_percu']) ?></td>
                <td class="text-end text-success"><?= money($vc['monnaie_rendue']) ?></td>
                <td><small><?= e($vc['agent']) ?></small></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="<?= url('ventecomptant','ticket',['id'=>$vc['id']]) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="<?= url('ventecomptant','imprimerticket',['id'=>$vc['id']]) ?>" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination['last_page']>1): ?><div class="p-3 border-top"><?= pagination($pagination,'ventecomptant','index',$filtres) ?></div><?php endif; ?>
</div>
