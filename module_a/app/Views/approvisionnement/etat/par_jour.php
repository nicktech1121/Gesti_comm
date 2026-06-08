<!-- Formulaire de sélection période -->
<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="etatachat">
        <input type="hidden" name="action" value="parjour">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label-sm required">Du</label>
                <input type="date" name="date_debut" class="form-control form-control-sm" required value="<?= e($dateDebut) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label-sm required">Au</label>
                <input type="date" name="date_fin" class="form-control form-control-sm" required value="<?= e($dateFin) ?>">
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Afficher</button>
                <a href="<?= url('etatachat','imprimerjour',['date_debut'=>$dateDebut,'date_fin'=>$dateFin]) ?>"
                   class="btn btn-outline-secondary btn-sm" target="_blank">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
            </div>
        </div>
    </form>
</div>

<?php if (!empty($lignes)): ?>
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-calendar-day"></i> État des achats – du <?= fmtDate($dateDebut) ?> au <?= fmtDate($dateFin) ?></h6>
        <span class="badge bg-primary"><?= money($total) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Fournisseur</th>
                    <th>Code produit</th>
                    <th>Produit</th>
                    <th class="text-end">Quantité</th>
                    <th class="text-end">Prix unit.</th>
                    <th class="text-end">Montant HT</th>
                </tr>
            </thead>
            <tbody>
            <?php $currentDate = null; foreach ($lignes as $l): ?>
            <?php if ($l['date_achat'] !== $currentDate): $currentDate = $l['date_achat']; ?>
            <tr class="table-light">
                <td colspan="7" class="fw-semibold py-1">
                    <i class="bi bi-calendar3"></i> <?= fmtDate($l['date_achat']) ?>
                </td>
            </tr>
            <?php endif; ?>
            <tr>
                <td></td>
                <td><?= e($l['fournisseur']) ?></td>
                <td class="font-mono"><?= e($l['code_produit']) ?></td>
                <td><?= e($l['produit']) ?></td>
                <td class="text-end"><?= fmtNum($l['quantite']) ?></td>
                <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                <td class="text-end fw-semibold"><?= money($l['montant_ht']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="6" class="text-end">TOTAL GÉNÉRAL HT</td>
                    <td class="text-end text-primary fs-6"><?= money($total) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Aucun achat sur la période sélectionnée.
</div>
<?php endif; ?>
