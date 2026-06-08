<div class="row g-4">
<div class="col-lg-8">
    <div class="card-section">
        <div class="section-header">
            <h6><i class="bi bi-file-earmark-text"></i> <?= e($cc['numero']) ?></h6>
            <div class="d-flex gap-2 align-items-center">
                <?= statutBadge($cc['statut']) ?>
                <?php if ($cc['statut']==='BROUILLON'): ?>
                <a href="<?= url('commandeclient','confirmer',['id'=>$cc['id']]) ?>" class="btn btn-sm btn-success" onclick="return confirm('Confirmer cette commande ?')"><i class="bi bi-check2-circle"></i> Confirmer</a>
                <a href="<?= url('commandeclient','modifier',['id'=>$cc['id']]) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Modifier</a>
                <?php endif; ?>
                <?php if (!in_array($cc['statut'],['LIVRE_TOTAL','ANNULE'])): ?>
                <a href="<?= url('commandeclient','annuler',['id'=>$cc['id']]) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Annuler ?')"><i class="bi bi-x-circle"></i> Annuler</a>
                <?php endif; ?>
                <a href="<?= url('commandeclient','imprimer',['id'=>$cc['id']]) ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i> Imprimer</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-dark">
                    <tr><th>Produit</th><th class="text-end">Qté cmd</th><th class="text-end">Qté livrée</th><th class="text-end">Prix unit.</th><th class="text-end">Remise</th><th class="text-end">TVA</th><th class="text-end">Montant HT</th></tr>
                </thead>
                <tbody>
                <?php foreach ($cc['lignes'] as $l): ?>
                <tr>
                    <td><div class="fw-semibold"><?= e($l['designation']) ?></div><small class="text-muted font-mono"><?= e($l['code_produit']) ?></small></td>
                    <td class="text-end"><?= fmtNum($l['quantite_cmd']) ?> <?= e($l['unite']??'') ?></td>
                    <td class="text-end <?= $l['quantite_livree']>0?'text-success':'' ?>"><?= fmtNum($l['quantite_livree']) ?></td>
                    <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                    <td class="text-end"><?= $l['remise_taux'] ?>%</td>
                    <td class="text-end"><?= $l['tva_taux'] ?>%</td>
                    <td class="text-end fw-semibold"><?= money($l['montant_ht']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr><td colspan="6" class="text-end">Montant HT</td><td class="text-end"><?= money($cc['montant_ht']) ?></td></tr>
                    <tr><td colspan="6" class="text-end">TVA</td><td class="text-end"><?= money($cc['montant_tva']) ?></td></tr>
                    <tr><td colspan="6" class="text-end">Remise</td><td class="text-end text-danger">– <?= money($cc['montant_remise']) ?></td></tr>
                    <tr><td colspan="6" class="text-end fs-6">TOTAL TTC</td><td class="text-end text-primary fs-6"><?= money($cc['montant_ttc']) ?></td></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<div class="col-lg-4">
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-person"></i> Client</h6></div>
        <div class="p-3">
            <div class="fw-bold"><?= e($cc['client_nom']) ?></div>
            <div class="text-muted small"><?= e($cc['client_adresse']??'') ?></div>
            <?php if ($cc['client_tel']): ?><div><i class="bi bi-telephone"></i> <?= e($cc['client_tel']) ?></div><?php endif; ?>
        </div>
    </div>
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-info-circle"></i> Informations</h6></div>
        <div class="p-3">
            <table class="table table-sm mb-0">
                <tr><th class="text-muted fw-normal">Date commande</th><td><?= fmtDate($cc['date_commande']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Livraison prévue</th><td><?= fmtDate($cc['date_livraison']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Agent</th><td><?= e($cc['agent']) ?></td></tr>
            </table>
            <?php if ($cc['notes']): ?><div class="alert alert-light mt-2 mb-0 py-1"><small><?= e($cc['notes']) ?></small></div><?php endif; ?>
        </div>
    </div>
    <?php if (in_array($cc['statut'],['CONFIRME','LIVRE_PARTIEL'])): ?>
    <a href="<?= url('bonlivraisonclient','creer',['cc_id'=>$cc['id']]) ?>" class="btn btn-primary w-100 mb-2">
        <i class="bi bi-truck"></i> Créer un bon de livraison
    </a>
    <?php endif; ?>
</div>
</div>
