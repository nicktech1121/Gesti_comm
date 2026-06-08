<div class="row g-4">
<div class="col-lg-8">
    <div class="card-section">
        <div class="section-header">
            <h6><i class="bi bi-box-arrow-in-down"></i> <?= e($br['numero']) ?></h6>
            <div class="d-flex gap-2 align-items-center">
                <?= statutBadge($br['statut']) ?>
                <?php if ($br['statut'] === 'EN_COURS'): ?>
                <a href="<?= url('bonreception','valider',['id'=>$br['id']]) ?>"
                   class="btn btn-sm btn-success"
                   onclick="return confirm('Valider la réception et mettre le stock à jour ?')">
                    <i class="bi bi-check2-all"></i> Valider & Mettre à jour le stock
                </a>
                <?php endif; ?>
                <a href="<?= url('bonreception','imprimer',['id'=>$br['id']]) ?>"
                   class="btn btn-sm btn-outline-secondary" target="_blank">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Produit</th>
                        <th class="text-end">Qté reçue</th>
                        <th class="text-end">Prix unit.</th>
                        <th class="text-end">TVA</th>
                        <th>Lot</th>
                        <th>Expiration</th>
                        <th class="text-end">Montant HT</th>
                    </tr>
                </thead>
                <tbody>
                <?php $totalHt = 0; foreach ($br['lignes'] as $l): ?>
                <?php $ht = $l['quantite_recue'] * $l['prix_unitaire']; $totalHt += $ht; ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= e($l['designation']) ?></div>
                        <small class="text-muted font-mono"><?= e($l['code_produit']) ?></small>
                    </td>
                    <td class="text-end"><?= fmtNum($l['quantite_recue']) ?> <?= e($l['unite']??'') ?></td>
                    <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                    <td class="text-end"><?= $l['tva_taux'] ?>%</td>
                    <td><?= e($l['lot'] ?? '–') ?></td>
                    <td><?= fmtDate($l['date_expiration']) ?></td>
                    <td class="text-end fw-semibold"><?= money($ht) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="6" class="text-end">TOTAL HT</td>
                        <td class="text-end text-primary"><?= money($totalHt) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<div class="col-lg-4">
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-building"></i> Fournisseur</h6></div>
        <div class="p-3">
            <div class="fw-bold"><?= e($br['fournisseur_nom']) ?></div>
            <?php if ($br['fournisseur_tel']): ?>
            <div><i class="bi bi-telephone"></i> <?= e($br['fournisseur_tel']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-info-circle"></i> Informations</h6></div>
        <div class="p-3">
            <table class="table table-sm mb-0">
                <tr><th class="text-muted fw-normal">Date réception</th><td><?= fmtDate($br['date_reception']) ?></td></tr>
                <?php if ($br['bc_numero']): ?>
                <tr><th class="text-muted fw-normal">BC lié</th>
                    <td><a href="<?= url('boncommande','detail',['id'=>$br['bon_commande_id']]) ?>" class="font-mono">
                        <?= e($br['bc_numero']) ?>
                    </a></td>
                </tr>
                <?php endif; ?>
                <tr><th class="text-muted fw-normal">Agent</th><td><?= e($br['agent']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Créé le</th><td><?= fmtDate($br['cree_le']) ?></td></tr>
            </table>
            <?php if ($br['notes']): ?>
            <div class="alert alert-light mt-2 mb-0 py-1"><small><?= e($br['notes']) ?></small></div>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($br['statut'] === 'VALIDE'): ?>
    <a href="<?= url('facturefournisseur','creer',['br_id'=>$br['id']]) ?>"
       class="btn btn-primary w-100">
        <i class="bi bi-receipt"></i> Créer la facture fournisseur
    </a>
    <?php endif; ?>
</div>
</div>
