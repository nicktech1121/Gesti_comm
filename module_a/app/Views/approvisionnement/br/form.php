<div class="row justify-content-center">
<div class="col-xl-10">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-box-arrow-in-down"></i> <?= e($title) ?></h6>
        <a href="<?= url('bonreception','index') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <?php if ($bc): ?>
    <div class="alert alert-info mx-4 mt-3 mb-0">
        <i class="bi bi-link-45deg"></i>
        Réception liée au bon de commande <strong><?= e($bc['numero']) ?></strong>
        (<?= e($bc['fournisseur_nom']) ?>) – <?= money($bc['montant_ttc']) ?>
    </div>
    <?php endif; ?>

    <form method="post" class="p-4">
        <?php if ($bc): ?>
        <input type="hidden" name="bon_commande_id" value="<?= $bc['id'] ?>">
        <input type="hidden" name="fournisseur_id"  value="<?= $bc['fournisseur_id'] ?>">
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <?php if (!$bc): ?>
            <div class="col-md-4">
                <label class="form-label required">Fournisseur</label>
                <select name="fournisseur_id" class="form-select" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($fournisseurs as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= e($f['raison_sociale']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
            <div class="col-md-4">
                <label class="form-label">Fournisseur</label>
                <input type="text" class="form-control" value="<?= e($bc['fournisseur_nom']) ?>" readonly>
            </div>
            <?php endif; ?>
            <div class="col-md-3">
                <label class="form-label required">Date de réception</label>
                <input type="date" name="date_reception" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">Notes</label>
                <input type="text" name="notes" class="form-control" placeholder="Observations...">
            </div>
        </div>

        <div class="section-subheader mb-2">
            <h6><i class="bi bi-list-ul"></i> Produits reçus</h6>
            <button type="button" class="btn btn-sm btn-outline-success" id="btn-add-ligne">
                <i class="bi bi-plus-lg"></i> Ajouter une ligne
            </button>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" id="table-lignes">
                <thead class="table-dark">
                    <tr>
                        <th style="width:30%">Produit</th>
                        <th style="width:10%">Qté reçue</th>
                        <th style="width:14%">Prix unit. HT</th>
                        <th style="width:8%">TVA %</th>
                        <th style="width:10%">Lot</th>
                        <th style="width:12%">Date expiration</th>
                        <th style="width:11%">Montant HT</th>
                        <th style="width:5%"></th>
                    </tr>
                </thead>
                <tbody id="lignes-body">
                <?php
                // Préremplir depuis le BC si lié
                $lignesBc = $bc['lignes'] ?? [[]];
                foreach ($lignesBc as $idx => $ligne):
                ?>
                <tr class="ligne-row">
                    <td>
                        <select name="produit_id[]" class="form-select form-select-sm sel-produit" required>
                            <option value="">— Produit —</option>
                            <?php foreach ($produits as $p): ?>
                            <option value="<?= $p['id'] ?>"
                                data-prix="<?= $p['prix_achat'] ?>"
                                data-tva="<?= $p['tva_taux'] ?>"
                                <?= (isset($ligne['produit_id']) && $ligne['produit_id']==$p['id']) ? 'selected' : '' ?>>
                                <?= e($p['code'].' – '.$p['designation']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><input type="number" name="quantite_recue[]" class="form-control form-control-sm inp-qte"
                               min="0.001" step="0.001" value="<?= $ligne['quantite_cmd'] ?? 1 ?>" required></td>
                    <td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix"
                               min="0" step="1" value="<?= $ligne['prix_unitaire'] ?? 0 ?>" required></td>
                    <td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva"
                               min="0" max="100" step="0.01" value="<?= $ligne['tva_taux'] ?? 0 ?>"></td>
                    <td><input type="text" name="lot[]" class="form-control form-control-sm" placeholder="N° lot"></td>
                    <td><input type="date" name="date_expiration[]" class="form-control form-control-sm"></td>
                    <td class="text-end font-mono td-ht">0 F</td>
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
                        <td colspan="6" class="text-end">TOTAL HT</td>
                        <td class="text-end font-mono" id="total-ht">0 F</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Enregistrer la réception
            </button>
            <a href="<?= url('bonreception','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div>
</div>

<script>
const PRODUITS = <?= json_encode($produits) ?>;
let idx = <?= count($lignesBc ?? [[]]) ?>;

function calcTotaux() {
    let total = 0;
    document.querySelectorAll('.ligne-row').forEach(row => {
        const qte  = parseFloat(row.querySelector('.inp-qte').value)  || 0;
        const prix = parseFloat(row.querySelector('.inp-prix').value) || 0;
        const ht   = qte * prix;
        row.querySelector('.td-ht').textContent = ht.toLocaleString('fr-FR',{maximumFractionDigits:0}) + ' F';
        total += ht;
    });
    document.getElementById('total-ht').textContent = total.toLocaleString('fr-FR',{maximumFractionDigits:0}) + ' F';
}

function addLigne() {
    const opts = PRODUITS.map(p =>
        `<option value="${p.id}" data-prix="${p.prix_achat}" data-tva="${p.tva_taux}">${p.code} – ${p.designation}</option>`
    ).join('');
    const tbody = document.getElementById('lignes-body');
    const tr = document.createElement('tr');
    tr.className = 'ligne-row';
    tr.innerHTML = `
        <td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required>
            <option value="">— Produit —</option>${opts}</select></td>
        <td><input type="number" name="quantite_recue[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="1" required></td>
        <td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix" min="0" step="1" value="0" required></td>
        <td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva" min="0" max="100" step="0.01" value="0"></td>
        <td><input type="text" name="lot[]" class="form-control form-control-sm" placeholder="N° lot"></td>
        <td><input type="date" name="date_expiration[]" class="form-control form-control-sm"></td>
        <td class="text-end font-mono td-ht">0 F</td>
        <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm-ligne"><i class="bi bi-trash3"></i></button></td>`;
    tbody.appendChild(tr);
    attachListeners(tr);
}

function attachListeners(row) {
    row.querySelector('.sel-produit')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        row.querySelector('.inp-prix').value = opt.dataset.prix || 0;
        row.querySelector('.inp-tva').value  = opt.dataset.tva  || 0;
        calcTotaux();
    });
    row.querySelectorAll('.inp-qte,.inp-prix').forEach(i => i.addEventListener('input', calcTotaux));
    row.querySelector('.btn-rm-ligne')?.addEventListener('click', () => {
        if (document.querySelectorAll('.ligne-row').length > 1) { row.remove(); calcTotaux(); }
    });
}

document.querySelectorAll('.ligne-row').forEach(attachListeners);
document.getElementById('btn-add-ligne').addEventListener('click', addLigne);
calcTotaux();
</script>
