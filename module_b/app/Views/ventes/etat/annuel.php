<div class="card-section mb-3">
    <form method="get" class="p-3">
        <input type="hidden" name="controller" value="etatvente"><input type="hidden" name="action" value="annuel">
        <div class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label-sm">Année</label>
                <select name="annee" class="form-select form-select-sm">
                    <?php for ($y=date('Y');$y>=date('Y')-5;$y--): ?><option value="<?= $y ?>" <?= $annee==$y?'selected':'' ?>><?= $y ?></option><?php endfor; ?>
                </select></div>
            <div class="col-md-9 d-flex gap-2">
                <button class="btn btn-primary btn-sm"><i class="bi bi-bar-chart"></i> Afficher</button>
                <a href="<?= url('etatvente','imprimerannuel',['annee'=>$annee]) ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
            </div>
        </div>
    </form>
</div>

<?php if (!empty($lignes)):
$moisNoms=['','Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
$parMois=[];
foreach ($lignes as $l) { $m=(int)$l['mois']; if(!isset($parMois[$m])){$parMois[$m]=[];} $parMois[$m][]=$l; }
?>
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-bar-chart"></i> État des ventes annuelles – <?= $annee ?></h6>
        <span class="badge bg-primary"><?= money($total) ?> HT</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-dark"><tr><th>Mois</th><th>Client</th><th class="text-end">Nb factures</th><th class="text-end">CA HT</th><th class="text-end">TVA</th><th class="text-end">CA TTC</th><th class="text-end">Encaissé</th><th style="width:15%">Progression</th></tr></thead>
            <tbody>
            <?php foreach ($parMois as $mois => $rows): $totMois=array_sum(array_column($rows,'ca_ht')); ?>
            <tr class="table-light fw-semibold">
                <td colspan="8" class="py-1"><i class="bi bi-calendar-month"></i> <?= $moisNoms[$mois] ?> – <span class="text-primary"><?= money($totMois) ?> HT</span></td>
            </tr>
            <?php foreach ($rows as $l): $pct=$total>0?($l['ca_ht']/$total*100):0; ?>
            <tr>
                <td></td>
                <td><?= e($l['client']) ?></td>
                <td class="text-end"><?= $l['nb_factures'] ?></td>
                <td class="text-end"><?= money($l['ca_ht']) ?></td>
                <td class="text-end"><?= money($l['tva']) ?></td>
                <td class="text-end fw-semibold"><?= money($l['ca_ttc']) ?></td>
                <td class="text-end text-success"><?= money($l['encaisse']) ?></td>
                <td><div class="progress" style="height:14px;"><div class="progress-bar bg-primary" style="width:<?= number_format($pct,1) ?>%"><span class="small"><?= number_format($pct,1) ?>%</span></div></div></td>
            </tr>
            <?php endforeach; endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr><td colspan="3" class="text-end">TOTAL ANNUEL</td><td class="text-end text-primary"><?= money($total) ?></td><td colspan="4"></td></tr>
            </tfoot>
        </table>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info"><i class="bi bi-info-circle"></i> Aucune vente pour l'année <?= $annee ?>.</div>
<?php endif; ?>
