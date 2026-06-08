<?php $isEdit = !empty($groupe); ?>
<div style="margin-bottom:24px;">
    <a href="/module_d/public/groupes" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Retour aux groupes
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <?= $isEdit ? '<i class="fas fa-edit" style="color:var(--accent)"></i> &nbsp;Modifier le groupe' : '<i class="fas fa-plus-circle" style="color:var(--accent3)"></i> &nbsp;Nouveau groupe' ?>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="/module_d/public/groupes/<?= $isEdit ? 'editer' : 'creer' ?>">
            <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $groupe['id'] ?>">
            <?php endif; ?>

            <div class="form-grid cols-2" style="margin-bottom:24px;">
                <div class="form-group">
                    <label class="form-label" for="nom">Nom du groupe <span class="req">*</span></label>
                    <input type="text" id="nom" name="nom" class="form-control"
                           value="<?= htmlspecialchars($groupe['nom'] ?? '', ENT_QUOTES) ?>"
                           placeholder="Ex : Gestionnaire commercial" required
                           <?= ($groupe['id'] ?? 0) == 1 ? 'readonly' : '' ?>>
                    <?php if (($groupe['id'] ?? 0) == 1): ?>
                    <small style="color:var(--text3);">Le groupe Administrateur ne peut pas être renommé.</small>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <input type="text" id="description" name="description" class="form-control"
                           value="<?= htmlspecialchars($groupe['description'] ?? '', ENT_QUOTES) ?>"
                           placeholder="Description du groupe">
                </div>
            </div>

            <hr class="divider">

            <!-- DROITS -->
            <div style="margin-bottom:16px;">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                    <h3 style="font-family:'Syne',sans-serif; font-weight:700; font-size:.95rem;">
                        <i class="fas fa-shield-alt" style="color:var(--accent)"></i> &nbsp;Droits d'accès
                    </h3>
                    <div style="display:flex;gap:8px;">
                        <button type="button" onclick="toutCocher(true)" class="btn btn-ghost btn-sm">
                            <i class="fas fa-check-double"></i> Tout cocher
                        </button>
                        <button type="button" onclick="toutCocher(false)" class="btn btn-ghost btn-sm">
                            <i class="fas fa-times"></i> Tout décocher
                        </button>
                    </div>
                </div>

                <?php
                // Grouper droits par module
                $droitsParModule = [];
                foreach ($droits as $d) {
                    $droitsParModule[$d['module']][] = $d;
                }
                $moduleLabels = [
                    'APPROVISIONNEMENT' => ['icon' => 'fa-truck', 'color' => '#4f7cff'],
                    'VENTES'            => ['icon' => 'fa-shopping-cart', 'color' => '#00d4aa'],
                    'STRUCTURE'         => ['icon' => 'fa-database', 'color' => '#ffd166'],
                    'UTILISATEURS'      => ['icon' => 'fa-users', 'color' => '#7b5cf0'],
                    'AUDIT'             => ['icon' => 'fa-history', 'color' => '#ff4d6d'],
                ];
                ?>

                <?php foreach ($droitsParModule as $module => $mdroits): ?>
                <?php $ml = $moduleLabels[$module] ?? ['icon' => 'fa-circle', 'color' => '#9ba3b8']; ?>
                <div style="margin-bottom:20px;">
                    <div style="display:flex; align-items:center; gap:8px; padding:8px 0 10px; border-bottom:1px solid var(--border); margin-bottom:10px;">
                        <i class="fas <?= $ml['icon'] ?>" style="color:<?= $ml['color'] ?>; font-size:.85rem;"></i>
                        <span style="font-size:.72rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:<?= $ml['color'] ?>;"><?= $module ?></span>
                        <button type="button" onclick="cocherModule('<?= $module ?>', true)" class="btn btn-ghost btn-sm" style="margin-left:auto; padding:2px 8px; font-size:.68rem;">Tout</button>
                        <button type="button" onclick="cocherModule('<?= $module ?>', false)" class="btn btn-ghost btn-sm" style="padding:2px 8px; font-size:.68rem;">Aucun</button>
                    </div>
                    <div class="droits-grid" style="max-height:none;">
                        <?php foreach ($mdroits as $d): ?>
                        <div class="droit-item" data-module="<?= htmlspecialchars($module, ENT_QUOTES) ?>">
                            <input type="checkbox" name="droits[]" value="<?= $d['id'] ?>" id="droit_<?= $d['id'] ?>"
                                   <?= in_array($d['id'], $droitsIds) ? 'checked' : '' ?>
                                   <?= ($groupe['id'] ?? 0) == 1 ? 'checked disabled' : '' ?>>
                            <label for="droit_<?= $d['id'] ?>">
                                <div class="droit-code"><?= htmlspecialchars($d['code'], ENT_QUOTES) ?></div>
                                <div class="droit-desc"><?= htmlspecialchars($d['description'] ?? $d['action'], ENT_QUOTES) ?></div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <hr class="divider">

            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    <?= $isEdit ? 'Enregistrer les modifications' : 'Créer le groupe' ?>
                </button>
                <a href="/module_d/public/groupes" class="btn btn-ghost">Annuler</a>
            </div>
        </form>
    </div>
</div>

<script>
function toutCocher(etat) {
    document.querySelectorAll('.droit-item input[type=checkbox]:not([disabled])').forEach(cb => cb.checked = etat);
}
function cocherModule(module, etat) {
    document.querySelectorAll(`.droit-item[data-module="${module}"] input[type=checkbox]:not([disabled])`).forEach(cb => cb.checked = etat);
}
</script>
