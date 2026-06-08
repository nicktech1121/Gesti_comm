<div class="row g-4 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="kpi-card kpi-success">
            <div class="kpi-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= money($kpi['vente_jour']) ?></div>
                <div class="kpi-label">Ventes facturées aujourd'hui</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kpi-card kpi-primary">
            <div class="kpi-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= money($kpi['vente_mois']) ?></div>
                <div class="kpi-label">Ventes ce mois</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kpi-card kpi-warning">
            <div class="kpi-icon"><i class="bi bi-cash-register"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= money($kpi['comptant_jour']) ?></div>
                <div class="kpi-label">Caisse aujourd'hui</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kpi-card kpi-danger">
            <div class="kpi-icon"><i class="bi bi-receipt-cutoff"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= money($kpi['factures_en_attente']['total'] ?? 0) ?></div>
                <div class="kpi-label"><?= $kpi['factures_en_attente']['n'] ?? 0 ?> factures non réglées</div>
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card-section">
            <div class="section-header"><h6><i class="bi bi-lightning-charge-fill text-warning"></i> Actions rapides</h6></div>
            <div class="d-flex flex-wrap gap-2 p-3">
                <a href="<?= url('ventecomptant','creer') ?>" class="btn btn-success btn-sm">
                    <i class="bi bi-cash-register"></i> Vente comptant
                </a>
                <a href="<?= url('commandeclient','creer') ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Nouvelle commande
                </a>
                <a href="<?= url('bonlivraisonclient','creer') ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-truck"></i> Nouvelle livraison
                </a>
                <a href="<?= url('bonsortie','creer') ?>" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-box-arrow-up-right"></i> Bon de sortie
                </a>
                <a href="<?= url('etatvente','parjour') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-printer"></i> État du jour
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Dernières factures -->
    <div class="col-lg-7">
        <div class="card-section">
            <div class="section-header">
                <h6><i class="bi bi-receipt"></i> Dernières factures</h6>
                <a href="<?= url('factureclient','index') ?>" class="btn btn-outline-primary btn-sm">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-dark">
                        <tr><th>N°</th><th>Client</th><th class="text-end">Montant</th><th>Statut</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($dernieresVentes as $v): ?>
                    <tr>
                        <td><a href="<?= url('factureclient','detail',['id'=>'']) ?>" class="font-mono"><?= e($v['numero']) ?></a></td>
                        <td><?= e($v['client']) ?></td>
                        <td class="text-end fw-semibold"><?= money($v['montant_ttc']) ?></td>
                        <td><?= statutBadge($v['statut']) ?></td>
                        <td><?= fmtDate($v['date_facture']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($dernieresVentes)): ?>
                    <tr><td colspan="5" class="text-center py-3 text-muted">Aucune facture pour le moment.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Alertes stock -->
    <div class="col-lg-5">
        <?php if (!empty($alertesStock)): ?>
        <div class="card-section border-danger">
            <div class="section-header bg-danger bg-opacity-10">
                <h6 class="text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Alertes stock (<?= count($alertesStock) ?>)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Produit</th><th class="text-end">Stock</th><th>État</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($alertesStock, 0, 8) as $p): ?>
                    <tr>
                        <td><small><?= e($p['designation']) ?></small></td>
                        <td class="text-end"><small class="<?= $p['etat_stock']==='RUPTURE'?'text-danger fw-bold':'text-warning fw-semibold' ?>"><?= fmtNum($p['stock_actuel']) ?></small></td>
                        <td><span class="badge bg-<?= $p['etat_stock']==='RUPTURE'?'danger':'warning text-dark' ?>"><?= $p['etat_stock'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>Tous les stocks sont satisfaisants.</div>
        <?php endif; ?>
    </div>
</div>
