<div class="row g-4">
<div class="col-lg-7">
    <!-- Fiche produit -->
    <div class="card-section mb-3">
        <div class="section-header">
            <h6><i class="bi bi-box-seam"></i> <?= e($produit['code']) ?> – <?= e($produit['designation']) ?></h6>
            <div class="d-flex gap-2">
                <span class="badge bg-<?= $produit['type_produit']==='STANDARD'?'primary':($produit['type_produit']==='DON'?'info':'warning text-dark') ?>"><?= $produit['type_produit'] ?></span>
                <?= $produit['est_actif'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>' ?>
                <a href="<?= url('produit','modifier',['id'=>$produit['id']]) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Modifier</a>
                <a href="<?= url('produit','creer',['pere_id'=>$produit['id']]) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-diagram-2"></i> Ajouter fils</a>
            </div>
        </div>
        <div class="p-3">
            <div class="row g-3">
                <div class="col-md-6"><table class="table table-sm mb-0">
                    <tr><th class="text-muted fw-normal">Famille</th><td><?= e($produit['famille']) ?></td></tr>
                    <tr><th class="text-muted fw-normal">Unité</th><td><?= e($produit['unite']??'–') ?></td></tr>
                    <tr><th class="text-muted fw-normal">Prix achat</th><td><?= money($produit['prix_achat']) ?></td></tr>
                    <tr><th class="text-muted fw-normal">Prix vente</th><td><?= money($produit['prix_vente']) ?></td></tr>
                    <tr><th class="text-muted fw-normal">TVA</th><td><?= $produit['tva_taux'] ?>%</td></tr>
                </table></div>
                <div class="col-md-6">
                    <div class="p-3 rounded border text-center <?= $produit['etat_stock']==='OK'?'border-success bg-success bg-opacity-10':($produit['etat_stock']==='CRITIQUE'?'border-warning bg-warning bg-opacity-10':'border-danger bg-danger bg-opacity-10') ?>">
                        <div class="fs-1 fw-bold <?= $produit['etat_stock']==='OK'?'text-success':($produit['etat_stock']==='CRITIQUE'?'text-warning':'text-danger') ?>"><?= fmtNum($produit['stock_actuel'],0) ?></div>
                        <div class="text-muted">Stock actuel</div>
                        <div class="mt-1"><span class="badge bg-<?= $produit['etat_stock']==='OK'?'success':($produit['etat_stock']==='CRITIQUE'?'warning text-dark':'danger') ?>"><?= $produit['etat_stock'] ?></span></div>
                        <small class="text-muted">Min : <?= fmtNum($produit['stock_min'],0) ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits fils -->
    <?php if (!empty($produit['produits_fils'])): ?>
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-diagram-3"></i> Produits fils (<?= count($produit['produits_fils']) ?>)</h6></div>
        <div class="table-responsive"><table class="table table-sm mb-0">
            <thead class="table-secondary"><tr><th>Code</th><th>Désignation</th><th class="text-end">Stock</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($produit['produits_fils'] as $f): ?>
            <tr>
                <td class="font-mono"><?= e($f['code']) ?></td>
                <td><?= e($f['designation']) ?></td>
                <td class="text-end"><?= fmtNum($f['stock_actuel'],0) ?> <?= e($f['unite']??'') ?></td>
                <td><a href="<?= url('produit','detail',['id'=>$f['id']]) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i></a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
    <?php endif; ?>
</div>

<div class="col-lg-5">
    <!-- Fractionnement -->
    <?php if ($produit['type_produit'] === 'FRACTIONNE'): ?>
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-scissors"></i> Règles de fractionnement</h6></div>
        <div class="p-3">
            <?php if (!empty($produit['regles_fractionnement'])): ?>
            <table class="table table-sm table-bordered mb-3">
                <thead class="table-secondary"><tr><th>Produit fils</th><th class="text-end">1 père =</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($produit['regles_fractionnement'] as $r): ?>
                <tr>
                    <td><?= e($r['fils_code']) ?> – <?= e($r['fils_nom']) ?></td>
                    <td class="text-end fw-semibold"><?= fmtNum($r['quantite_fils']) ?> <?= e($r['fils_unite']??'') ?></td>
                    <td><a href="<?= url('produit','supprimerRegle',['regle_id'=>$r['id'],'pere_id'=>$produit['id']]) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Supprimer cette règle ?')"><i class="bi bi-trash3"></i></a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <!-- Formulaire fractionnement -->
            <div class="border rounded p-3 bg-light mb-3">
                <h6 class="mb-2"><i class="bi bi-scissors"></i> Effectuer un fractionnement</h6>
                <form method="post" action="<?= url('produit','fractionner',['id'=>$produit['id']]) ?>">
                    <div class="row g-2 align-items-end">
                        <div class="col-7">
                            <label class="form-label-sm required">Qté père à fractionner</label>
                            <input type="number" name="quantite_pere" class="form-control form-control-sm" min="0.001" step="0.001" value="1" required>
                            <small class="text-muted">Stock disponible : <?= fmtNum($produit['stock_actuel'],0) ?></small>
                        </div>
                        <div class="col-5">
                            <button type="submit" class="btn btn-warning btn-sm w-100" onclick="return confirm('Fractionner ?')">
                                <i class="bi bi-scissors"></i> Fractionner
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <?php else: ?>
            <div class="alert alert-info py-2"><small>Aucune règle définie. Ajoutez une règle ci-dessous.</small></div>
            <?php endif; ?>

            <!-- Ajouter règle -->
            <form method="post" action="<?= url('produit','ajouterRegle') ?>" class="border rounded p-3">
                <input type="hidden" name="pere_id" value="<?= $produit['id'] ?>">
                <h6 class="mb-2">Ajouter une règle</h6>
                <div class="mb-2">
                    <label class="form-label-sm required">Produit fils</label>
                    <select name="fils_id" class="form-select form-select-sm" required>
                        <option value="">— Choisir —</option>
                        <?php foreach ($fils_disponibles as $f): ?>
                        <option value="<?= $f['id'] ?>"><?= e($f['code'].' – '.$f['designation']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label-sm required">Quantité fils par unité père</label>
                    <input type="number" name="quantite_fils" class="form-control form-control-sm" min="0.001" step="0.001" value="1" required>
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-plus"></i> Ajouter</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Infos complémentaires -->
    <div class="card-section">
        <div class="section-header"><h6><i class="bi bi-info-circle"></i> Informations</h6></div>
        <div class="p-3">
            <table class="table table-sm mb-0">
                <tr><th class="text-muted fw-normal">Père</th><td><?= $produit['produit_pere_nom'] ? e($produit['produit_pere_nom']) : '– (produit racine)' ?></td></tr>
                <tr><th class="text-muted fw-normal">Périssable</th><td><?= $produit['est_perissable'] ? '<span class="badge bg-warning text-dark">Oui</span>' : 'Non' ?></td></tr>
                <tr><th class="text-muted fw-normal">Créé le</th><td><?= fmtDate($produit['cree_le']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Modifié le</th><td><?= fmtDate($produit['modifie_le']) ?></td></tr>
            </table>
        </div>
    </div>
</div>
</div>
