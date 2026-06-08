<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2></div>
        <div class="print-doc-title"><h1>ÉTAT DES VENTES ANNUEL</h1><div class="doc-number">Année <?= $annee ?></div></div>
    </div>
    <?php
    $moisNoms=['','Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
    $parMois=[];
    foreach ($lignes as $l) { $m=(int)$l['mois']; if(!isset($parMois[$m])){$parMois[$m]=[];} $parMois[$m][]=$l; }
    ?>
    <table class="print-table">
        <thead><tr><th class="text-left">Mois</th><th class="text-left">Client</th><th class="text-right">Nb factures</th><th class="text-right">CA HT</th><th class="text-right">TTC</th><th class="text-right">Encaissé</th></tr></thead>
        <tbody>
        <?php foreach ($parMois as $mois => $rows): $totMois=array_sum(array_column($rows,'ca_ht')); ?>
        <tr style="background:#f0f0f0;font-weight:bold;"><td colspan="6"><?= $moisNoms[$mois] ?> – Total HT : <?= money($totMois) ?></td></tr>
        <?php foreach ($rows as $l): ?>
        <tr><td></td><td><?= e($l['client']) ?></td><td class="text-right"><?= $l['nb_factures'] ?></td><td class="text-right"><?= money($l['ca_ht']) ?></td><td class="text-right"><?= money($l['ca_ttc']) ?></td><td class="text-right"><?= money($l['encaisse']) ?></td></tr>
        <?php endforeach; endforeach; ?>
        </tbody>
        <tfoot><tr class="total-final"><td colspan="3" class="text-right">TOTAL ANNUEL HT</td><td class="text-right"><?= money($total) ?></td><td colspan="2"></td></tr></tfoot>
    </table>
    <div style="text-align:right;margin-top:12px;font-size:10px;color:#666;">Édité le <?= date('d/m/Y à H:i') ?></div>
</div>
