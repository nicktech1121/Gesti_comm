<div class="row justify-content-center"><div class="col-xl-10">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-truck"></i> <?= e($title) ?></h6>
        <a href="<?= url('bonlivraisonclient','index') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
    <?php if ($cc): ?>
    <div class="alert alert-info mx-4 mt-3 mb-0">
        <i class="bi bi-link-45deg"></i> Livraison liée à la commande <strong><?= e($cc['numero']) ?></strong> – <?= e($cc['client_nom']) ?>
    </div>
    <?php endif; ?>
    <form method="post" class="p-4">
        <?php if ($cc): ?><input type="hidden" name="commande_id" value="<?= $cc['id'] ?>"><input type="hidden" name="client_id" value="<?= $cc['client_id'] ?>"><?php endif; ?>
        <div class="row g-3 mb-4">
            <?php if (!$cc): ?>
            <div class="col-md-4">
                <label class="form-label required">Client</label>
                <select name="client_id" class="form-select" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($clients as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['raison_sociale']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
            <div class="col-md-4"><label class="form-label">Client</label><input type="text" class="form-control" value="<?= e($cc['client_nom']) ?>" readonly></div>
            <?php endif; ?>
            <div class="col-md-3"><label class="form-label required">Date de livraison</label><input type="date" name="date_livraison" class="form-control" required value="<?= date('Y-m-d') ?>"></div>
            <div class="col-md-5"><label class="form-label">Notes</label><input type="text" name="notes" class="form-control" placeholder="Observations..."></div>
        </div>
        <div class="section-subheader mb-2">
            <h6><i class="bi bi-list-ul"></i> Produits livrés</h6>
            <button type="button" class="btn btn-sm btn-outline-success" id="btn-add-ligne"><i class="bi bi-plus-lg"></i> Ajouter</button>
        </div>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" id="table-lignes">
                <thead class="table-dark">
                    <tr><th style="width:32%">Produit</th><th style="width:10%">Qté livrée</th><th style="width:12%">Prix unit.</th><th style="width:8%">TVA %</th><th style="width:8%">Remise %</th><th style="width:13%">Montant HT</th><th style="width:13%">Montant TTC</th><th style="width:4%"></th></tr>
                </thead>
                <tbody id="lignes-body">
                <?php $lignesEx = $cc ? $cc['lignes'] ?? [[]] : [[]]; foreach ($lignesEx as $l): ?>
                <tr class="ligne-row">
                    <td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required>
                        <option value="">— Produit —</option>
                        <?php foreach ($produits as $p): ?>
                        <option value="<?= $p['id'] ?>" data-prix="<?= $p['prix_vente'] ?>" data-tva="<?= $p['tva_taux'] ?>"
                            <?= (isset($l['produit_id'])&&$l['produit_id']==$p['id'])?'selected':'' ?>>
                            <?= e($p['code'].' – '.$p['designation']) ?> (<?= fmtNum($p['stock_actuel'],0) ?> en stock)
                        </option>
                        <?php endforeach; ?>
                    </select></td>
                    <td><input type="number" name="quantite_livree[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="<?= isset($l['quantite_cmd'])?($l['quantite_cmd']-$l['quantite_livree']):1 ?>" required></td>
                    <td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix" min="0" step="1" value="<?= $l['prix_unitaire']??0 ?>" required></td>
                    <td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva" min="0" max="100" step="0.01" value="<?= $l['tva_taux']??0 ?>"></td>
                    <td><input type="number" name="remise_taux[]" class="form-control form-control-sm inp-remise" min="0" max="100" step="0.01" value="<?= $l['remise_taux']??0 ?>"></td>
                    <td class="text-end font-mono td-ht">0 F</td>
                    <td class="text-end font-mono td-ttc">0 F</td>
                    <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm"><i class="bi bi-trash3"></i></button></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot><tr class="table-light fw-bold"><td colspan="5" class="text-end">TOTAL</td><td class="text-end font-mono" id="total-ht">0 F</td><td class="text-end font-mono" id="total-ttc">0 F</td><td></td></tr></tfoot>
            </table>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer la livraison</button>
            <a href="<?= url('bonlivraisonclient','index') ?>" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
</div></div>
<script>
const PRODUITS = <?= json_encode($produits) ?>;
function calc() {
    let tHt=0,tTtc=0;
    document.querySelectorAll('.ligne-row').forEach(r=>{
        const q=parseFloat(r.querySelector('.inp-qte').value)||0,
              p=parseFloat(r.querySelector('.inp-prix').value)||0,
              t=parseFloat(r.querySelector('.inp-tva').value)||0,
              d=parseFloat(r.querySelector('.inp-remise').value)||0;
        const ht=q*p*(1-d/100),ttc=ht*(1+t/100);
        r.querySelector('.td-ht').textContent=ht.toLocaleString('fr-FR',{maximumFractionDigits:0})+' F';
        r.querySelector('.td-ttc').textContent=ttc.toLocaleString('fr-FR',{maximumFractionDigits:0})+' F';
        tHt+=ht;tTtc+=ttc;
    });
    document.getElementById('total-ht').textContent=tHt.toLocaleString('fr-FR',{maximumFractionDigits:0})+' F';
    document.getElementById('total-ttc').textContent=tTtc.toLocaleString('fr-FR',{maximumFractionDigits:0})+' F';
}
function addLigne(){
    const opts=PRODUITS.map(p=>`<option value="${p.id}" data-prix="${p.prix_vente}" data-tva="${p.tva_taux}">${p.code} – ${p.designation} (${parseFloat(p.stock_actuel).toFixed(0)} stock)</option>`).join('');
    const tr=document.createElement('tr');tr.className='ligne-row';
    tr.innerHTML=`<td><select name="produit_id[]" class="form-select form-select-sm sel-produit" required><option value="">— Produit —</option>${opts}</select></td><td><input type="number" name="quantite_livree[]" class="form-control form-control-sm inp-qte" min="0.001" step="0.001" value="1" required></td><td><input type="number" name="prix_unitaire[]" class="form-control form-control-sm inp-prix" min="0" step="1" value="0" required></td><td><input type="number" name="tva_taux[]" class="form-control form-control-sm inp-tva" min="0" max="100" step="0.01" value="0"></td><td><input type="number" name="remise_taux[]" class="form-control form-control-sm inp-remise" min="0" max="100" step="0.01" value="0"></td><td class="text-end font-mono td-ht">0 F</td><td class="text-end font-mono td-ttc">0 F</td><td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-rm"><i class="bi bi-trash3"></i></button></td>`;
    document.getElementById('lignes-body').appendChild(tr);attach(tr);
}
function attach(r){
    r.querySelector('.sel-produit')?.addEventListener('change',function(){const o=this.options[this.selectedIndex];r.querySelector('.inp-prix').value=o.dataset.prix||0;r.querySelector('.inp-tva').value=o.dataset.tva||0;calc();});
    r.querySelectorAll('.inp-qte,.inp-prix,.inp-tva,.inp-remise').forEach(i=>i.addEventListener('input',calc));
    r.querySelector('.btn-rm')?.addEventListener('click',()=>{if(document.querySelectorAll('.ligne-row').length>1){r.remove();calc();}});
}
document.querySelectorAll('.ligne-row').forEach(attach);
document.getElementById('btn-add-ligne').addEventListener('click',addLigne);
calc();
</script>
