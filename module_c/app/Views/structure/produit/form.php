<div class="row justify-content-center"><div class="col-xl-9">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-box-seam"></i> <?= e($title) ?></h6>
        <a href="<?= url('produit','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <?php if ($pere): ?><div class="alert alert-info mx-4 mt-3 mb-0"><i class="bi bi-diagram-2"></i> Produit fils de <strong><?= e($pere['designation']) ?></strong> (<?= e($pere['code']) ?>)</div><?php endif; ?>
    <form method="post" class="p-4">
        <?php if ($pere): ?><input type="hidden" name="produit_pere_id" value="<?= $pere['id'] ?>"><input type="hidden" name="type_produit" value="STANDARD"><?php endif; ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label required">Famille</label>
                <select name="famille_id" class="form-select" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($familles as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= (($produit['famille_id']??0)==$f['id']||(isset($pere)&&($pere['famille_id']??0)==$f['id']))?'selected':'' ?>><?= e($f['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label required">Code produit</label>
                <input type="text" name="code" class="form-control text-uppercase" required maxlength="50"
                       value="<?= e($produit['code'] ?? '') ?>" placeholder="Ex: PARA500">
            </div>
            <div class="col-md-5">
                <label class="form-label required">Désignation</label>
                <input type="text" name="designation" class="form-control" required maxlength="200"
                       value="<?= e($produit['designation'] ?? '') ?>">
            </div>
            <?php if (!$pere): ?>
            <div class="col-md-3">
                <label class="form-label required">Type produit</label>
                <select name="type_produit" class="form-select" required>
                    <?php foreach (['STANDARD','DON','FRACTIONNE'] as $t): ?>
                    <option value="<?= $t ?>" <?= (($produit['type_produit']??'STANDARD')===$t)?'selected':'' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Produit père (si fils)</label>
                <select name="produit_pere_id" class="form-select">
                    <option value="">– Aucun (produit racine) –</option>
                    <?php foreach ($peres as $pp): ?>
                    <option value="<?= $pp['id'] ?>" <?= (($produit['produit_pere_id']??0)==$pp['id'])?'selected':'' ?>><?= e($pp['code'].' – '.$pp['designation']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-md-3">
                <label class="form-label">Unité de mesure</label>
                <select name="unite_id" class="form-select">
                    <option value="">– Sans –</option>
                    <?php foreach ($unites as $u): ?>
                    <option value="<?= $u['id'] ?>" <?= (($produit['unite_id']??0)==$u['id'])?'selected':'' ?>><?= e($u['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Prix d'achat (F)</label>
                <input type="number" name="prix_achat" class="form-control" min="0" step="1" value="<?= $produit['prix_achat']??0 ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Prix de vente (F)</label>
                <input type="number" name="prix_vente" class="form-control" min="0" step="1" value="<?= $produit['prix_vente']??0 ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">TVA (%)</label>
                <input type="number" name="tva_taux" class="form-control" min="0" max="100" step="0.01" value="<?= $produit['tva_taux']??0 ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Stock minimum</label>
                <input type="number" name="stock_min" class="form-control" min="0" step="0.001" value="<?= $produit['stock_min']??0 ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"><?= e($produit['description']??'') ?></textarea>
            </div>
            <div class="col-md-4">
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="est_perissable" id="peris" <?= ($produit['est_perissable']??false)?'checked':'' ?>>
                    <label class="form-check-label" for="peris">Produit périssable</label>
                </div>
            </div>
            <?php if ($produit): ?>
            <div class="col-md-4">
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="est_actif" id="actif" <?= ($produit['est_actif']??true)?'checked':'' ?>>
                    <label class="form-check-label" for="actif">Produit actif</label>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer</button>
            <a href="<?= url('produit','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div></div>
<script>document.querySelector('input[name="code"]')?.addEventListener('input',function(){this.value=this.value.toUpperCase();});</script>
