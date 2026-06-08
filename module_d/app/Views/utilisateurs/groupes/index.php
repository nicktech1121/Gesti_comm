<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
    <div>
        <h2 style="font-family:'Syne',sans-serif; font-weight:800; font-size:1.4rem;">Groupes d'utilisateurs</h2>
        <p style="color:var(--text3); font-size:.84rem; margin-top:4px;">Gérez les groupes et leurs droits d'accès.</p>
    </div>
    <a href="/module_d/public/groupes/creer" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau groupe
    </a>
</div>

<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-layer-group" style="color:var(--accent)"></i> &nbsp;Groupes actifs</div>
        <span class="badge badge-blue"><?= count($groupes) ?> groupe<?= count($groupes) > 1 ? 's' : '' ?></span>
    </div>
    <div class="table-wrap">
        <?php if (empty($groupes)): ?>
        <div class="empty-state">
            <i class="fas fa-layer-group"></i>
            <p>Aucun groupe créé pour l'instant.</p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom du groupe</th>
                    <th>Description</th>
                    <th>Utilisateurs</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($groupes as $g): ?>
                <tr>
                    <td style="color:var(--text3); font-size:.78rem;"><?= $g['id'] ?></td>
                    <td><strong><?= htmlspecialchars($g['nom'], ENT_QUOTES) ?></strong></td>
                    <td style="color:var(--text3);"><?= htmlspecialchars($g['description'] ?? '—', ENT_QUOTES) ?></td>
                    <td>
                        <span class="badge badge-blue">
                            <i class="fas fa-user"></i> <?= $g['nb_utilisateurs'] ?? 0 ?>
                        </span>
                    </td>
                    <td style="color:var(--text3); font-size:.8rem;">
                        <?= date('d/m/Y', strtotime($g['cree_le'])) ?>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="/module_d/public/groupes/editer?id=<?= $g['id'] ?>"
                               class="btn btn-ghost btn-sm" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="confirmerSuppression(<?= $g['id'] ?>, '<?= htmlspecialchars($g['nom'], ENT_QUOTES) ?>')"
                                    class="btn btn-sm" style="background:rgba(255,77,109,.1);color:var(--danger);border:1px solid rgba(255,77,109,.2);" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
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
        <div class="card-title"><i class="fas fa-trash-restore" style="color:var(--warning)"></i> &nbsp;Corbeille — Groupes supprimés</div>
        <span class="badge badge-gray"><?= count($corbeilleActifs) ?> élément<?= count($corbeilleActifs) > 1 ? 's' : '' ?></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Groupe</th>
                    <th>Supprimé le</th>
                    <th>Données XML</th>
                    <th>Restaurer</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($corbeilleActifs as $c): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['objet_libelle'] ?? '#'.$c['objet_id'], ENT_QUOTES) ?></strong></td>
                    <td style="color:var(--text3); font-size:.8rem;">
                        <?= date('d/m/Y H:i', strtotime($c['supprime_le'])) ?>
                    </td>
                    <td>
                        <button onclick="voirXml(<?= $c['id'] ?>)" class="btn btn-ghost btn-sm">
                            <i class="fas fa-code"></i> XML
                        </button>
                    </td>
                    <td>
                        <form method="POST" action="/module_d/public/groupes/restaurer" style="display:inline;">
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
            Voulez-vous supprimer le groupe <strong id="nomGroupe" style="color:var(--text)"></strong> ?<br>
            <small style="color:var(--text3);">Il sera placé dans la corbeille et pourra être restauré.</small>
        </p>
        <form method="POST" action="/module_d/public/groupes/supprimer">
            <input type="hidden" name="id" id="idGroupe">
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
                <button type="button" onclick="document.getElementById('modalSuppr').classList.remove('open')"
                        class="btn btn-ghost">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal XML -->
<div class="modal-overlay" id="modalXml">
    <div class="modal" style="max-width:700px;">
        <div class="modal-title"><i class="fas fa-code" style="color:var(--accent3)"></i> Données XML</div>
        <pre id="xmlContent" style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:16px;font-size:.78rem;color:var(--accent3);overflow-x:auto;max-height:400px;"></pre>
        <button onclick="document.getElementById('modalXml').classList.remove('open')"
                class="btn btn-ghost" style="margin-top:16px;">Fermer</button>
    </div>
</div>

<script>
function confirmerSuppression(id, nom) {
    document.getElementById('idGroupe').value = id;
    document.getElementById('nomGroupe').textContent = nom;
    document.getElementById('modalSuppr').classList.add('open');
}

// Afficher XML corbeille (données de la ligne)
const corbeilleData = <?= json_encode(array_values($corbeilleActifs), JSON_UNESCAPED_UNICODE) ?>;
function voirXml(id) {
    const item = corbeilleData.find(c => parseInt(c.id) === id);
    if (item) {
        document.getElementById('xmlContent').textContent = item.donnees_xml || '(vide)';
        document.getElementById('modalXml').classList.add('open');
    }
}
</script>
