<!-- Filtres -->
<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="facturefournisseur">
        <input type="hidden" name="action" value="index">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label-sm">Fournisseur</label>
                <select name="fournisseur_id" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach ($fournisseurs as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= ($filtres['fournisseur_id']==$f['id'])?'selected':'' ?>>
                        <?= e($f['raison_sociale']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label-sm">Statut</label>
                <select name="statut" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach (['NON_REGLE','PARTIEL','REGLE','ANNULE'] as $s): ?>
                    <option value="<?= $s ?>" <?= $filtres['statut']===$s?'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrer</button>
                <a href="<?= url('facturefournisseur','index') ?>" class="btn btn-outline-secondary btn-sm">Réinit.</a>
            </div>
        </div>
    </form>
</div>

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-receipt"></i> Factures fournisseur</h6>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> résultat(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>N° Facture</th>
                    <th>Fournisseur</th>
                    <th>BR lié</th>
                    <th>Date</th>
                    <th>Échéance</th>
                    <th class="text-end">Montant TTC</th>
                    <th class="text-end">Réglé</th>
                    <th class="text-end">Restant</th>
                    <th>Statut</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($factures)): ?>
                <tr><td colspan="10" class="text-center py-4 text-muted">Aucune facture trouvée.</td></tr>
            <?php endif; ?>
            <?php foreach ($factures as $ff): ?>
            <tr>
                <td><span class="font-mono fw-semibold"><?= e($ff['numero']) ?></span></td>
                <td><?= e($ff['fournisseur_nom']) ?></td>
                <td><span class="font-mono small"><?= e($ff['br_numero']) ?></span></td>
                <td><?= fmtDate($ff['date_facture']) ?></td>
                <td class="<?= ($ff['statut'] !== 'REGLE' && $ff['date_echeance'] && $ff['date_echeance'] < date('Y-m-d')) ? 'text-danger fw-bold' : '' ?>">
                    <?= fmtDate($ff['date_echeance']) ?>
                </td>
                <td class="text-end"><?= money($ff['montant_ttc']) ?></td>
                <td class="text-end text-success"><?= money($ff['montant_regle']) ?></td>
                <td class="text-end <?= $ff['montant_restant'] > 0 ? 'text-danger fw-semibold' : '' ?>">
                    <?= money($ff['montant_restant']) ?>
                </td>
                <td><?= statutBadge($ff['statut']) ?></td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="<?= url('facturefournisseur','detail',['id'=>$ff['id']]) ?>"
                           class="btn btn-outline-primary" title="Voir"><i class="bi bi-eye"></i></a>
                        <a href="<?= url('facturefournisseur','imprimer',['id'=>$ff['id']]) ?>"
                           class="btn btn-outline-secondary" title="Imprimer" target="_blank">
                            <i class="bi bi-printer"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination['last_page'] > 1): ?>
    <div class="p-3 border-top"><?= pagination($pagination,'facturefournisseur','index',$filtres) ?></div>
    <?php endif; ?>
</div>
