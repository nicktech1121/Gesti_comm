<div class="row g-4 mb-4">
    <div class="col-xl-2 col-sm-4">
        <div class="kpi-card kpi-primary"><div class="kpi-icon"><i class="bi bi-folder2-open"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= $stats['nb_familles'] ?></div><div class="kpi-label">Familles</div></div></div>
    </div>
    <div class="col-xl-2 col-sm-4">
        <div class="kpi-card kpi-success"><div class="kpi-icon"><i class="bi bi-box-seam"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= $stats['nb_produits'] ?></div><div class="kpi-label">Produits actifs</div></div></div>
    </div>
    <div class="col-xl-2 col-sm-4">
        <div class="kpi-card kpi-warning"><div class="kpi-icon"><i class="bi bi-truck"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= $stats['nb_fournisseurs'] ?></div><div class="kpi-label">Fournisseurs</div></div></div>
    </div>
    <div class="col-xl-2 col-sm-4">
        <div class="kpi-card kpi-primary"><div class="kpi-icon"><i class="bi bi-people"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= $stats['nb_clients'] ?></div><div class="kpi-label">Clients</div></div></div>
    </div>
    <div class="col-xl-2 col-sm-4">
        <div class="kpi-card kpi-success"><div class="kpi-icon"><i class="bi bi-bank"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= $stats['nb_banques'] ?></div><div class="kpi-label">Banques</div></div></div>
    </div>
    <div class="col-xl-2 col-sm-4">
        <div class="kpi-card kpi-danger"><div class="kpi-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="kpi-body"><div class="kpi-value"><?= money($stats['valeur_stock']) ?></div><div class="kpi-label">Valeur stock</div></div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12"><div class="card-section">
        <div class="section-header"><h6><i class="bi bi-lightning-charge-fill text-warning"></i> Actions rapides</h6></div>
        <div class="d-flex flex-wrap gap-2 p-3">
            <a href="<?= url('familleproduit','creer') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus"></i> Nouvelle famille</a>
            <a href="<?= url('produit','creer') ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle"></i> Nouveau produit</a>
            <a href="<?= url('fournisseur','creer') ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-plus"></i> Nouveau fournisseur</a>
            <a href="<?= url('client','creer') ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-plus"></i> Nouveau client</a>
            <a href="<?= url('banque','creer') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-plus"></i> Nouvelle banque</a>
            <a href="<?= url('versement','creer') ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-cash-coin"></i> Versement en banque</a>
            <a href="<?= url('produit','stock') ?>" class="btn btn-sm btn-outline-danger ms-auto"><i class="bi bi-boxes"></i> État du stock</a>
        </div>
    </div></div>
</div>

<div class="row g-4">
    <!-- Alertes stock -->
    <div class="col-lg-6">
        <?php if (!empty($alertes)): ?>
        <div class="card-section border-danger">
            <div class="section-header bg-danger bg-opacity-10">
                <h6 class="text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Alertes stock (<?= count($alertes) ?>)</h6>
                <a href="<?= url('produit','stock') ?>" class="btn btn-outline-danger btn-sm">Voir tout</a>
            </div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead class="table-light"><tr><th>Produit</th><th class="text-end">Stock</th><th class="text-end">Min</th><th>État</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($alertes,0,8) as $p): ?>
                <tr>
                    <td><small class="fw-semibold"><?= e($p['designation']) ?></small><br><small class="text-muted font-mono"><?= e($p['code']) ?></small></td>
                    <td class="text-end <?= $p['etat_stock']==='RUPTURE'?'text-danger fw-bold':'text-warning fw-semibold' ?>"><small><?= fmtNum($p['stock_actuel'],0) ?></small></td>
                    <td class="text-end"><small><?= fmtNum($p['stock_min'],0) ?></small></td>
                    <td><span class="badge bg-<?= $p['etat_stock']==='RUPTURE'?'danger':'warning text-dark' ?>"><?= $p['etat_stock'] ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        </div>
        <?php else: ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>Tous les stocks sont satisfaisants.</div>
        <?php endif; ?>
    </div>
    <!-- Derniers produits -->
    <div class="col-lg-6">
        <div class="card-section">
            <div class="section-header"><h6><i class="bi bi-clock-history"></i> Derniers produits créés</h6></div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead class="table-dark"><tr><th>Code</th><th>Désignation</th><th>Famille</th><th class="text-end">Stock</th></tr></thead>
                <tbody>
                <?php foreach ($derniersProduits as $p): ?>
                <tr>
                    <td><span class="font-mono"><?= e($p['code']) ?></span></td>
                    <td><?= e($p['designation']) ?></td>
                    <td><small><?= e($p['famille']) ?></small></td>
                    <td class="text-end"><span class="badge bg-<?= $p['etat_stock']==='RUPTURE'?'danger':($p['etat_stock']==='CRITIQUE'?'warning text-dark':'success') ?>"><?= fmtNum($p['stock_actuel'],0) ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
