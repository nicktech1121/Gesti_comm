<div class="row justify-content-center"><div class="col-xl-8">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-person-plus"></i> <?= e($title) ?></h6>
        <a href="<?= url('client','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <form method="post" class="p-4">
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label required">Code client</label>
                <input type="text" name="code" class="form-control text-uppercase" required maxlength="30"
                       value="<?= e($client['code']??'') ?>" placeholder="Ex: C001"></div>
            <div class="col-md-9"><label class="form-label required">Raison sociale</label>
                <input type="text" name="raison_sociale" class="form-control" required maxlength="200"
                       value="<?= e($client['raison_sociale']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Catégorie</label>
                <select name="categorie_id" class="form-select">
                    <option value="">– Sans catégorie –</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (($client['categorie_id']??0)==$cat['id'])?'selected':'' ?>>
                        <?= e($cat['libelle']) ?> (<?= $cat['remise_taux'] ?>%)
                    </option>
                    <?php endforeach; ?>
                </select></div>
            <div class="col-md-4"><label class="form-label">Nom du contact</label>
                <input type="text" name="nom_contact" class="form-control" maxlength="150"
                       value="<?= e($client['nom_contact']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" maxlength="30"
                       value="<?= e($client['telephone']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($client['email']??'') ?>"></div>
            <div class="col-md-8"><label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control" value="<?= e($client['adresse']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Ville</label>
                <input type="text" name="ville" class="form-control" maxlength="100"
                       value="<?= e($client['ville']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">NIF</label>
                <input type="text" name="nif" class="form-control" maxlength="50"
                       value="<?= e($client['nif']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Registre de Commerce</label>
                <input type="text" name="rc" class="form-control" maxlength="50"
                       value="<?= e($client['rc']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Plafond crédit (F)</label>
                <input type="number" name="plafond_credit" class="form-control" min="0" step="1"
                       value="<?= $client['plafond_credit']??0 ?>"></div>
            <?php if ($client): ?>
            <div class="col-12"><div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="est_actif" id="actif" <?= ($client['est_actif']??true)?'checked':'' ?>>
                <label class="form-check-label" for="actif">Client actif</label>
            </div></div>
            <?php endif; ?>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
            <a href="<?= url('client','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div></div>
<script>document.querySelector('input[name="code"]')?.addEventListener('input',function(){this.value=this.value.toUpperCase();});</script>
