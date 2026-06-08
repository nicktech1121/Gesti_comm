<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2></div>
        <div class="print-doc-title">
            <h1>ÉTAT DES ACHATS ANNUEL</h1>
            <div class="doc-number">Année <?= $annee ?></div>
        </div>
    </div>
    <?php
    $moisNoms = ['','Janvier','Février','Mars','Avril','Mai','Juin',
                 'Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
    $parMois = [];
    foreach ($lignes as $l) {
        $m = (int)$l['mois'];
        if (!isset($parMois[$m])) $parMois[$m] = ['lignes'=>[],'total'=>0,'nb'=>0];
        $parMois[$m]['lignes'][] = $l;
        $parMois[$m]['total'] += $l['montant_ht'];
        $parMois[$m]['nb']    += $l['nb_receptions'];
    }
    ?>
    <table class="print-table">
        <thead>
            <tr>
                <th class="text-left">Mois</th>
                <th class="text-left">Fournisseur</th>
                <th class="text-right">Nb réceptions</th>
                <th class="text-right">Montant HT</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($parMois as $mois => $data): ?>
        <tr style="background:#f0f0f0;font-weight:bold;">
            <td colspan="4"><?= $moisNoms[$mois] ?> – Total : <?= money($data['total']) ?></td>
        </tr>
        <?php foreach ($data['lignes'] as $l): ?>
        <tr>
            <td></td>
            <td><?= e($l['fournisseur']) ?></td>
            <td class="text-right"><?= $l['nb_receptions'] ?></td>
            <td class="text-right"><?= money($l['montant_ht']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-final">
                <td colspan="3" class="text-right">TOTAL ANNUEL HT</td>
                <td class="text-right"><?= money($total) ?></td>
            </tr>
        </tfoot>
    </table>
    <div style="text-align:right;margin-top:12px;font-size:10px;color:#666;">
        Édité le <?= date('d/m/Y à H:i') ?>
    </div>
</div>
