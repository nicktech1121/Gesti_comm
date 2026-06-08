<div class="row g-4">
<div class="col-lg-8">
    <div class="card-section">
        <div class="section-header">
            <h6><i class="bi bi-file-earmark-text"></i> <?= e($bc['numero']) ?></h6>
            <div class="d-flex gap-2 align-items-center">
                <?= statutBadge($bc['statut']) ?>
                <?php if ($bc['statut'] === 'BROUILLON'): ?>
                    <a href="<?= url('boncommande', 'modifier', ['id'=>$bc['id']]) ?>" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <a href="<?= url('boncommande', 'confirmer', ['id'=>$bc['id']]) ?>" class="btn btn-sm btn-success"
                       onclick="return confirm('Confirmer ce bon de commande ?')">
                        <i class="bi bi-check2-circle"></i> Confirmer
                    </a>
                <?php endif; ?>
                <a href="<?= url('boncommande', 'imprimer', ['id'=>$bc['id']]) ?>" class="btn btn-sm btn-outline-secondary" target="_blank">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
                <?php if (!in_array($bc['statut'], ['RECU_TOTAL','ANNULE'])): ?>
                <a href="<?= url('boncommande', 'annuler', ['id'=>$bc['id']]) ?>" class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Annuler ce bon de commande ?')">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Lignes -->
        <div class="p-0">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Produit</th>
                        <th class="text-end">Qté cmd</th>
                        <th class="text-end">Qté reçue</th>
                        <th class="text-end">Prix unit.</th>
                        <th class="text-end">TVA</th>
                        <th class="text-end">Montant HT</th>
                        <th class="text-end">Montant TTC</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($bc['lignes'] as $l): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= e($l['designation']) ?></div>
                        <small class="text-muted font-mono"><?= e($l['code_produit']) ?></small>
                    </td>
                    <td class="text-end"><?= fmtNum($l['quantite_cmd']) ?> <?= e($l['unite']??'') ?></td>
                    <td class="text-end"><?= fmtNum($l['quantite_recue']) ?></td>
                    <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                    <td class="text-end"><?= $l['tva_taux'] ?>%</td>
                    <td class="text-end"><?= money($l['montant_ht']) ?></td>
                    <td class="text-end fw-semibold"><?= money($l['montant_ttc']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr class="fw-bold">
                        <td colspan="5" class="text-end">Total HT</td>
                        <td class="text-end"><?= money($bc['montant_ht']) ?></td>
                        <td></td>
                    </tr>
                    <tr class="fw-bold">
                        <td colspan="5" class="text-end">TVA</td>
                        <td class="text-end"><?= money($bc['montant_tva']) ?></td>
                        <td></td>
                    </tr>
                    <tr class="fw-bold fs-6">
                        <td colspan="5" class="text-end">TOTAL TTC</td>
                        <td colspan="2" class="text-end text-primary"><?= money($bc['montant_ttc']) ?></td>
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
            <div class="fw-bold"><?= e($bc['fournisseur_nom']) ?></div>
            <div class="text-muted small"><?= e($bc['fournisseur_adresse'] ?? '') ?></div>
            <?php if ($bc['fournisseur_tel']): ?>
            <div><i class="bi bi-telephone"></i> <?= e($bc['fournisseur_tel']) ?></div>
            <?php endif; ?>
            <?php if ($bc['fournisseur_nif']): ?>
            <div class="small text-muted">NIF: <?= e($bc['fournisseur_nif']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-info-circle"></i> Informations</h6></div>
        <div class="p-3">
            <table class="table table-sm mb-0">
                <tr><th class="text-muted fw-normal">Date commande</th><td><?= fmtDate($bc['date_commande']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Livraison prévue</th><td><?= fmtDate($bc['date_livraison']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Agent</th><td><?= e($bc['agent']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Créé le</th><td><?= fmtDate($bc['cree_le']) ?></td></tr>
            </table>
            <?php if ($bc['notes']): ?>
            <div class="alert alert-light mt-2 mb-0 py-1">
                <small><?= e($bc['notes']) ?></small>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (in_array($bc['statut'], ['CONFIRME','RECU_PARTIEL'])): ?>
    <a href="<?= url('bonreception', 'creer', ['bc_id' => $bc['id']]) ?>" class="btn btn-success w-100">
        <i class="bi bi-box-arrow-in-down"></i> Réceptionner cette commande
    </a>
    <?php endif; ?>
</div>
</div>
