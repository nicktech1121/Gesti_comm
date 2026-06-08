<!-- par_jour.php -->
<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="etatvente"><input type="hidden" name="action" value="parjour">
        <div class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label-sm required">Du</label><input type="date" name="date_debut" class="form-control form-control-sm" required value="<?= e($dateDebut) ?>"></div>
            <div class="col-md-3"><label class="form-label-sm required">Au</label><input type="date" name="date_fin" class="form-control form-control-sm" required value="<?= e($dateFin) ?>"></div>
            <div class="col-md-6 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Afficher</button>
                <a href="<?= url('etatvente','imprimerjour',['date_debut'=>$dateDebut,'date_fin'=>$dateFin]) ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
            </div>
        </div>
    </form>
</div>
<?php if (!empty($lignes)): ?>
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="kpi-card kpi-primary"><div class="kpi-icon"><i class="bi bi-graph-up"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= money($total) ?></div><div class="kpi-label">Total HT</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card kpi-success"><div class="kpi-icon"><i class="bi bi-percent"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= money($totalTva) ?></div><div class="kpi-label">Total TVA</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card kpi-warning"><div class="kpi-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= money($total+$totalTva) ?></div><div class="kpi-label">Total TTC</div></div>
        </div>
    </div>
</div>
<div class="card-section">
    <div class="section-header"><h6><i class="bi bi-calendar-day"></i> État des ventes du <?= fmtDate($dateDebut) ?> au <?= fmtDate($dateFin) ?></h6></div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-dark"><tr><th>Date</th><th>Client</th><th>Code produit</th><th>Produit</th><th class="text-end">Quantité</th><th class="text-end">Prix unit.</th><th class="text-end">Montant HT</th><th class="text-end">TVA</th></tr></thead>
            <tbody>
            <?php $curDate=null; foreach ($lignes as $l): ?>
            <?php if ($l['date_vente']!==$curDate): $curDate=$l['date_vente']; ?>
            <tr class="table-light"><td colspan="8" class="fw-semibold py-1"><i class="bi bi-calendar3"></i> <?= fmtDate($l['date_vente']) ?></td></tr>
            <?php endif; ?>
            <tr>
                <td></td><td><?= e($l['client']) ?></td>
                <td class="font-mono"><?= e($l['code_produit']) ?></td>
                <td><?= e($l['produit']) ?></td>
                <td class="text-end"><?= fmtNum($l['quantite']) ?></td>
                <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                <td class="text-end fw-semibold"><?= money($l['montant_ht']) ?></td>
                <td class="text-end"><?= money($l['montant_tva']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr><td colspan="6" class="text-end">TOTAL HT</td><td class="text-end text-primary"><?= money($total) ?></td><td class="text-end"><?= money($totalTva) ?></td></tr>
            </tfoot>
        </table>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info"><i class="bi bi-info-circle"></i> Aucune vente sur la période sélectionnée.</div>
<?php endif; ?>
