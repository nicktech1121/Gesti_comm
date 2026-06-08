<div class="row justify-content-center"><div class="col-xl-8">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-truck"></i> <?= e($title) ?></h6>
        <a href="<?= url('fournisseur','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <form method="post" class="p-4">
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label required">Code</label>
                <input type="text" name="code" class="form-control text-uppercase" required maxlength="30"
                       value="<?= e($fourn['code']??'') ?>" placeholder="Ex: F001"></div>
            <div class="col-md-9"><label class="form-label required">Raison sociale</label>
                <input type="text" name="raison_sociale" class="form-control" required maxlength="200"
                       value="<?= e($fourn['raison_sociale']??'') ?>"></div>
            <div class="col-md-6"><label class="form-label">Nom du contact</label>
                <input type="text" name="nom_contact" class="form-control" maxlength="150"
                       value="<?= e($fourn['nom_contact']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" maxlength="30"
                       value="<?= e($fourn['telephone']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" maxlength="150"
                       value="<?= e($fourn['email']??'') ?>"></div>
            <div class="col-md-8"><label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control" value="<?= e($fourn['adresse']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Ville</label>
                <input type="text" name="ville" class="form-control" maxlength="100"
                       value="<?= e($fourn['ville']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">NIF</label>
                <input type="text" name="nif" class="form-control" maxlength="50"
                       value="<?= e($fourn['nif']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Registre de Commerce</label>
                <input type="text" name="rc" class="form-control" maxlength="50"
                       value="<?= e($fourn['rc']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Délai de livraison (jours)</label>
                <input type="number" name="delai_livraison" class="form-control" min="0"
                       value="<?= $fourn['delai_livraison']??0 ?>"></div>
            <?php if ($fourn): ?>
            <div class="col-md-12"><div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="est_actif" id="actif" <?= ($fourn['est_actif']??true)?'checked':'' ?>>
                <label class="form-check-label" for="actif">Fournisseur actif</label>
            </div></div>
            <?php endif; ?>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-warning text-white"><i class="bi bi-save"></i> Enregistrer</button>
            <a href="<?= url('fournisseur','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div></div>
<script>document.querySelector('input[name="code"]')?.addEventListener('input',function(){this.value=this.value.toUpperCase();});</script>
