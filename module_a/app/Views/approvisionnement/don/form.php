<div class="row justify-content-center">
<div class="col-xl-7">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-gift"></i> <?= e($title) ?></h6>
        <a href="<?= url('entreedon','index') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
    <form method="post" class="p-4">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label required">Produit</label>
                <select name="produit_id" class="form-select" required>
                    <option value="">— Choisir un produit —</option>
                    <?php foreach ($produits as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= e($p['code'].' – '.$p['designation'].' ('.$p['famille'].')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Donateur</label>
                <input type="text" name="donateur" class="form-control" placeholder="Nom du donateur / organisation">
            </div>
            <div class="col-md-3">
                <label class="form-label required">Date d'entrée</label>
                <input type="date" name="date_entree" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label required">Quantité</label>
                <input type="number" name="quantite" class="form-control" required min="0.001" step="0.001" value="1">
            </div>
            <div class="col-md-3">
                <label class="form-label">Valeur unitaire (F)</label>
                <input type="number" name="valeur_unitaire" class="form-control" min="0" step="1" value="0">
                <div class="form-text">Valeur estimée (pour comptabilité). Peut être 0.</div>
            </div>
            <div class="col-md-3">
                <label class="form-label">N° Lot</label>
                <input type="text" name="lot" class="form-control" placeholder="Optionnel">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date d'expiration</label>
                <input type="date" name="date_expiration" class="form-control">
            </div>
            <div class="col-md-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Observations..."></textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-info text-white">
                <i class="bi bi-save"></i> Enregistrer le don
            </button>
            <a href="<?= url('entreedon','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div>
</div>
