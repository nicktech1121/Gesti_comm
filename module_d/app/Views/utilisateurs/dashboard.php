<?php
$totalUsers   = $stats['total']         ?? 0;
$actifs       = $stats['actifs']        ?? 0;
$inactifs     = $stats['inactifs']      ?? 0;
$supprimes    = $stats['supprimes']     ?? 0;
$actifsSemaine= $stats['actifs_semaine']?? 0;
?>
<div class="stats-grid">
    <div class="stat-card blue">
        <i class="fas fa-users stat-icon"></i>
        <div class="stat-num"><?= $totalUsers ?></div>
        <div class="stat-label">Utilisateurs total</div>
    </div>
    <div class="stat-card green">
        <i class="fas fa-check-circle stat-icon"></i>
        <div class="stat-num"><?= $actifs ?></div>
        <div class="stat-label">Comptes actifs</div>
    </div>
    <div class="stat-card purple">
        <i class="fas fa-layer-group stat-icon"></i>
        <div class="stat-num"><?= $nbGroupes ?></div>
        <div class="stat-label">Groupes</div>
    </div>
    <div class="stat-card red">
        <i class="fas fa-user-clock stat-icon"></i>
        <div class="stat-num"><?= $actifsSemaine ?></div>
        <div class="stat-label">Connectés (7j)</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:24px;">

    <!-- ACTIONS RAPIDES -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-bolt" style="color:var(--warning)"></i> &nbsp;Actions rapides</div>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:12px;">
            <a href="/module_d/public/utilisateurs/creer" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Nouvel utilisateur
            </a>
            <a href="/module_d/public/groupes/creer" class="btn btn-ghost">
                <i class="fas fa-plus-circle"></i> Nouveau groupe
            </a>
            <a href="/module_d/public/utilisateurs" class="btn btn-ghost">
                <i class="fas fa-list"></i> Voir tous les utilisateurs
            </a>
            <a href="/module_d/public/journal" class="btn btn-ghost">
                <i class="fas fa-history"></i> Journal de connexions
            </a>
        </div>
    </div>

    <!-- JOURNAL RECENT -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-history" style="color:var(--accent)"></i> &nbsp;Connexions récentes</div>
            <a href="/module_d/public/journal" class="btn btn-ghost btn-sm">Tout voir</a>
        </div>
        <div class="card-body" style="padding:0;">
            <?php if (empty($journal)): ?>
            <div class="empty-state"><i class="fas fa-inbox"></i><p>Aucune connexion enregistrée.</p></div>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($journal as $j): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($j['login_tente'] ?? '', ENT_QUOTES) ?></strong></td>
                            <td>
                                <?php if ($j['succes']): ?>
                                <span class="badge badge-green"><i class="fas fa-check"></i> OK</span>
                                <?php else: ?>
                                <span class="badge badge-red"><i class="fas fa-times"></i> Échec</span>
                                <?php endif; ?>
                            </td>
                            <td style="color:var(--text3);font-size:.78rem;">
                                <?= date('d/m H:i', strtotime($j['connecte_le'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>
