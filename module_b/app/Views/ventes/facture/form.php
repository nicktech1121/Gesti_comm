<!-- form.php -->
<div class="row justify-content-center"><div class="col-xl-8">
<div class="card-section">
    <div class="section-header"><h6><i class="bi bi-receipt"></i> <?= e($title) ?></h6><a href="<?= url('bonlivraisonclient','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a></div>
    <div class="p-4">
        <div class="alert alert-info mb-4"><strong>BL :</strong> <?= e($bl['numero']) ?> – <strong>Client :</strong> <?= e($bl['client_nom']) ?></div>
        <form method="post">
            <div class="row g-3 mb-4">
                <div class="col-md-3"><label class="form-label required">Date facture</label><input type="date" name="date_facture" class="form-control" required value="<?= date('Y-m-d') ?>"></div>
                <div class="col-md-3"><label class="form-label">Date échéance</label><input type="date" name="date_echeance" class="form-control"></div>
                <div class="col-md-3"><label class="form-label required">Type de vente</label>
                    <select name="type_vente" class="form-select" required>
                        <option value="CREDIT">CRÉDIT</option>
                        <option value="COMPTANT">COMPTANT</option>
                    </select></div>
                <div class="col-md-3"><label class="form-label">Notes</label><input type="text" name="notes" class="form-control" placeholder="Optionnel"></div>
            </div>
            <div class="p-3 bg-light rounded border mb-4">
                <h6 class="mb-3"><i class="bi bi-list-check"></i> Articles</h6>
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-secondary"><tr><th>Produit</th><th class="text-end">Qté</th><th class="text-end">Prix unit.</th><th class="text-end">Remise</th><th class="text-end">TVA</th><th class="text-end">HT</th><th class="text-end">TTC</th></tr></thead>
                    <tbody>
                    <?php foreach ($lignesBl as $l): ?>
                    <tr><td><?= e($l['designation']) ?> <small class="font-mono text-muted">(<?= e($l['code_produit']) ?>)</small></td>
                        <td class="text-end"><?= fmtNum($l['quantite_livree']) ?></td>
                        <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                        <td class="text-end"><?= $l['remise_taux'] ?>%</td>
                        <td class="text-end"><?= $l['tva_taux'] ?>%</td>
                        <td class="text-end"><?= money($l['montant_ht']) ?></td>
                        <td class="text-end"><?= money($l['montant_ttc']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot class="fw-bold table-light">
                        <tr><td colspan="5" class="text-end">Total HT</td><td class="text-end"><?= money($totHt) ?></td><td></td></tr>
                        <tr><td colspan="5" class="text-end text-primary fs-6">Total TTC</td><td colspan="2" class="text-end text-primary fs-6 fw-bold"><?= money($totTtc) ?></td></tr>
                    </tfoot>
                </table>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Créer la facture</button>
        </form>
    </div>
</div>
</div></div>
