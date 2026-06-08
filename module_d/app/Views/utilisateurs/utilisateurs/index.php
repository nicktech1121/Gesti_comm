<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
    <div>
        <h2 style="font-family:'Syne',sans-serif; font-weight:800; font-size:1.4rem;">Utilisateurs</h2>
        <p style="color:var(--text3); font-size:.84rem; margin-top:4px;">Gérez les comptes et leurs accès.</p>
    </div>
    <a href="/module_d/public/utilisateurs/creer" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Nouvel utilisateur
    </a>
</div>

<!-- FILTRES -->
<div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Rechercher par nom, login, groupe..."
           style="max-width:320px;" oninput="filtrerTable()">
    <select id="filterGroupe" class="form-control" style="max-width:200px;" onchange="filtrerTable()">
        <option value="">Tous les groupes</option>
        <?php
        $groupesListe = array_unique(array_column($utilisateurs, 'groupe_nom'));
        foreach ($groupesListe as $gn):
        ?>
        <option value="<?= htmlspecialchars($gn ?? '', ENT_QUOTES) ?>"><?= htmlspecialchars($gn ?? 'Sans groupe', ENT_QUOTES) ?></option>
        <?php endforeach; ?>
    </select>
    <select id="filterStatut" class="form-control" style="max-width:160px;" onchange="filtrerTable()">
        <option value="">Tous</option>
        <option value="actif">Actifs</option>
        <option value="inactif">Inactifs</option>
    </select>
</div>

<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-users" style="color:var(--accent)"></i> &nbsp;Liste des utilisateurs</div>
        <span class="badge badge-blue" id="countBadge"><?= count($utilisateurs) ?> utilisateur<?= count($utilisateurs) > 1 ? 's' : '' ?></span>
    </div>
    <div class="table-wrap">
        <?php if (empty($utilisateurs)): ?>
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <p>Aucun utilisateur trouvé.</p>
        </div>
        <?php else: ?>
        <table id="userTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Login</th>
                    <th>Groupe</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Dernière cnx</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                <?php $isSelf = ($u['id'] == ($_SESSION['user_id'] ?? 0)); ?>
                <tr data-nom="<?= htmlspecialchars(strtolower($u['nom'].' '.$u['prenom'].' '.$u['login']), ENT_QUOTES) ?>"
                    data-groupe="<?= htmlspecialchars($u['groupe_nom'] ?? '', ENT_QUOTES) ?>"
                    data-statut="<?= $u['est_actif'] ? 'actif' : 'inactif' ?>"
                    style="<?= $u['supprime_le'] ? 'opacity:.5;' : '' ?>">
                    <td style="color:var(--text3); font-size:.78rem;"><?= $u['id'] ?></td>
                    <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:700;font-size:.75rem;flex-shrink:0;">
                                <?= strtoupper(substr($u['prenom'],0,1).substr($u['nom'],0,1)) ?>
                            </div>
                            <div>
                                <strong><?= htmlspecialchars($u['prenom'].' '.$u['nom'], ENT_QUOTES) ?></strong>
                                <?php if ($isSelf): ?>
                                <span class="badge badge-purple" style="margin-left:6px; font-size:.65rem;">Vous</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td><code style="font-size:.82rem;color:var(--accent3);"><?= htmlspecialchars($u['login'], ENT_QUOTES) ?></code></td>
                    <td><span class="badge badge-purple"><?= htmlspecialchars($u['groupe_nom'] ?? '—', ENT_QUOTES) ?></span></td>
                    <td style="color:var(--text3); font-size:.82rem;"><?= htmlspecialchars($u['email'] ?? '—', ENT_QUOTES) ?></td>
                    <td>
                        <?php if ($u['supprime_le']): ?>
                            <span class="badge badge-gray"><i class="fas fa-trash"></i> Supprimé</span>
                        <?php elseif ($u['est_actif']): ?>
                            <span class="badge badge-green"><i class="fas fa-circle" style="font-size:.5rem;"></i> Actif</span>
                        <?php else: ?>
                            <span class="badge badge-red"><i class="fas fa-circle" style="font-size:.5rem;"></i> Inactif</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:var(--text3); font-size:.78rem;">
                        <?= $u['derniere_cnx'] ? date('d/m/Y H:i', strtotime($u['derniere_cnx'])) : 'Jamais' ?>
                    </td>
                    <td>
                        <?php if (!$u['supprime_le']): ?>
                        <div style="display:flex; gap:5px;">
                            <a href="/module_d/public/utilisateurs/editer?id=<?= $u['id'] ?>"
                               class="btn btn-ghost btn-sm" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if (!$isSelf): ?>
                            <form method="POST" action="/module_d/public/utilisateurs/toggle-actif" style="display:inline;" id="toggleForm<?= $u['id'] ?>">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button type="button" onclick="toggleActif(<?= $u['id'] ?>)"
                                    class="btn btn-sm <?= $u['est_actif'] ? '' : 'btn-success' ?>"
                                    style="<?= $u['est_actif'] ? 'background:rgba(255,209,102,.1);color:var(--warning);border:1px solid rgba(255,209,102,.2);' : '' ?>"
                                    title="<?= $u['est_actif'] ? 'Désactiver' : 'Activer' ?>">
                                    <i class="fas fa-<?= $u['est_actif'] ? 'ban' : 'check' ?>"></i>
                                </button>
                            </form>
                            <button onclick="confirmerSuppression(<?= $u['id'] ?>, '<?= htmlspecialchars($u['prenom'].' '.$u['nom'], ENT_QUOTES) ?>')"
                                    class="btn btn-sm" style="background:rgba(255,77,109,.1);color:var(--danger);border:1px solid rgba(255,77,109,.2);" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php endif; ?>
                            <a href="/module_d/public/utilisateurs/export-xml?id=<?= $u['id'] ?>"
                               class="btn btn-ghost btn-sm" title="Export XML">
                                <i class="fas fa-file-code"></i>
                            </a>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- CORBEILLE -->
