<?php $params = $parametres ?? []; ?>
<div style="display:grid; grid-template-columns:1fr 1fr; gap:24px;">

    <!-- INFOS PROFIL -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-user" style="color:var(--accent)"></i> &nbsp;Mon profil</div>
        </div>
        <div class="card-body">
            <div style="display:flex; align-items:center; gap:20px; margin-bottom:24px;">
                <div style="width:64px;height:64px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:1.4rem;">
                    <?= strtoupper(substr($utilisateur['prenom']??'U',0,1).substr($utilisateur['nom']??'',0,1)) ?>
                </div>
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:1.2rem;">
                        <?= htmlspecialchars(($utilisateur['prenom']??'').' '.($utilisateur['nom']??''), ENT_QUOTES) ?>
                    </div>
                    <div style="color:var(--text3);font-size:.82rem;margin-top:4px;">
                        <?= htmlspecialchars($utilisateur['email']??'', ENT_QUOTES) ?>
                    </div>
                </div>
            </div>

            <div style="display:grid; gap:14px;">
                <?php $infos = [
                    ['Login',  $utilisateur['login']??'',       'fa-at'],
                    ['Groupe', $_SESSION['user']['groupe_nom']??'', 'fa-layer-group'],
                    ['Tél.',   $utilisateur['telephone']??'—',  'fa-phone'],
                    ['Inscrit le', date('d/m/Y', strtotime($utilisateur['cree_le']??'now')), 'fa-calendar'],
                    ['Dernière connexion', $utilisateur['derniere_cnx'] ? date('d/m/Y H:i', strtotime($utilisateur['derniere_cnx'])) : 'Jamais', 'fa-clock'],
                ]; ?>
                <?php foreach ($infos as [$label, $val, $icon]): ?>
                <div style="display:flex; align-items:center; gap:12px; padding:10px; background:var(--bg); border-radius:8px;">
                    <i class="fas <?= $icon ?>" style="width:20px;text-align:center;color:var(--text3);"></i>
                    <div>
                        <div style="font-size:.7rem;color:var(--text3);text-transform:uppercase;letter-spacing:.8px;"><?= $label ?></div>
                        <div style="font-size:.88rem;color:var(--text);margin-top:2px;"><?= htmlspecialchars($val, ENT_QUOTES) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- PARAMÈTRES -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-cog" style="color:var(--warning)"></i> &nbsp;Paramètres de connexion</div>
        </div>
        <div class="card-body">
            <form method="POST" action="/module_d/public/profil/parametres">
                <input type="hidden" name="utilisateur_id" value="<?= $utilisateur['id'] ?>">

                <div class="form-grid" style="gap:16px; margin-bottom:20px;">
                    <div class="form-group">
                        <label class="form-label">Tentatives max avant blocage</label>
                        <input type="number" name="tentatives_max" class="form-control"
                               value="<?= $params['tentatives_max'] ?? 5 ?>" min="1" max="20">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Durée de session (minutes)</label>
                        <input type="number" name="duree_session" class="form-control"
                               value="<?= $params['duree_session'] ?? 30 ?>" min="5" max="480">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Thème interface</label>
                        <select name="theme_ui" class="form-control">
                            <option value="dark" <?= ($params['theme_ui']??'dark')==='dark'?'selected':'' ?>>Sombre (Dark)</option>
                            <option value="light" <?= ($params['theme_ui']??'')==='light'?'selected':'' ?>>Clair (Light)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Langue</label>
                        <select name="langue" class="form-control">
                            <option value="fr" <?= ($params['langue']??'fr')==='fr'?'selected':'' ?>>Français</option>
                            <option value="ar" <?= ($params['langue']??'')==='ar'?'selected':'' ?>>عربي</option>
                            <option value="en" <?= ($params['langue']??'')==='en'?'selected':'' ?>>English</option>
                        </select>
                    </div>
                </div>

                <hr class="divider">

                <h4 style="font-size:.82rem;color:var(--danger);margin-bottom:12px;font-family:'Syne',sans-serif;">
                    <i class="fas fa-key"></i> &nbsp;CHANGER LE MOT DE PASSE
                </h4>
                <div class="form-grid" style="gap:16px; margin-bottom:20px;">
                    <div class="form-group">
                        <label class="form-label">Ancien mot de passe</label>
                        <input type="password" name="ancien_mdp" class="form-control" placeholder="Mot de passe actuel">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="nouveau_mdp" class="form-control" placeholder="Nouveau (min. 6 caractères)">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Sauvegarder
                </button>
            </form>
        </div>
    </div>
</div>
