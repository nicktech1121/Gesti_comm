<div class="row justify-content-center">
<div class="col-xl-7">
<div class="card-section">
    <div class="section-header">
        <h6><i class="bi bi-gift"></i> <?= e($don['numero']) ?></h6>
        <a href="<?= url('entreedon','index') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
    <div class="p-4">
        <table class="table table-sm">
            <tr><th class="text-muted fw-normal" style="width:35%">Produit</th>
                <td><strong><?= e($don['designation']) ?></strong> <span class="font-mono text-muted">(<?= e($don['code_produit']) ?>)</span></td></tr>
            <tr><th class="text-muted fw-normal">Donateur</th><td><?= e($don['donateur'] ?? '–') ?></td></tr>
            <tr><th class="text-muted fw-normal">Date d'entrée</th><td><?= fmtDate($don['date_entree']) ?></td></tr>
            <tr><th class="text-muted fw-normal">Quantité</th><td><strong><?= fmtNum($don['quantite']) ?></strong> <?= e($don['unite']??'') ?></td></tr>
            <tr><th class="text-muted fw-normal">Valeur unitaire</th><td><?= money($don['valeur_unitaire']) ?></td></tr>
            <tr><th class="text-muted fw-normal">Valeur totale</th><td><strong><?= money($don['quantite'] * $don['valeur_unitaire']) ?></strong></td></tr>
            <tr><th class="text-muted fw-normal">N° Lot</th><td><?= e($don['lot'] ?? '–') ?></td></tr>
            <tr><th class="text-muted fw-normal">Expiration</th><td><?= fmtDate($don['date_expiration']) ?></td></tr>
            <tr><th class="text-muted fw-normal">Agent</th><td><?= e($don['agent']) ?></td></tr>
            <tr><th class="text-muted fw-normal">Créé le</th><td><?= fmtDate($don['cree_le']) ?></td></tr>
            <?php if ($don['notes']): ?>
            <tr><th class="text-muted fw-normal">Notes</th><td><?= e($don['notes']) ?></td></tr>
            <?php endif; ?>
        </table>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            Cette entrée a mis à jour le stock du produit de <strong><?= fmtNum($don['quantite']) ?></strong> unité(s).
        </div>
    </div>
</div>
</div>
</div>
