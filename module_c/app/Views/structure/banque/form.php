<!-- form.php -->
<div class="row justify-content-center"><div class="col-xl-6">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-bank"></i> <?= e($title) ?></h6>
        <a href="<?= url('banque','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <form method="post" class="p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label required">Code banque</label>
                <input type="text" name="code" class="form-control text-uppercase" required maxlength="30"
                       value="<?= e($banque['code'] ?? '') ?>" placeholder="Ex: SCB">
            </div>
            <div class="col-md-8">
                <label class="form-label required">Nom de la banque</label>
                <input type="text" name="nom" class="form-control" required maxlength="150"
                       value="<?= e($banque['nom'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control"
                       value="<?= e($banque['adresse'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" maxlength="30"
                       value="<?= e($banque['telephone'] ?? '') ?>">
            </div>
            <?php if ($banque): ?>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="est_actif" id="actif"
                           <?= ($banque['est_actif'] ?? true) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="actif">Banque active</label>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer</button>
            <a href="<?= url('banque','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div></div>
<script>document.querySelector('input[name="code"]')?.addEventListener('input',function(){this.value=this.value.toUpperCase();});</script>
