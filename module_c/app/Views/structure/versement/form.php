<!-- form.php -->
<div class="row justify-content-center"><div class="col-xl-6">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-cash-coin"></i> <?= e($title) ?></h6>
        <a href="<?= url('versement','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <form method="post" class="p-4">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label required">Banque</label>
                <select name="banque_id" class="form-select" required>
                    <option value="">— Choisir une banque —</option>
                    <?php foreach ($banques as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= e($b['code'].' – '.$b['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label required">Montant (F)</label>
                <input type="number" name="montant" class="form-control" required min="1" step="1" placeholder="0">
            </div>
            <div class="col-md-6">
                <label class="form-label required">Date du versement</label>
                <input type="date" name="date_versement" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Référence</label>
                <input type="text" name="reference" class="form-control" placeholder="N° bordereau, reçu...">
            </div>
            <div class="col-md-6">
                <label class="form-label">Motif</label>
                <input type="text" name="motif" class="form-control" placeholder="Objet du versement...">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-info text-white"><i class="bi bi-save"></i> Enregistrer le versement</button>
            <a href="<?= url('versement','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div></div>
