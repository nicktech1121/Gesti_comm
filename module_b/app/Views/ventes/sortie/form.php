<div class="row justify-content-center"><div class="col-xl-9">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-box-arrow-up-right"></i> <?= e($title) ?></h6>
        <a href="<?= url('bonsortie','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <div class="alert alert-warning mx-4 mt-3 mb-0">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <strong>Attention :</strong> La validation d'un bon de sortie <strong>décrémente immédiatement le stock</strong>. Cette opération est irréversible.
    </div>
    <form method="post" class="p-4">
        <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label required">Date de sortie</label><input type="date" name="date_sortie" class="form-control" required value="<?= date('Y-m-d') ?>"></div>
            <div class="col-md-3"><label class="form-label required">Motif</label>
                <select name="motif" class="form-select" required>
                    <option value="PERIME">Périmé</option>
                    <option value="CASSE">Cassé / Détérioré</option>
                    <option value="PERTE">Perte / Vol</option>
                    <option value="AUTRE">Autre</option>
                </select></div>
            <div class="col-md-6"><label class="form-label">Notes / Justification</label><input type="text" name="notes" class="form-control" placeholder="Décrire la raison de la sortie..."></div>
        </div>

        <div class="section-subheader mb-2">
            <h6><i class="bi bi-list-ul"></i> Produits à sortir</h6>
            <button type="button" class="btn btn-sm btn-outline-warning" id="btn-add"><i class="bi bi-plus-lg"></i> Ajouter</button>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" id="table-lignes">
                <thead class="table-dark"><tr><th style="width:45%">Produit</th><th style="width:15%">Qté à sortir</th><th style="width:15%">Stock actuel</th><th style="width:15%">Valeur unit. (F)</th><th style="width:10%"></th></tr></thead>
                <tbody id="lignes-body">
                <tr class="ligne-row">
                    <td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required>
                        <option value="">— Produit —</option>
                        <?php foreach ($produits as $p): ?>
                        <option value="<?= $p['id'] ?>" data-stock="<?= $p['stock_actuel'] ?>" data-prix="<?= $p['prix_achat']??0 ?>">
                            <?= e($p['code'].' – '.$p['designation']) ?> | Stock : <?= fmtNum($p['stock_actuel'],0) ?>
                        </option>
                        <?php endforeach; ?>
                    </select></td>
                    <td><input type="number" name="quantite[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="1" required></td>
                    <td class="align-middle"><span class="badge bg-secondary td-stock">–</span></td>
                    <td><input type="number" name="valeur_unitaire[]" class="form-control form-control-sm" min="0" step="1" value="0" placeholder="Pour comptabilité"></td>
                    <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm"><i class="bi bi-trash3"></i></button></td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning text-white" onclick="return confirm('Confirmer la sortie stock ? Cette action est irréversible.')">
                <i class="bi bi-box-arrow-up-right"></i> Valider le bon de sortie
            </button>
            <a href="<?= url('bonsortie','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div></div>

<script>
const PRODUITS = <?= json_encode($produits) ?>;

function attachRow(row) {
    row.querySelector('.sel-produit')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const stock = parseFloat(opt.dataset.stock) || 0;
        const prix  = parseFloat(opt.dataset.prix)  || 0;
        row.querySelector('.td-stock').textContent = stock.toFixed(0) + ' unité(s)';
        row.querySelector('.td-stock').className   = 'badge bg-' + (stock <= 0 ? 'danger' : (stock < 10 ? 'warning' : 'success'));
        const valEl = row.querySelector('input[name="valeur_unitaire[]"]');
        if (valEl && parseFloat(valEl.value) === 0) valEl.value = Math.round(prix);
    });
    row.querySelector('.btn-rm')?.addEventListener('click', () => {
        if (document.querySelectorAll('.ligne-row').length > 1) row.remove();
    });
}

document.getElementById('btn-add').addEventListener('click', () => {
    const opts = PRODUITS.map(p =>
        `<option value="${p.id}" data-stock="${p.stock_actuel}" data-prix="${p.prix_achat||0}">${p.code} – ${p.designation} | Stock : ${parseFloat(p.stock_actuel).toFixed(0)}</option>`
    ).join('');
    const tr = document.createElement('tr'); tr.className = 'ligne-row';
    tr.innerHTML = `<td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required><option value="">— Produit —</option>${opts}</select></td><td><input type="number" name="quantite[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="1" required></td><td class="align-middle"><span class="badge bg-secondary td-stock">–</span></td><td><input type="number" name="valeur_unitaire[]" class="form-control form-control-sm" min="0" step="1" value="0"></td><td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm"><i class="bi bi-trash3"></i></button></td>`;
    document.getElementById('lignes-body').appendChild(tr);
    attachRow(tr);
});

document.querySelectorAll('.ligne-row').forEach(attachRow);
</script>
