<div class="row g-4">
<div class="col-lg-8">
    <div class="card-section mb-3">
        <div class="section-header">
            <h6><i class="bi bi-receipt"></i> <?= e($facture['numero']) ?></h6>
            <div class="d-flex gap-2 align-items-center">
                <?= statutBadge($facture['statut']) ?>
                <a href="<?= url('facturefournisseur','imprimer',['id'=>$facture['id']]) ?>"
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
                        <th class="text-end">Qté</th>
                        <th class="text-end">Prix unit.</th>
                        <th class="text-end">TVA</th>
                        <th class="text-end">Montant HT</th>
                        <th class="text-end">Montant TTC</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($facture['lignes'] as $l): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= e($l['designation']) ?></div>
                        <small class="text-muted font-mono"><?= e($l['code_produit']) ?></small>
                    </td>
                    <td class="text-end"><?= fmtNum($l['quantite_recue']) ?></td>
                    <td class="text-end"><?= money($l['prix_unitaire']) ?></td>
                    <td class="text-end"><?= $l['tva_taux'] ?>%</td>
                    <td class="text-end"><?= money($l['montant_ht']) ?></td>
                    <td class="text-end"><?= money($l['montant_tva'] + $l['montant_ht']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr><td colspan="4" class="text-end">Montant HT</td><td class="text-end"><?= money($facture['montant_ht']) ?></td><td></td></tr>
                    <tr><td colspan="4" class="text-end">TVA</td><td class="text-end"><?= money($facture['montant_tva']) ?></td><td></td></tr>
                    <tr><td colspan="4" class="text-end">TOTAL TTC</td><td colspan="2" class="text-end text-primary fs-6"><?= money($facture['montant_ttc']) ?></td></tr>
                    <tr><td colspan="4" class="text-end text-success">Réglé</td><td colspan="2" class="text-end text-success"><?= money($facture['montant_regle']) ?></td></tr>
                    <tr><td colspan="4" class="text-end text-danger fw-bold">Restant dû</td><td colspan="2" class="text-end text-danger fw-bold"><?= money($facture['montant_restant']) ?></td></tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Règlements existants -->
    <?php if (!empty($facture['reglements'])): ?>
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-cash-coin"></i> Règlements effectués</h6></div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-secondary">
                    <tr><th>N° Reçu</th><th>Date</th><th>Mode</th><th>Banque</th><th>Référence</th><th class="text-end">Montant</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($facture['reglements'] as $r): ?>
                <tr>
                    <td class="font-mono"><?= e($r['numero']) ?></td>
                    <td><?= fmtDate($r['date_reglement']) ?></td>
                    <td><?= e($r['mode_paiement']) ?></td>
                    <td><?= e($r['banque_nom'] ?? '–') ?></td>
                    <td><?= e($r['reference'] ?? '–') ?></td>
                    <td class="text-end fw-semibold text-success"><?= money($r['montant']) ?></td>
                    <td>
                        <a href="<?= url('facturefournisseur','imprimerrecu',['reglement_id'=>$r['id']]) ?>"
                           class="btn btn-outline-secondary btn-sm" target="_blank" title="Reçu">
                            <i class="bi bi-printer"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Formulaire règlement -->
    <?php if (!in_array($facture['statut'], ['REGLE','ANNULE'])): ?>
    <div class="card-section">
        <div class="section-header"><h6><i class="bi bi-cash-coin"></i> Effectuer un règlement</h6></div>
        <form method="post" action="<?= url('facturefournisseur','regler',['id'=>$facture['id']]) ?>" class="p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label required">Date</label>
                    <input type="date" name="date_reglement" class="form-control" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Mode paiement</label>
                    <select name="mode_paiement" class="form-select" required>
                        <?php foreach (['ESPECES','CHEQUE','VIREMENT','TRAITE','AUTRE'] as $mp): ?>
                        <option value="<?= $mp ?>"><?= $mp ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Montant (F)</label>
                    <input type="number" name="montant" class="form-control" required
                           min="1" step="1" value="<?= (int)$facture['montant_restant'] ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Banque</label>
                    <select name="banque_id" class="form-select">
                        <option value="">– Espèces –</option>
                        <?php foreach ($banques as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= e($b['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Référence (n° chèque, virement…)</label>
                    <input type="text" name="reference" class="form-control" placeholder="Optionnel">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100"
                            onclick="return confirm('Confirmer ce règlement ?')">
                        <i class="bi bi-check2-circle"></i> Enregistrer le règlement
                    </button>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>

<div class="col-lg-4">
    <div class="card-section mb-3">
        <div class="section-header"><h6><i class="bi bi-building"></i> Fournisseur</h6></div>
        <div class="p-3">
            <div class="fw-bold"><?= e($facture['fournisseur_nom']) ?></div>
            <div class="text-muted small"><?= e($facture['fournisseur_adresse'] ?? '') ?></div>
            <?php if ($facture['fournisseur_nif']): ?>
            <div class="small text-muted">NIF: <?= e($facture['fournisseur_nif']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-section">
        <div class="section-header"><h6><i class="bi bi-info-circle"></i> Informations</h6></div>
        <div class="p-3">
            <table class="table table-sm mb-0">
                <tr><th class="text-muted fw-normal">Date facture</th><td><?= fmtDate($facture['date_facture']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Échéance</th><td class="<?= ($facture['statut']!=='REGLE'&&$facture['date_echeance']&&$facture['date_echeance']<date('Y-m-d'))?'text-danger fw-bold':'' ?>"><?= fmtDate($facture['date_echeance']) ?></td></tr>
                <tr><th class="text-muted fw-normal">BR lié</th><td class="font-mono"><?= e($facture['br_numero']) ?></td></tr>
                <tr><th class="text-muted fw-normal">Agent</th><td><?= e($facture['agent']) ?></td></tr>
            </table>
        </div>
    </div>
</div>
</div>
