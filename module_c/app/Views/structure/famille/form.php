<div class="row justify-content-center"><div class="col-xl-6">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-folder2-open"></i> <?= e($title) ?></h6>
        <a href="<?= url('familleproduit','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <form method="post" class="p-4">
        <div class="mb-3">
            <label class="form-label required">Code famille</label>
            <input type="text" name="code" class="form-control text-uppercase" required maxlength="30"
                   value="<?= e($famille['code'] ?? '') ?>" placeholder="Ex: MED, CONS, EQUIP...">
            <div class="form-text">Majuscules uniquement, sans espaces.</div>
        </div>
        <div class="mb-3">
            <label class="form-label required">Libellé</label>
            <input type="text" name="libelle" class="form-control" required maxlength="150"
                   value="<?= e($famille['libelle'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= e($famille['description'] ?? '') ?></textarea>
        </div>
        <?php if ($famille): ?>
        <div class="mb-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="est_actif" id="est_actif"
                       <?= $famille['est_actif'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="est_actif">Famille active</label>
            </div>
        </div>
        <?php endif; ?>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer</button>
            <a href="<?= url('familleproduit','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div></div>
<script>
document.querySelector('input[name="code"]')?.addEventListener('input', function(){
    this.value = this.value.toUpperCase().replace(/\s/g,'');
});
</script>
