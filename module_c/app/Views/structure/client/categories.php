<!-- categories.php -->
<div class="row g-4">
<div class="col-lg-7">
    <div class="card-section">
        <div class="section-header"><h6><i class="bi bi-tags"></i> Catégories clients</h6></div>
        <div class="table-responsive"><table class="table table-sm table-hover mb-0">
            <thead class="table-dark"><tr><th>Code</th><th>Libellé</th><th class="text-end">Remise %</th><th>Description</th><th>Statut</th><th class="text-center">Actions</th></tr></thead>
            <tbody>
            <?php if (empty($categories)): ?><tr><td colspan="6" class="text-center py-3 text-muted">Aucune catégorie.</td></tr><?php endif; ?>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td class="font-mono fw-semibold"><?= e($cat['code']) ?></td>
                <td class="fw-semibold"><?= e($cat['libelle']) ?></td>
                <td class="text-end"><span class="badge bg-info text-dark"><?= $cat['remise_taux'] ?>%</span></td>
                <td><small class="text-muted"><?= e(mb_strimwidth($cat['description']??'',0,50,'…')) ?></small></td>
                <td><?= $cat['est_actif'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>' ?></td>
                <td class="text-center">
                    <button class="btn btn-outline-warning btn-sm btn-edit-cat"
                        data-id="<?= $cat['id'] ?>"
                        data-code="<?= e($cat['code']) ?>"
                        data-libelle="<?= e($cat['libelle']) ?>"
                        data-remise="<?= $cat['remise_taux'] ?>"
                        data-desc="<?= e($cat['description']??'') ?>"
                        data-actif="<?= $cat['est_actif']?1:0 ?>">
                        <i class="bi bi-pencil"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<div class="col-lg-5">
    <div class="card-section">
        <div class="section-header"><h6 id="form-title"><i class="bi bi-plus-circle"></i> Nouvelle catégorie</h6></div>
        <form method="post" class="p-4">
            <input type="hidden" name="edit_id" id="edit_id" value="0">
            <div class="mb-3"><label class="form-label required">Code</label>
                <input type="text" name="code" id="f-code" class="form-control text-uppercase" required maxlength="30" placeholder="Ex: HOSP"></div>
            <div class="mb-3"><label class="form-label required">Libellé</label>
                <input type="text" name="libelle" id="f-libelle" class="form-control" required maxlength="100"></div>
            <div class="mb-3"><label class="form-label">Remise (%)</label>
                <input type="number" name="remise_taux" id="f-remise" class="form-control" min="0" max="100" step="0.01" value="0"></div>
            <div class="mb-3"><label class="form-label">Description</label>
                <textarea name="description" id="f-desc" class="form-control" rows="2"></textarea></div>
            <div class="mb-3 d-none" id="div-actif">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="est_actif" id="f-actif" checked>
                    <label class="form-check-label" for="f-actif">Catégorie active</label>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="btn-submit"><i class="bi bi-save"></i> Enregistrer</button>
                <button type="button" class="btn btn-outline-secondary d-none" id="btn-reset" onclick="resetForm()">Annuler modif.</button>
            </div>
        </form>
    </div>
</div>
</div>
<script>
function resetForm(){
    document.getElementById('edit_id').value='0';
    document.getElementById('f-code').value='';
    document.getElementById('f-libelle').value='';
    document.getElementById('f-remise').value='0';
    document.getElementById('f-desc').value='';
    document.getElementById('form-title').innerHTML='<i class="bi bi-plus-circle"></i> Nouvelle catégorie';
    document.getElementById('div-actif').classList.add('d-none');
    document.getElementById('btn-reset').classList.add('d-none');
}
document.querySelectorAll('.btn-edit-cat').forEach(btn=>{
    btn.addEventListener('click',()=>{
        document.getElementById('edit_id').value=btn.dataset.id;
        document.getElementById('f-code').value=btn.dataset.code;
        document.getElementById('f-libelle').value=btn.dataset.libelle;
        document.getElementById('f-remise').value=btn.dataset.remise;
        document.getElementById('f-desc').value=btn.dataset.desc;
        document.getElementById('f-actif').checked=btn.dataset.actif==='1';
        document.getElementById('form-title').innerHTML='<i class="bi bi-pencil"></i> Modifier catégorie';
        document.getElementById('div-actif').classList.remove('d-none');
        document.getElementById('btn-reset').classList.remove('d-none');
    });
});
document.querySelector('input[name="code"]')?.addEventListener('input',function(){this.value=this.value.toUpperCase();});
</script>
