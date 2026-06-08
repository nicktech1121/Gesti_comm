<div class="row g-4 mb-4">
    <!-- KPI Cards -->
    <div class="col-xl-3 col-sm-6">
        <div class="kpi-card kpi-success">
            <div class="kpi-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= money($achatsJour) ?></div>
                <div class="kpi-label">Achats aujourd'hui</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kpi-card kpi-primary">
            <div class="kpi-icon"><i class="bi bi-graph-up"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= money($achatsMois) ?></div>
                <div class="kpi-label">Achats ce mois</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kpi-card kpi-warning">
            <div class="kpi-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= $bcEnAttente ?></div>
                <div class="kpi-label">Commandes en attente</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="kpi-card kpi-danger">
            <div class="kpi-icon"><i class="bi bi-receipt-cutoff"></i></div>
            <div class="kpi-body">
                <div class="kpi-value"><?= money($facturesNonReglees['total'] ?? 0) ?></div>
                <div class="kpi-label"><?= $facturesNonReglees['n'] ?? 0 ?> factures non réglées</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick actions -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card-section">
            <div class="section-header">
                <h6><i class="bi bi-lightning-charge-fill text-warning"></i> Actions rapides</h6>
            </div>
            <div class="d-flex flex-wrap gap-2 p-3">
                <a href="<?= url('boncommande', 'creer') ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Nouvelle commande
                </a>
                <a href="<?= url('bonreception', 'creer') ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-box-arrow-in-down"></i> Nouvelle réception
                </a>
                <a href="<?= url('entreedon', 'creer') ?>" class="btn btn-outline-info btn-sm">
                    <i class="bi bi-gift"></i> Saisir un don
                </a>
                <a href="<?= url('etatachat', 'parjour') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-printer"></i> État du jour
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Alertes stock -->
<?php if (!empty($alertesStock)): ?>
<div class="row">
    <div class="col-12">
        <div class="card-section border-danger">
            <div class="section-header bg-danger bg-opacity-10">
                <h6 class="text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Alertes stock (<?= count($alertesStock) ?>)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th>Famille</th>
                            <th class="text-end">Stock actuel</th>
                            <th class="text-end">Stock min</th>
                            <th>État</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($alertesStock as $p): ?>
                        <tr>
                            <td>
                                <span class="fw-semibold"><?= e($p['designation']) ?></span><br>
                                <small class="text-muted font-mono"><?= e($p['code']) ?></small>
                            </td>
                            <td><?= e($p['famille']) ?></td>
                            <td class="text-end <?= $p['etat_stock']==='RUPTURE' ? 'text-danger fw-bold' : 'text-warning fw-semibold' ?>">
                                <?= fmtNum($p['stock_actuel']) ?>
                            </td>
                            <td class="text-end"><?= fmtNum($p['stock_min']) ?></td>
                            <td>
                                <?php if ($p['etat_stock'] === 'RUPTURE'): ?>
                                    <span class="badge bg-danger">RUPTURE</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">CRITIQUE</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-success d-flex align-items-center">
    <i class="bi bi-check-circle-fill me-2"></i>
    Tous les stocks sont à des niveaux satisfaisants.
</div>
<?php endif; ?>
