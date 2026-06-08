<!-- annuel.php -->
<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="etatachat">
        <input type="hidden" name="action" value="annuel">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label-sm">Année</label>
                <select name="annee" class="form-select form-select-sm">
                    <?php for ($y = date('Y'); $y >= date('Y')-5; $y--): ?>
                    <option value="<?= $y ?>" <?= $annee==$y?'selected':'' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-9 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-bar-chart"></i> Afficher</button>
                <a href="<?= url('etatachat','imprimerannuel',['annee'=>$annee]) ?>"
                   class="btn btn-outline-secondary btn-sm" target="_blank">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
            </div>
        </div>
    </form>
</div>

<?php if (!empty($lignes)): ?>
<?php
$moisNoms = ['','Janvier','Février','Mars','Avril','Mai','Juin',
             'Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
// Grouper par mois
$parMois = [];
foreach ($lignes as $l) {
    $m = (int)$l['mois'];
    if (!isset($parMois[$m])) $parMois[$m] = ['lignes'=>[],'total'=>0];
    $parMois[$m]['lignes'][] = $l;
    $parMois[$m]['total'] += $l['montant_ht'];
}
?>
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-bar-chart"></i> État des achats annuels – <?= $annee ?></h6>
        <span class="badge bg-primary"><?= money($total) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Mois</th>
                    <th>Fournisseur</th>
                    <th class="text-end">Nb réceptions</th>
                    <th class="text-end">Montant HT</th>
                    <th style="width:20%">Proportion</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($parMois as $mois => $data): ?>
            <tr class="table-light">
                <td colspan="5" class="fw-bold py-1">
                    <i class="bi bi-calendar-month"></i> <?= $moisNoms[$mois] ?> <?= $annee ?>
                    – <span class="text-primary"><?= money($data['total']) ?></span>
                </td>
            </tr>
            <?php foreach ($data['lignes'] as $l): ?>
            <?php $pct = $total > 0 ? ($l['montant_ht'] / $total * 100) : 0; ?>
            <tr>
                <td></td>
                <td><?= e($l['fournisseur']) ?></td>
                <td class="text-end"><?= $l['nb_receptions'] ?></td>
                <td class="text-end fw-semibold"><?= money($l['montant_ht']) ?></td>
                <td>
                    <div class="progress" style="height:14px;">
                        <div class="progress-bar bg-primary" style="width:<?= number_format($pct,1) ?>%">
                            <span class="small"><?= number_format($pct,1) ?>%</span>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="3" class="text-end">TOTAL ANNUEL HT</td>
                    <td class="text-end text-primary fs-6"><?= money($total) ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info"><i class="bi bi-info-circle"></i> Aucun achat enregistré pour l'année <?= $annee ?>.</div>
<?php endif; ?>
