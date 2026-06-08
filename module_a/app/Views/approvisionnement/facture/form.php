<div class="row justify-content-center">
<div class="col-xl-8">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-receipt"></i> <?= e($title) ?></h6>
        <a href="<?= url('bonreception','index') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
    <div class="p-4">
        <div class="alert alert-info mb-4">
            <strong>Bon de réception :</strong> <?= e($br['numero']) ?> –
            <strong>Fournisseur :</strong> <?= e($br['fournisseur_nom']) ?>
        </div>
        <form method="post">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label required">Date de facture</label>
                    <input type="date" name="date_facture" class="form-control" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date d'échéance</label>
                    <input type="date" name="date_echeance" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Notes / Réf. facture fourn.</label>
                    <input type="text" name="notes" class="form-control" placeholder="Référence fournisseur...">
                </div>
            </div>

            <!-- Récapitulatif lignes -->
            <div class="p-3 bg-light rounded border mb-4">
                <h6 class="mb-3"><i class="bi bi-list-check"></i> Récapitulatif des articles reçus</h6>
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>Produit</th>
                            <th class="text-end">Qté</th>
                            <th class="text-end">Prix unit. HT</th>
                            <th class="text-end">TVA %</th>
                            <th class="text-end">Montant HT</th>
                            <th class="text-end">Montant TTC</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($lignesBr as $l): ?>
                    <tr>
                        <td>
                            <span class="fw-semibold"><?= e($l['designation']) ?></span>
                            <span class="font-mono text-muted small"> (<?= e($l['code_produit']) ?>)</span>
                        </td>
                        <td class="text-end"><?= fmtNum($l['quantite_recue']) ?></td>
                        <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                        <td class="text-end"><?= $l['tva_taux'] ?>%</td>
                        <td class="text-end"><?= money($l['montant_ht']) ?></td>
                        <td class="text-end"><?= money($l['montant_ttc']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="4" class="text-end">Total HT</td>
                            <td class="text-end"><?= money($totHt) ?></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fs-6 text-primary">Total TTC</td>
                            <td colspan="2" class="text-end fs-6 text-primary fw-bold"><?= money($totTtc) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Créer la facture
                </button>
                <a href="<?= url('bonreception','detail',['id'=>$br['id']]) ?>" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
