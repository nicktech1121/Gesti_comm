<div class="row g-4">
<div class="col-xl-8">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-cash-register"></i> <?= e($title) ?></h6>
        <a href="<?= url('ventecomptant','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Historique</a>
    </div>
    <form method="post" id="form-caisse" class="p-4">
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Client (optionnel)</label>
                <select name="client_id" class="form-select">
                    <option value="">— Client anonyme —</option>
                    <?php foreach ($clients as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= e($c['raison_sociale']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label required">Mode de paiement</label>
                <select name="mode_paiement" class="form-select" required id="mode-paiement">
                    <?php foreach (['ESPECES','CHEQUE','VIREMENT','TRAITE','AUTRE'] as $mp): ?>
                    <option value="<?= $mp ?>"><?= $mp ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Notes</label>
                <input type="text" name="notes" class="form-control" placeholder="Observation...">
            </div>
        </div>

        <!-- Lignes produits -->
        <div class="section-subheader mb-2">
            <h6><i class="bi bi-cart3"></i> Articles vendus</h6>
            <button type="button" class="btn btn-sm btn-outline-success" id="btn-add"><i class="bi bi-plus-lg"></i> Ajouter un article</button>
        </div>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" id="table-lignes">
                <thead class="table-dark">
                    <tr><th style="width:34%">Produit</th><th style="width:9%">Qté</th><th style="width:13%">Prix unit.</th><th style="width:8%">Remise%</th><th style="width:8%">TVA%</th><th style="width:13%">Montant HT</th><th style="width:11%">TTC</th><th style="width:4%"></th></tr>
                </thead>
                <tbody id="lignes-body">
                <tr class="ligne-row">
                    <td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required>
                        <option value="">— Article —</option>
                        <?php foreach ($produits as $p): ?>
                        <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix_vente'] ?>" data-tva="<?= $p['tva_taux'] ?>" data-stock="<?= $p['stock_actuel'] ?>">
                            <?= e($p['code'].' – '.$p['designation']) ?> (<?= fmtNum($p['stock_actuel'],0) ?>)
                        </option>
                        <?php endforeach; ?>
                    </select></td>
                    <td><input type="number" name="quantite[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="1" required></td>
                    <td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix" min="0" step="1" value="0" required></td>
                    <td><input type="number" name="remise_taux[]" class="form-control form-control-sm inp-remise" min="0" max="100" step="0.01" value="0"></td>
                    <td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva" min="0" max="100" step="0.01" value="0"></td>
                    <td class="text-end font-mono td-ht align-middle">0 F</td>
                    <td class="text-end font-mono td-ttc align-middle fw-semibold">0 F</td>
                    <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm"><i class="bi bi-trash3"></i></button></td>
                </tr>
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="5" class="text-end">TOTAL TTC</td>
                        <td colspan="2" class="text-end font-mono fs-6 text-primary" id="total-ttc">0 F</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Zone de caisse -->
        <div class="p-3 bg-light rounded border" id="zone-caisse">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Total à payer</label>
                    <div class="form-control bg-white text-primary fw-bold fs-5" id="display-total">0 F</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold required">Montant perçu (F)</label>
                    <input type="number" name="montant_percu" id="montant-percu" class="form-control fw-bold fs-5" min="0" step="1" value="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Monnaie à rendre</label>
                    <div class="form-control fw-bold fs-5 text-success" id="display-monnaie">0 F</div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-success btn-lg" id="btn-valider">
                <i class="bi bi-check2-circle"></i> Valider la vente
            </button>
            <a href="<?= url('ventecomptant','index') ?>" class="btn btn-outline-secondary btn-lg">Annuler</a>
        </div>
    </form>
</div>
</div>

<!-- Panel résumé caisse -->
<div class="col-xl-4">
    <div class="card-section">
        <div class="section-header"><h6><i class="bi bi-receipt"></i> Résumé caisse du jour</h6></div>
        <div class="p-3">
            <div class="kpi-card kpi-success mb-3">
                <div class="kpi-icon"><i class="bi bi-cash"></i></div>
                <div class="kpi-body">
                    <div class="kpi-value" id="kpi-caisse">–</div>
                    <div class="kpi-label">Encaissé aujourd'hui</div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
const PRODUITS = <?= json_encode($produits) ?>;

function updateTotal() {
    let tTtc = 0;
    document.querySelectorAll('.ligne-row').forEach(r => {
        const q = parseFloat(r.querySelector('.inp-qte').value)     || 0;
        const p = parseFloat(r.querySelector('.inp-prix').value)    || 0;
        const d = parseFloat(r.querySelector('.inp-remise').value)  || 0;
        const t = parseFloat(r.querySelector('.inp-tva').value)     || 0;
        const ht  = q * p * (1 - d/100);
        const ttc = ht * (1 + t/100);
        r.querySelector('.td-ht').textContent  = ht.toLocaleString('fr-FR',{maximumFractionDigits:0})  + ' F';
        r.querySelector('.td-ttc').textContent = ttc.toLocaleString('fr-FR',{maximumFractionDigits:0}) + ' F';
        tTtc += ttc;
    });
    const totalStr = tTtc.toLocaleString('fr-FR',{maximumFractionDigits:0}) + ' F';
    document.getElementById('total-ttc').textContent  = totalStr;
    document.getElementById('display-total').textContent = totalStr;

    // Pré-remplir montant perçu
    const percuInput = document.getElementById('montant-percu');
    if (!percuInput.dataset.edited) {
        percuInput.value = Math.ceil(tTtc);
    }
    updateMonnaie();
}

function updateMonnaie() {
    const ttc   = parseFloat(document.getElementById('montant-percu').value) || 0;
    const total = Array.from(document.querySelectorAll('.td-ttc')).reduce((sum, el) => {
        return sum + (parseFloat(el.textContent.replace(/\s/g,'').replace('F','')) || 0);
    }, 0);
    const monnaie = ttc - total;
    const el = document.getElementById('display-monnaie');
    el.textContent = monnaie.toLocaleString('fr-FR',{maximumFractionDigits:0}) + ' F';
    el.className = 'form-control fw-bold fs-5 ' + (monnaie < 0 ? 'text-danger' : 'text-success');
}

function addLigne() {
    const opts = PRODUITS.map(p =>
        `<option value="${p.id}" data-prix="${p.prix_vente}" data-tva="${p.tva_taux}" data-stock="${p.stock_actuel}">${p.code} – ${p.designation} (${parseFloat(p.stock_actuel).toFixed(0)})</option>`
    ).join('');
    const tr = document.createElement('tr');
    tr.className = 'ligne-row';
    tr.innerHTML = `
        <td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required><option value="">— Article —</option>${opts}</select></td>
        <td><input type="number" name="quantite[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="1" required></td>
        <td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix" min="0" step="1" value="0" required></td>
        <td><input type="number" name="remise_taux[]" class="form-control form-control-sm inp-remise" min="0" max="100" step="0.01" value="0"></td>
        <td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva" min="0" max="100" step="0.01" value="0"></td>
        <td class="text-end font-mono td-ht align-middle">0 F</td>
        <td class="text-end font-mono td-ttc align-middle fw-semibold">0 F</td>
        <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm"><i class="bi bi-trash3"></i></button></td>`;
    document.getElementById('lignes-body').appendChild(tr);
    attachRow(tr);
}

function attachRow(row) {
    row.querySelector('.sel-produit')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        row.querySelector('.inp-prix').value = opt.dataset.prix || 0;
        row.querySelector('.inp-tva').value  = opt.dataset.tva  || 0;
        updateTotal();
    });
    row.querySelectorAll('.inp-qte,.inp-prix,.inp-remise,.inp-tva').forEach(i => i.addEventListener('input', updateTotal));
    row.querySelector('.btn-rm')?.addEventListener('click', () => {
        if (document.querySelectorAll('.ligne-row').length > 1) { row.remove(); updateTotal(); }
    });
}

document.getElementById('btn-add').addEventListener('click', addLigne);
document.getElementById('montant-percu').addEventListener('input', function() {
    this.dataset.edited = '1';
    updateMonnaie();
});
document.querySelectorAll('.ligne-row').forEach(attachRow);
updateTotal();
</script>
