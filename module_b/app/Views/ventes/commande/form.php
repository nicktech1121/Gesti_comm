<div class="row justify-content-center">
<div class="col-xl-10">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-file-earmark-plus"></i> <?= e($title) ?></h6>
        <a href="<?= url('commandeclient','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <form method="post" class="p-4">
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label required">Client</label>
                <select name="client_id" class="form-select" required id="sel-client">
                    <option value="">— Choisir —</option>
                    <?php foreach ($clients as $c): ?>
                    <option value="<?= $c['id'] ?>"
                        data-remise="<?= $c['remise_taux'] ?? 0 ?>"
                        <?= ($cc && $cc['client_id']==$c['id'])?'selected':'' ?>>
                        <?= e($c['raison_sociale']) ?> <?= $c['remise_taux']>0 ? '('.$c['remise_taux'].'%)' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label required">Date commande</label>
                <input type="date" name="date_commande" class="form-control" required value="<?= e($cc['date_commande'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date livraison prévue</label>
                <input type="date" name="date_livraison" class="form-control" value="<?= e($cc['date_livraison'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="1"><?= e($cc['notes'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="section-subheader mb-2">
            <h6><i class="bi bi-list-ul"></i> Lignes de commande</h6>
            <button type="button" class="btn btn-sm btn-outline-success" id="btn-add-ligne"><i class="bi bi-plus-lg"></i> Ajouter</button>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" id="table-lignes">
                <thead class="table-dark">
                    <tr>
                        <th style="width:32%">Produit</th>
                        <th style="width:10%">Qté</th>
                        <th style="width:13%">Prix unit. (F)</th>
                        <th style="width:8%">TVA %</th>
                        <th style="width:8%">Remise %</th>
                        <th style="width:13%">Montant HT</th>
                        <th style="width:13%">Montant TTC</th>
                        <th style="width:3%"></th>
                    </tr>
                </thead>
                <tbody id="lignes-body">
                <?php $lignesEx = $cc['lignes'] ?? [[]]; foreach ($lignesEx as $idx => $l): ?>
                <tr class="ligne-row">
                    <td>
                        <select name="produit_id[]" class="form-select form-select-sm sel-produit" required>
                            <option value="">— Produit —</option>
                            <?php foreach ($produits as $p): ?>
                            <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix_vente'] ?>" data-tva="<?= $p['tva_taux'] ?>"
                                <?= (isset($l['produit_id'])&&$l['produit_id']==$p['id'])?'selected':'' ?>>
                                <?= e($p['code'].' – '.$p['designation']) ?> (<?= fmtNum($p['stock_actuel'],0) ?> dispo)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><input type="number" name="quantite_cmd[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="<?= $l['quantite_cmd']??1 ?>" required></td>
                    <td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix" min="0" step="1" value="<?= $l['prix_unitaire']??0 ?>" required></td>
                    <td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva" min="0" max="100" step="0.01" value="<?= $l['tva_taux']??0 ?>"></td>
                    <td><input type="number" name="remise_taux[]" class="form-control form-control-sm inp-remise" min="0" max="100" step="0.01" value="<?= $l['remise_taux']??0 ?>"></td>
                    <td class="text-end font-mono td-ht">0 F</td>
                    <td class="text-end font-mono td-ttc">0 F</td>
                    <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm"><i class="bi bi-trash3"></i></button></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="5" class="text-end">TOTAL</td>
                        <td class="text-end font-mono" id="total-ht">0 F</td>
                        <td class="text-end font-mono" id="total-ttc">0 F</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer</button>
            <a href="<?= url('commandeclient','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div>
</div>

<script>
const PRODUITS = <?= json_encode($produits) ?>;

function calcTotaux() {
    let tHt = 0, tTtc = 0;
    document.querySelectorAll('.ligne-row').forEach(row => {
        const qte    = parseFloat(row.querySelector('.inp-qte').value)    || 0;
        const prix   = parseFloat(row.querySelector('.inp-prix').value)   || 0;
        const tva    = parseFloat(row.querySelector('.inp-tva').value)    || 0;
        const remise = parseFloat(row.querySelector('.inp-remise').value) || 0;
        const ht     = qte * prix * (1 - remise / 100);
        const ttc    = ht * (1 + tva / 100);
        row.querySelector('.td-ht').textContent  = ht.toLocaleString('fr-FR',{maximumFractionDigits:0})  + ' F';
        row.querySelector('.td-ttc').textContent = ttc.toLocaleString('fr-FR',{maximumFractionDigits:0}) + ' F';
        tHt += ht; tTtc += ttc;
    });
    document.getElementById('total-ht').textContent  = tHt.toLocaleString('fr-FR',{maximumFractionDigits:0})  + ' F';
    document.getElementById('total-ttc').textContent = tTtc.toLocaleString('fr-FR',{maximumFractionDigits:0}) + ' F';
}

function addLigne() {
    const opts = PRODUITS.map(p =>
        `<option value="${p.id}" data-prix="${p.prix_vente}" data-tva="${p.tva_taux}">${p.code} – ${p.designation} (${parseFloat(p.stock_actuel).toFixed(0)} dispo)</option>`
    ).join('');
    const tbody = document.getElementById('lignes-body');
    const tr = document.createElement('tr');
    tr.className = 'ligne-row';
    tr.innerHTML = `
        <td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required><option value="">— Produit —</option>${opts}</select></td>
        <td><input type="number" name="quantite_cmd[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="1" required></td>
        <td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix" min="0" step="1" value="0" required></td>
        <td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva" min="0" max="100" step="0.01" value="0"></td>
        <td><input type="number" name="remise_taux[]" class="form-control form-control-sm inp-remise" min="0" max="100" step="0.01" value="0"></td>
        <td class="text-end font-mono td-ht">0 F</td>
        <td class="text-end font-mono td-ttc">0 F</td>
        <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm"><i class="bi bi-trash3"></i></button></td>`;
    tbody.appendChild(tr);
    attachRow(tr);
}

function attachRow(row) {
    row.querySelector('.sel-produit')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        row.querySelector('.inp-prix').value = opt.dataset.prix || 0;
        row.querySelector('.inp-tva').value  = opt.dataset.tva  || 0;
        calcTotaux();
    });
    row.querySelectorAll('.inp-qte,.inp-prix,.inp-tva,.inp-remise').forEach(i => i.addEventListener('input', calcTotaux));
    row.querySelector('.btn-rm')?.addEventListener('click', () => {
        if (document.querySelectorAll('.ligne-row').length > 1) { row.remove(); calcTotaux(); }
    });
}

// Remise automatique depuis client
document.getElementById('sel-client')?.addEventListener('change', function() {
    const remise = parseFloat(this.options[this.selectedIndex].dataset.remise) || 0;
    document.querySelectorAll('.inp-remise').forEach(inp => { inp.value = remise; });
    calcTotaux();
});

document.querySelectorAll('.ligne-row').forEach(attachRow);
document.getElementById('btn-add-ligne').addEventListener('click', addLigne);
calcTotaux();
</script>
