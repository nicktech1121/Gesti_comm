<?php
$ruptures  = array_filter($produits, fn($p) => $p['etat_stock'] === 'RUPTURE');
$critiques = array_filter($produits, fn($p) => $p['etat_stock'] === 'CRITIQUE');
$ok        = array_filter($produits, fn($p) => $p['etat_stock'] === 'OK');
$valTotal  = array_sum(array_column($produits, 'valeur_stock'));
?>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="kpi-card kpi-danger"><div class="kpi-icon"><i class="bi bi-x-circle"></i></div>
        <div class="kpi-body"><div class="kpi-value"><?= count($ruptures) ?></div><div class="kpi-label">Ruptures de stock</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-warning"><div class="kpi-icon"><i class="bi bi-exclamation-triangle"></i></div>
        <div class="kpi-body"><div class="kpi-value"><?= count($critiques) ?></div><div class="kpi-label">Niveaux critiques</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-success"><div class="kpi-icon"><i class="bi bi-check-circle"></i></div>
        <div class="kpi-body"><div class="kpi-value"><?= count($ok) ?></div><div class="kpi-label">Stocks OK</div></div></div></div>
    <div class="col-md-3"><div class="kpi-card kpi-primary"><div class="kpi-icon"><i class="bi bi-cash-stack"></i></div>
        <div class="kpi-body"><div class="kpi-value"><?= money($valTotal) ?></div><div class="kpi-label">Valeur totale du stock</div></div></div></div>
</div>

<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-boxes"></i> Tableau de bord – État du stock</h6>
        <a href="<?= url('produit','imprimerliste') ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
    </div>
    <div class="table-responsive"><table class="table table-sm table-hover align-middle mb-0">
        <thead class="table-dark"><tr><th>Code</th><th>Désignation</th><th>Famille</th><th class="text-end">Stock</th><th class="text-end">Min</th><th class="text-end">Prix achat</th><th class="text-end">Valeur stock</th><th>État</th></tr></thead>
        <tbody>
        <?php
        // Afficher d'abord ruptures, puis critiques, puis OK
        $sorted = array_merge(
            array_values($ruptures),
            array_values($critiques),
            array_values($ok)
        );
        foreach ($sorted as $p):
        ?>
        <tr class="<?= $p['etat_stock']==='RUPTURE'?'table-danger':($p['etat_stock']==='CRITIQUE'?'table-warning':'') ?>">
            <td><a href="<?= url('produit','detail',['id'=>$p['id']]) ?>" class="font-mono fw-semibold"><?= e($p['code']) ?></a></td>
            <td><?= e($p['designation']) ?></td>
            <td><small><?= e($p['famille']) ?></small></td>
            <td class="text-end fw-bold <?= $p['etat_stock']==='RUPTURE'?'text-danger':($p['etat_stock']==='CRITIQUE'?'text-warning':'text-success') ?>"><?= fmtNum($p['stock_actuel'],0) ?></td>
            <td class="text-end text-muted"><?= fmtNum($p['stock_min'],0) ?></td>
            <td class="text-end"><?= money($p['prix_achat']) ?></td>
            <td class="text-end"><?= money($p['valeur_stock']) ?></td>
            <td><span class="badge bg-<?= $p['etat_stock']==='OK'?'success':($p['etat_stock']==='CRITIQUE'?'warning text-dark':'danger') ?>"><?= $p['etat_stock'] ?></span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light fw-bold">
            <tr><td colspan="6" class="text-end">VALEUR TOTALE DU STOCK</td><td class="text-end text-primary"><?= money($valTotal) ?></td><td></td></tr>
        </tfoot>
    </table></div>
</div>
