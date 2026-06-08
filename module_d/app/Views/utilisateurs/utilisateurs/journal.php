<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
    <div>
        <h2 style="font-family:'Syne',sans-serif; font-weight:800; font-size:1.4rem;">Journal des connexions</h2>
        <p style="color:var(--text3); font-size:.84rem; margin-top:4px;">Historique complet des tentatives de connexion.</p>
    </div>
</div>

<!-- FILTRES -->
<div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Rechercher par login ou IP..."
           style="max-width:280px;" oninput="filtrerJournal()">
    <select id="filterStatut" class="form-control" style="max-width:160px;" onchange="filtrerJournal()">
        <option value="">Tous</option>
        <option value="success">Succès</option>
        <option value="fail">Échecs</option>
    </select>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-history" style="color:var(--accent)"></i> &nbsp;Entrées du journal</div>
        <span class="badge badge-blue" id="countBadge"><?= count($journal) ?> entrée<?= count($journal) > 1 ? 's' : '' ?></span>
    </div>
    <div class="table-wrap">
        <?php if (empty($journal)): ?>
        <div class="empty-state">
            <i class="fas fa-history"></i>
            <p>Aucune connexion enregistrée.</p>
        </div>
        <?php else: ?>
        <table id="journalTable">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Login tenté</th>
                    <th>IP</th>
                    <th>Statut</th>
                    <th>Motif échec</th>
                    <th>Date / Heure</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($journal as $j): ?>
                <tr data-login="<?= htmlspecialchars(strtolower($j['login_tente']??''), ENT_QUOTES) ?>"
                    data-ip="<?= htmlspecialchars($j['ip_adresse']??'', ENT_QUOTES) ?>"
                    data-statut="<?= $j['succes'] ? 'success' : 'fail' ?>">
                    <td>
                        <?php if ($j['nom'] || $j['prenom']): ?>
                        <strong><?= htmlspecialchars(($j['prenom']??'').' '.($j['nom']??''), ENT_QUOTES) ?></strong>
                        <?php else: ?>
                        <span style="color:var(--text3);">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <code style="font-size:.82rem; color:var(--accent3);">
                            <?= htmlspecialchars($j['login_tente']??'', ENT_QUOTES) ?>
                        </code>
                    </td>
                    <td style="font-size:.8rem; color:var(--text3); font-family:monospace;">
                        <?= htmlspecialchars($j['ip_adresse']??'—', ENT_QUOTES) ?>
                    </td>
                    <td>
                        <?php if ($j['succes']): ?>
                        <span class="badge badge-green"><i class="fas fa-check"></i> Succès</span>
                        <?php else: ?>
                        <span class="badge badge-red"><i class="fas fa-times"></i> Échec</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:.78rem; color:var(--text3);">
                        <?= htmlspecialchars($j['motif_echec']??'—', ENT_QUOTES) ?>
                    </td>
                    <td style="font-size:.78rem; color:var(--text2); white-space:nowrap;">
                        <?= date('d/m/Y H:i:s', strtotime($j['connecte_le'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
function filtrerJournal() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const statut = document.getElementById('filterStatut').value;
    const rows   = document.querySelectorAll('#journalTable tbody tr');
    let count = 0;
    rows.forEach(row => {
        const login    = row.dataset.login || '';
        const ip       = row.dataset.ip || '';
        const rowStatut= row.dataset.statut || '';
        const show = (!search || login.includes(search) || ip.includes(search))
                  && (!statut || rowStatut === statut);
        row.style.display = show ? '' : 'none';
        if (show) count++;
    });
    document.getElementById('countBadge').textContent = count + ' entrée' + (count > 1 ? 's' : '');
}
</script>
