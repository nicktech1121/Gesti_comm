<?php $isEdit = !empty($utilisateur); ?>
<div style="margin-bottom:24px;">
    <a href="/module_d/public/utilisateurs" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <?= $isEdit
                ? '<i class="fas fa-user-edit" style="color:var(--accent)"></i> &nbsp;Modifier l\'utilisateur'
                : '<i class="fas fa-user-plus" style="color:var(--accent3)"></i> &nbsp;Créer un utilisateur' ?>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="/module_d/public/utilisateurs/<?= $isEdit ? 'editer' : 'creer' ?>">
            <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $utilisateur['id'] ?>">
            <?php endif; ?>

            <h4 style="font-family:'Syne',sans-serif; font-size:.88rem; color:var(--accent3); margin-bottom:16px; letter-spacing:.5px;">
                <i class="fas fa-id-card"></i> &nbsp;INFORMATIONS PERSONNELLES
            </h4>

            <div class="form-grid cols-2" style="margin-bottom:20px;">
                <div class="form-group">
                    <label class="form-label" for="nom">Nom <span class="req">*</span></label>
                    <input type="text" id="nom" name="nom" class="form-control"
                           value="<?= htmlspecialchars($utilisateur['nom'] ?? '', ENT_QUOTES) ?>"
                           placeholder="Nom de famille" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="prenom">Prénom <span class="req">*</span></label>
                    <input type="text" id="prenom" name="prenom" class="form-control"
                           value="<?= htmlspecialchars($utilisateur['prenom'] ?? '', ENT_QUOTES) ?>"
                           placeholder="Prénom" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($utilisateur['email'] ?? '', ENT_QUOTES) ?>"
                           placeholder="adresse@exemple.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" class="form-control"
                           value="<?= htmlspecialchars($utilisateur['telephone'] ?? '', ENT_QUOTES) ?>"
                           placeholder="+213 000 000 000">
                </div>
            </div>

            <hr class="divider">

            <h4 style="font-family:'Syne',sans-serif; font-size:.88rem; color:var(--accent); margin-bottom:16px; letter-spacing:.5px;">
                <i class="fas fa-key"></i> &nbsp;IDENTIFIANTS & GROUPE
            </h4>

            <div class="form-grid cols-2" style="margin-bottom:20px;">
                <div class="form-group">
                    <label class="form-label" for="login">Login <span class="req">*</span></label>
                    <input type="text" id="login" name="login" class="form-control"
                           value="<?= htmlspecialchars($utilisateur['login'] ?? '', ENT_QUOTES) ?>"
                           placeholder="Identifiant de connexion" required
                           <?= $isEdit ? 'readonly style="opacity:.7;"' : '' ?>>
                    <?php if ($isEdit): ?>
                    <small style="color:var(--text3);">Le login ne peut pas être modifié.</small>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label class="form-label" for="groupe_id">Groupe <span class="req">*</span></label>
                    <select id="groupe_id" name="groupe_id" class="form-control" required>
                        <option value="">— Sélectionner un groupe —</option>
                        <?php foreach ($groupes as $g): ?>
                        <option value="<?= $g['id'] ?>"
                            <?= ($utilisateur['groupe_id'] ?? 0) == $g['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['nom'], ENT_QUOTES) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if (!$isEdit): ?>
                <div class="form-group">
                    <label class="form-label" for="mot_de_passe">Mot de passe <span class="req">*</span></label>
                    <div style="position:relative;">
                        <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control"
                               placeholder="Min. 6 caractères" required style="padding-right:42px;">
                        <button type="button" onclick="toggleMdp('mot_de_passe','eyeMdp')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text3);cursor:pointer;">
                            <i class="fas fa-eye" id="eyeMdp"></i>
                        </button>
                    </div>
                </div>
                <?php else: ?>
                <div class="form-group">
                    <label class="form-label" for="nouveau_mdp">Nouveau mot de passe</label>
                    <div style="position:relative;">
                        <input type="password" id="nouveau_mdp" name="nouveau_mdp" class="form-control"
                               placeholder="Laisser vide pour ne pas changer" style="padding-right:42px;">
                        <button type="button" onclick="toggleMdp('nouveau_mdp','eyeNouv')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text3);cursor:pointer;">
                            <i class="fas fa-eye" id="eyeNouv"></i>
                        </button>
                    </div>
                </div>
                <?php endif; ?>

                <div class="form-group" style="justify-content:flex-end; padding-top:20px;">
                    <label class="toggle">
                        <input type="checkbox" name="est_actif" value="1"
                               <?= ($utilisateur['est_actif'] ?? true) ? 'checked' : '' ?>>
                        <span class="toggle-track"></span>
                        <span class="toggle-label">Compte actif</span>
                    </label>
                </div>
            </div>

            <hr class="divider">

            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    <?= $isEdit ? 'Enregistrer' : 'Créer l\'utilisateur' ?>
                </button>
                <a href="/module_d/public/utilisateurs" class="btn btn-ghost">Annuler</a>
            </div>
        </form>
    </div>
</div>

<script>
function toggleMdp(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
