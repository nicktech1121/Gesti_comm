<div class="row justify-content-center">
<div class="col-xl-10">

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-file-earmark-plus"></i> <?= e($title) ?></h6>
        <a href="<?= url('boncommande', 'index') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="post" id="form-bc" class="p-4">
        <!-- En-tête -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label required">Fournisseur</label>
                <select name="fournisseur_id" class="form-select" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($fournisseurs as $f): ?>
                    <option value="<?= $f['id'] ?>"
                        <?= ($bc && $bc['fournisseur_id']==$f['id']) ? 'selected' : '' ?>>
                        <?= e($f['raison_sociale']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label required">Date de commande</label>
                <input type="date" name="date_commande" class="form-control" required
                       value="<?= e($bc['date_commande'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date de livraison prévue</label>
                <input type="date" name="date_livraison" class="form-control"
                       value="<?= e($bc['date_livraison'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="1"><?= e($bc['notes'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- Lignes de commande -->
        <div class="section-subheader mb-2">
            <h6><i class="bi bi-list-ul"></i> Lignes de commande</h6>
            <button type="button" class="btn btn-sm btn-outline-success" id="btn-add-ligne">
                <i class="bi bi-plus-lg"></i> Ajouter une ligne
            </button>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm align-middle" id="table-lignes">
                <thead class="table-dark">
                    <tr>
                        <th style="width:35%">Produit</th>
                        <th style="width:12%">Qté</th>
                        <th style="width:15%">Prix unitaire (HT)</th>
                        <th style="width:10%">TVA %</th>
                        <th style="width:13%">Montant HT</th>
                        <th style="width:13%">Montant TTC</th>
                        <th style="width:5%"></th>
                    </tr>
                </thead>
                <tbody id="lignes-body">
                <?php
                $lignesExistantes = $bc['lignes'] ?? [[]];
                foreach ($lignesExistantes as $idx => $ligne):
                ?>
                <tr class="ligne-row" data-idx="<?= $idx ?>">
                    <td>
                        <select name="produit_id[]" class="form-select form-select-sm sel-produit" required>
                            <option value="">— Produit —</option>
                            <?php foreach ($produits as $p): ?>
                            <option value="<?= $p['id'] ?>"
                                data-prix="<?= $p['prix_achat'] ?>"
                                data-tva="<?= $p['tva_taux'] ?>"
                                <?= (isset($ligne['produit_id']) && $ligne['produit_id']==$p['id']) ? 'selected' : '' ?>>
                                <?= e($p['code'] . ' – ' . $p['designation']) ?> (<?= e($p['unite'] ?? '') ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="quantite_cmd[]" class="form-control form-control-sm inp-qte"
                               min="0.001" step="0.001" value="<?= $ligne['quantite_cmd'] ?? 1 ?>" required>
                    </td>
                    <td>
                        <input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix"
                               min="0" step="1" value="<?= $ligne['prix_unitaire'] ?? 0 ?>" required>
                    </td>
                    <td>
                        <input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva"
                               min="0" max="100" step="0.01" value="<?= $ligne['tva_taux'] ?? 0 ?>">
                    </td>
                    <td class="text-end font-mono td-ht">0 F</td>
                    <td class="text-end font-mono td-ttc">0 F</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-rm-ligne">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="4" class="text-end">TOTAL</td>
                        <td class="text-end font-mono" id="total-ht">0 F</td>
                        <td class="text-end font-mono" id="total-ttc">0 F</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Enregistrer en brouillon
            </button>
            <a href="<?= url('boncommande', 'index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>

</div>
</div>

<script>
// Template ligne vide
const PRODUITS = <?= json_encode($produits) ?>;
let idx = <?= count($lignesExistantes ?? [[]]) ?>;

function updateTotaux() {
    let totalHt = 0, totalTtc = 0;
    document.querySelectorAll('.ligne-row').forEach(row => {
        const qte  = parseFloat(row.querySelector('.inp-qte').value)  || 0;
        const prix = parseFloat(row.querySelector('.inp-prix').value) || 0;
        const tva  = parseFloat(row.querySelector('.inp-tva').value)  || 0;
        const ht   = qte * prix;
        const ttc  = ht * (1 + tva / 100);
        row.querySelector('.td-ht').textContent  = ht.toLocaleString('fr-FR', {maximumFractionDigits:0}) + ' F';
        row.querySelector('.td-ttc').textContent = ttc.toLocaleString('fr-FR', {maximumFractionDigits:0}) + ' F';
        totalHt  += ht;
        totalTtc += ttc;
    });
    document.getElementById('total-ht').textContent  = totalHt.toLocaleString('fr-FR', {maximumFractionDigits:0})  + ' F';
    document.getElementById('total-ttc').textContent = totalTtc.toLocaleString('fr-FR', {maximumFractionDigits:0}) + ' F';
}

function addLigne() {
    const tbody = document.getElementById('lignes-body');
    const opts  = PRODUITS.map(p =>
        `<option value="${p.id}" data-prix="${p.prix_achat}" data-tva="${p.tva_taux}">${p.code} – ${p.designation}</option>`
    ).join('');
    const tr = document.createElement('tr');
    tr.className = 'ligne-row';
    tr.dataset.idx = idx++;
    tr.innerHTML = `
        <td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required>
            <option value="">— Produit —</option>${opts}</select></td>
        <td><input type="number" name="quantite_cmd[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="1" required></td>
        <td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix" min="0" step="1" value="0" required></td>
        <td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva" min="0" max="100" step="0.01" value="0"></td>
        <td class="text-end font-mono td-ht">0 F</td>
        <td class="text-end font-mono td-ttc">0 F</td>
        <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm-ligne"><i class="bi bi-trash3"></i></button></td>`;
    tbody.appendChild(tr);
    attachListeners(tr);
}

function attachListeners(row) {
    row.querySelector('.sel-produit')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        row.querySelector('.inp-prix').value = opt.dataset.prix || 0;
        row.querySelector('.inp-tva').value  = opt.dataset.tva  || 0;
        updateTotaux();
    });
    row.querySelectorAll('.inp-qte,.inp-prix,.inp-tva').forEach(i => i.addEventListener('input', updateTotaux));
    row.querySelector('.btn-rm-ligne')?.addEventListener('click', function() {
        if (document.querySelectorAll('.ligne-row').length > 1) { row.remove(); updateTotaux(); }
    });
}

document.querySelectorAll('.ligne-row').forEach(attachListeners);
document.getElementById('btn-add-ligne').addEventListener('click', addLigne);
updateTotaux();
</script>
