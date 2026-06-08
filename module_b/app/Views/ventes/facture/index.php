<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="factureclient"><input type="hidden" name="action" value="index">
        <div class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label-sm">Client</label>
                <select name="client_id" class="form-select form-select-sm"><option value="">Tous</option>
                    <?php foreach ($clients as $c): ?><option value="<?= $c['id'] ?>" <?= ($filtres['client_id']==$c['id'])?'selected':'' ?>><?= e($c['raison_sociale']) ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-md-2"><label class="form-label-sm">Statut</label>
                <select name="statut" class="form-select form-select-sm"><option value="">Tous</option>
                    <?php foreach (['NON_REGLE','PARTIEL','REGLE','ANNULE'] as $s): ?><option value="<?= $s ?>" <?= $filtres['statut']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-md-2"><label class="form-label-sm">Type</label>
                <select name="type_vente" class="form-select form-select-sm"><option value="">Tous</option>
                    <option value="COMPTANT" <?= $filtres['type_vente']==='COMPTANT'?'selected':'' ?>>COMPTANT</option>
                    <option value="CREDIT" <?= $filtres['type_vente']==='CREDIT'?'selected':'' ?>>CREDIT</option>
                </select></div>
            <div class="col-md-2"><label class="form-label-sm">Du</label><input type="date" name="date_debut" class="form-control form-control-sm" value="<?= e($filtres['date_debut']) ?>"></div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
                <a href="<?= url('factureclient','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
            </div>
        </div>
    </form>
</div>
<div class="card-section">
    <div class="section-header"><h6><i class="bi bi-receipt"></i> Factures client</h6><span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span></div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark"><tr><th>N° Facture</th><th>Client</th><th>Type</th><th>Date</th><th>Échéance</th><th class="text-end">TTC</th><th class="text-end">Réglé</th><th class="text-end">Restant</th><th>Statut</th><th class="text-center">Actions</th></tr></thead>
            <tbody>
            <?php if (empty($factures)): ?><tr><td colspan="10" class="text-center py-4 text-muted">Aucune facture.</td></tr><?php endif; ?>
            <?php foreach ($factures as $fc): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($fc['numero']) ?></span></td>
                <td><?= e($fc['client_nom']) ?></td>
                <td><span class="badge bg-<?= $fc['type_vente']==='COMPTANT'?'success':'info' ?>"><?= $fc['type_vente'] ?></span></td>
                <td><?= fmtDate($fc['date_facture']) ?></td>
                <td class="<?= ($fc['statut']!=='REGLE'&&$fc['date_echeance']&&$fc['date_echeance']<date('Y-m-d'))?'text-danger fw-bold':'' ?>"><?= fmtDate($fc['date_echeance']) ?></td>
                <td class="text-end"><?= money($fc['montant_ttc']) ?></td>
                <td class="text-end text-success"><?= money($fc['montant_regle']) ?></td>
                <td class="text-end <?= $fc['montant_restant']>0?'text-danger fw-semibold':'' ?>"><?= money($fc['montant_restant']) ?></td>
                <td><?= statutBadge($fc['statut']) ?></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="<?= url('factureclient','detail',['id'=>$fc['id']]) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="<?= url('factureclient','imprimer',['id'=>$fc['id']]) ?>" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination['last_page']>1): ?><div class="p-3 border-top"><?= pagination($pagination,'factureclient','index',$filtres) ?></div><?php endif; ?>
</div>