<?php $corbeilleActifs = array_filter($corbeille ?? [], fn($c) => !$c['est_restaure']); ?>
<?php if (!empty($corbeilleActifs)): ?>
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-trash-restore" style="color:var(--warning)"></i> &nbsp;Corbeille — Utilisateurs supprimés</div>
        <span class="badge badge-gray"><?= count($corbeilleActifs) ?> élément<?= count($corbeilleActifs) > 1 ? 's' : '' ?></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Login</th><th>Supprimé le</th><th>XML</th><th>Restaurer</th></tr></thead>
            <tbody>
                <?php foreach ($corbeilleActifs as $c): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['objet_libelle'] ?? '#'.$c['objet_id'], ENT_QUOTES) ?></strong></td>
                    <td style="color:var(--text3); font-size:.8rem;"><?= date('d/m/Y H:i', strtotime($c['supprime_le'])) ?></td>
                    <td>
                        <button onclick="voirXml(<?= $c['id'] ?>)" class="btn btn-ghost btn-sm">
                            <i class="fas fa-code"></i>
                        </button>
                    </td>
                    <td>
                        <form method="POST" action="/module_d/public/utilisateurs/restaurer" style="display:inline;">
                            <input type="hidden" name="corbeille_id" value="<?= $c['id'] ?>">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-trash-restore"></i> Restaurer
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Modal suppression -->
<div class="modal-overlay" id="modalSuppr">
    <div class="modal">
        <div class="modal-title" style="color:var(--danger);">
            <i class="fas fa-exclamation-triangle"></i> Confirmer la suppression
        </div>
        <p style="color:var(--text2); margin-bottom:24px;">
            Supprimer l'utilisateur <strong id="nomUser" style="color:var(--text)"></strong> ?<br>
            <small style="color:var(--text3);">Il sera placé dans la corbeille.</small>
        </p>
        <form method="POST" action="/module_d/public/utilisateurs/supprimer">
            <input type="hidden" name="id" id="idUser">
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Supprimer</button>
                <button type="button" onclick="document.getElementById('modalSuppr').classList.remove('open')" class="btn btn-ghost">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal XML -->
<div class="modal-overlay" id="modalXml">
    <div class="modal" style="max-width:700px;">
        <div class="modal-title"><i class="fas fa-code" style="color:var(--accent3)"></i> Données XML</div>
        <pre id="xmlContent" style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:16px;font-size:.75rem;color:var(--accent3);overflow-x:auto;max-height:400px;"></pre>
        <button onclick="document.getElementById('modalXml').classList.remove('open')" class="btn btn-ghost" style="margin-top:16px;">Fermer</button>
    </div>
</div>

<script>
function confirmerSuppression(id, nom) {
    document.getElementById('idUser').value = id;
    document.getElementById('nomUser').textContent = nom;
    document.getElementById('modalSuppr').classList.add('open');
}

function toggleActif(id) {
    fetch('/module_d/public/utilisateurs/toggle-actif', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + id
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) location.reload();
        else alert(data.error || 'Erreur');
    });
}

function filtrerTable() {
    const search  = document.getElementById('searchInput').value.toLowerCase();
    const groupe  = document.getElementById('filterGroupe').value.toLowerCase();
    const statut  = document.getElementById('filterStatut').value;
    const rows    = document.querySelectorAll('#userTable tbody tr');
    let count = 0;
    rows.forEach(row => {
        const nom      = row.dataset.nom || '';
        const rowGroupe= row.dataset.groupe || '';
        const rowStatut= row.dataset.statut || '';
        const show = (!search || nom.includes(search))
                  && (!groupe || rowGroupe.toLowerCase() === groupe)
                  && (!statut || rowStatut === statut);
        row.style.display = show ? '' : 'none';
        if (show) count++;
    });
    document.getElementById('countBadge').textContent = count + ' utilisateur' + (count > 1 ? 's' : '');
}

const corbeilleData = <?= json_encode(array_values($corbeilleActifs), JSON_UNESCAPED_UNICODE) ?>;
function voirXml(id) {
    const item = corbeilleData.find(c => parseInt(c.id) === id);
    if (item) {
        document.getElementById('xmlContent').textContent = item.donnees_xml || '(vide)';
        document.getElementById('modalXml').classList.add('open');
    }
}
</script>
