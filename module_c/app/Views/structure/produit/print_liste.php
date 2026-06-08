<div class="print-doc">
    <div class="print-header">
        <div class="print-company"><h2><?= e(APP_NAME) ?></h2><p>Module Structure</p></div>
        <div class="print-doc-title">
            <h1>LISTE DES PRODUITS</h1>
            <div class="doc-number"><?= $famille ? e($famille['libelle']) : 'Toutes familles' ?></div>
            <div class="doc-statut">Édité le <?= date('d/m/Y à H:i') ?></div>
        </div>
    </div>
    <table class="print-table">
        <thead>
            <tr>
                <th class="text-left">Code</th>
                <th class="text-left">Désignation</th>
                <th class="text-left">Famille</th>
                <th class="text-left">Unité</th>
                <th class="text-right">Prix achat</th>
                <th class="text-right">Prix vente</th>
                <th class="text-right">Stock</th>
                <th class="text-center">Alerte</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $curFam = null;

        // Détecter si on vient de v_produits_par_famille (colonnes: code_produit, code_famille)
        // ou de parFamille() (colonnes: code, stock_actuel...)
        // On normalise ici les deux cas
        foreach ($produits as $p):
            // Normalisation des colonnes selon la source
            $code       = $p['code_produit'] ?? $p['code']       ?? '–';
            $desig      = $p['designation']  ?? '–';
            $fam        = $p['famille']      ?? '–';
            $unite      = $p['unite']        ?? '–';
            $prixAchat  = $p['prix_achat']   ?? 0;
            $prixVente  = $p['prix_vente']   ?? 0;
            $stock      = $p['stock_actuel'] ?? 0;
            $alerte     = $p['alerte_stock'] ?? ($stock <= ($p['stock_min'] ?? 0));

            // Séparateur de famille (uniquement pour vue toutes familles)
            if (!$famille && $fam !== $curFam):
                $curFam = $fam;
        ?>
        <tr style="background:#e8e8e8;font-weight:bold;">
            <td colspan="8"><?= e($curFam) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td class="font-mono"><?= e($code) ?></td>
            <td><?= e($desig) ?></td>
            <td><?= e($fam) ?></td>
            <td><?= e($unite) ?></td>
            <td class="text-right"><?= money($prixAchat) ?></td>
            <td class="text-right"><?= money($prixVente) ?></td>
            <td class="text-right <?= $stock <= 0 ? 'text-danger' : '' ?>"><?= fmtNum($stock, 0) ?></td>
            <td class="text-center"><?= $alerte ? '⚠️' : '✅' ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-final">
                <td colspan="6" class="text-right">VALEUR TOTALE STOCK (prix achat)</td>
                <td colspan="2" class="text-right">
                    <?php
                    $valTot = array_sum(array_map(
                        fn($p) => ($p['stock_actuel'] ?? 0) * ($p['prix_achat'] ?? 0),
                        $produits
                    ));
                    echo money($valTot);
                    ?>
                </td>
            </tr>
        </tfoot>
    </table>
</div>
