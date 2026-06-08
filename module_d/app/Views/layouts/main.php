<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Module D', ENT_QUOTES) ?> — GestiCom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg:         #0d0f14;
            --bg2:        #141720;
            --bg3:        #1c2030;
            --border:     #252a3a;
            --accent:     #4f7cff;
            --accent2:    #7b5cf0;
            --accent3:    #00d4aa;
            --danger:     #ff4d6d;
            --warning:    #ffd166;
            --success:    #06d6a0;
            --text:       #e8eaf0;
            --text2:      #9ba3b8;
            --text3:      #5a6278;
            --sidebar-w:  260px;
            --radius:     12px;
            --shadow:     0 4px 24px rgba(0,0,0,.4);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform .3s ease;
        }

        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo .brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--text);
            letter-spacing: -.5px;
        }
        .sidebar-logo .brand span { color: var(--accent); }
        .sidebar-logo .module-badge {
            display: inline-block;
            margin-top: 6px;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent3);
            background: rgba(0,212,170,.1);
            border: 1px solid rgba(0,212,170,.25);
            border-radius: 20px;
            padding: 2px 10px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 0;
            overflow-y: auto;
        }
        .nav-section {
            padding: 10px 20px 4px;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: var(--text3);
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            margin: 2px 10px;
            border-radius: 9px;
            color: var(--text2);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            transition: all .2s ease;
            position: relative;
        }
        .nav-item:hover {
            background: var(--bg3);
            color: var(--text);
        }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(79,124,255,.18), rgba(123,92,240,.12));
            color: var(--accent);
            border: 1px solid rgba(79,124,255,.2);
        }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 50%; transform: translateY(-50%);
            width: 3px; height: 20px;
            background: var(--accent);
            border-radius: 2px;
        }
        .nav-item i { width: 18px; text-align: center; font-size: .9rem; }

        .sidebar-user {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: .85rem;
            flex-shrink: 0;
        }
        .user-info .name {
            font-size: .83rem;
            font-weight: 600;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 140px;
        }
        .user-info .role {
            font-size: .7rem;
            color: var(--text3);
        }

        /* ── MAIN ── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0; z-index: 50;
        }
        .topbar-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text);
        }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .topbar-time {
            font-size: .78rem;
            color: var(--text3);
            font-family: 'DM Sans', monospace;
        }

        .content {
            padding: 32px;
            flex: 1;
        }

        /* ── FLASH ── */
        .flash {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 18px;
            border-radius: var(--radius);
            margin-bottom: 24px;
            font-size: .88rem;
            animation: slideDown .3s ease;
        }
        .flash.success { background: rgba(6,214,160,.1); border: 1px solid rgba(6,214,160,.3); color: var(--success); }
        .flash.error   { background: rgba(255,77,109,.1); border: 1px solid rgba(255,77,109,.3); color: var(--danger); }
        .flash.warning { background: rgba(255,209,102,.1); border: 1px solid rgba(255,209,102,.3); color: var(--warning); }

        @keyframes slideDown { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:none; } }

        /* ── CARDS ── */
        .card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-title {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            color: var(--text);
        }
        .card-body { padding: 24px; }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: transform .2s ease, border-color .2s ease;
        }
        .stat-card:hover { transform: translateY(-2px); border-color: var(--accent); }
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 80px; height: 80px;
            border-radius: 50%;
            opacity: .06;
        }
        .stat-card.blue::after   { background: var(--accent); }
        .stat-card.purple::after { background: var(--accent2); }
        .stat-card.green::after  { background: var(--accent3); }
        .stat-card.red::after    { background: var(--danger); }
        .stat-num {
            font-family: 'Syne', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--text);
            line-height: 1;
        }
        .stat-label { font-size: .78rem; color: var(--text2); margin-top: 6px; }
        .stat-icon {
            position: absolute;
            top: 16px; right: 16px;
            font-size: 1.4rem;
            opacity: .3;
        }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .86rem; }
        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text3);
            border-bottom: 1px solid var(--border);
            background: var(--bg);
        }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s ease;
        }
        tbody tr:hover { background: var(--bg3); }
        tbody td { padding: 13px 16px; color: var(--text2); vertical-align: middle; }
        tbody td strong { color: var(--text); font-weight: 600; }

        /* ── BADGES ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 600;
        }
        .badge-green  { background: rgba(6,214,160,.12);  color: var(--accent3); border:1px solid rgba(6,214,160,.25); }
        .badge-red    { background: rgba(255,77,109,.12); color: var(--danger);  border:1px solid rgba(255,77,109,.25); }
        .badge-blue   { background: rgba(79,124,255,.12); color: var(--accent);  border:1px solid rgba(79,124,255,.25); }
        .badge-purple { background: rgba(123,92,240,.12); color: var(--accent2); border:1px solid rgba(123,92,240,.25); }
        .badge-gray   { background: rgba(90,98,120,.2);  color: var(--text3);   border:1px solid var(--border); }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: .84rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .2s ease;
        }
        .btn-primary  { background: var(--accent); color: #fff; }
        .btn-primary:hover  { background: #3d6ce0; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79,124,255,.4); }
        .btn-success  { background: var(--accent3); color: #000; }
        .btn-success:hover  { background: #04bc8e; }
        .btn-danger   { background: var(--danger); color: #fff; }
        .btn-danger:hover   { background: #e03357; }
        .btn-secondary { background: var(--bg3); color: var(--text2); border: 1px solid var(--border); }
        .btn-secondary:hover { background: var(--border); color: var(--text); }
        .btn-ghost    { background: transparent; color: var(--text2); border: 1px solid var(--border); }
        .btn-ghost:hover    { background: var(--bg3); color: var(--text); }
        .btn-sm       { padding: 5px 12px; font-size: .78rem; border-radius: 6px; }
        .btn-icon     { padding: 8px; border-radius: 8px; }

        /* ── FORMS ── */
        .form-grid { display: grid; gap: 20px; }
        .form-grid.cols-2 { grid-template-columns: 1fr 1fr; }
        .form-grid.cols-3 { grid-template-columns: 1fr 1fr 1fr; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-label {
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--text3);
        }
        .form-label .req { color: var(--danger); margin-left: 3px; }
        .form-control {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem;
            padding: 10px 14px;
            width: 100%;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,124,255,.15);
        }
        .form-control::placeholder { color: var(--text3); }
        select.form-control { cursor: pointer; }

        /* ── TOGGLE SWITCH ── */
        .toggle { position: relative; display: inline-flex; align-items: center; gap: 10px; cursor: pointer; }
        .toggle input { display: none; }
        .toggle-track {
            width: 40px; height: 22px;
            background: var(--border);
            border-radius: 11px;
            transition: background .2s ease;
            position: relative;
        }
        .toggle-track::after {
            content: '';
            position: absolute;
            top: 3px; left: 3px;
            width: 16px; height: 16px;
            background: #fff;
            border-radius: 50%;
            transition: transform .2s ease;
        }
        .toggle input:checked ~ .toggle-track { background: var(--accent3); }
        .toggle input:checked ~ .toggle-track::after { transform: translateX(18px); }
        .toggle-label { font-size: .86rem; color: var(--text2); }

        /* ── DROITS GRID ── */
        .droits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 8px;
            max-height: 400px;
            overflow-y: auto;
            padding: 4px;
        }
        .droit-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 14px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: border-color .2s ease;
        }
        .droit-item:hover { border-color: var(--accent); }
        .droit-item input[type=checkbox] { accent-color: var(--accent); margin-top: 2px; flex-shrink: 0; }
        .droit-item label { cursor: pointer; }
        .droit-item .droit-code { font-size: .7rem; font-family: monospace; color: var(--accent3); }
        .droit-item .droit-desc { font-size: .78rem; color: var(--text2); }

        /* ── MODULE SECTION HEADER ── */
        .module-section {
            padding: 8px 0 6px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent);
            border-bottom: 1px solid var(--border);
            margin-bottom: 8px;
            grid-column: 1/-1;
        }

        /* ── PAGINATION ── */
        .pagination { display: flex; gap: 4px; align-items: center; }
        .page-btn {
            min-width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 6px;
            font-size: .8rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--text2);
            background: var(--bg3);
            border: 1px solid var(--border);
            transition: all .15s ease;
        }
        .page-btn.active, .page-btn:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text3);
        }
        .empty-state i { font-size: 3rem; margin-bottom: 16px; display: block; opacity: .3; }
        .empty-state p { font-size: .9rem; }

        /* ── MODAL ── */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.7);
            z-index: 200;
            align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalIn .25s ease;
        }
        @keyframes modalIn { from { opacity:0; transform:scale(.95); } to { opacity:1; transform:none; } }
        .modal-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text);
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text3); }

        /* ── DIVIDER ── */
        .divider { border: none; border-top: 1px solid var(--border); margin: 24px 0; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-wrapper { margin-left: 0; }
            .form-grid.cols-2, .form-grid.cols-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="brand">Gesti<span>Com</span></div>
        <span class="module-badge">Module D · Utilisateurs</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Navigation</div>
        <a href="/module_d/public/dashboard" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'dashboard') ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>

        <div class="nav-section" style="margin-top:12px">Utilisateurs</div>
        <a href="/module_d/public/utilisateurs" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/utilisateurs') && !str_contains($_SERVER['REQUEST_URI'], 'profil') ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Liste des utilisateurs
        </a>
        <a href="/module_d/public/utilisateurs/creer" class="nav-item">
            <i class="fas fa-user-plus"></i> Nouvel utilisateur
        </a>

        <div class="nav-section" style="margin-top:12px">Groupes & Droits</div>
        <a href="/module_d/public/groupes" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/groupes') ? 'active' : '' ?>">
            <i class="fas fa-layer-group"></i> Groupes d'utilisateurs
        </a>
        <a href="/module_d/public/groupes/creer" class="nav-item">
            <i class="fas fa-plus-circle"></i> Nouveau groupe
        </a>

        <div class="nav-section" style="margin-top:12px">Compte</div>
        <a href="/module_d/public/profil" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'profil') ? 'active' : '' ?>">
            <i class="fas fa-user-cog"></i> Mon profil
        </a>
        <a href="/module_d/public/journal" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'journal') ? 'active' : '' ?>">
            <i class="fas fa-history"></i> Journal de connexions
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="user-avatar">
            <?= strtoupper(substr($_SESSION['user']['prenom'] ?? 'U', 0, 1) . substr($_SESSION['user']['nom'] ?? '', 0, 1)) ?>
        </div>
        <div class="user-info">
            <div class="name"><?= htmlspecialchars(($_SESSION['user']['prenom'] ?? '') . ' ' . ($_SESSION['user']['nom'] ?? ''), ENT_QUOTES) ?></div>
            <div class="role"><?= htmlspecialchars($_SESSION['user']['groupe_nom'] ?? '', ENT_QUOTES) ?></div>
        </div>
        <a href="/module_d/public/logout" title="Déconnexion" style="margin-left:auto; color: var(--text3); text-decoration:none; font-size:.9rem; transition:color .2s" onmouseover="this.style.color='var(--danger)'" onmouseout="this.style.color='var(--text3)'">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrapper">
    <header class="topbar">
        <div class="topbar-title"><?= htmlspecialchars($pageTitle ?? '', ENT_QUOTES) ?></div>
        <div class="topbar-actions">
            <span class="topbar-time" id="clock"></span>
        </div>
    </header>

    <main class="content">
        <?php if (isset($flash) && $flash): ?>
        <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES) ?>">
            <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'error' ? 'exclamation-circle' : 'info-circle') ?>"></i>
            <span><?= $flash['message'] ?></span>
        </div>
        <?php endif; ?>

        <?php require $contentView; ?>
    </main>
</div>

<script>
    // Horloge temps réel
    const clock = document.getElementById('clock');
    function updateClock() {
        const now = new Date();
        clock.textContent = now.toLocaleDateString('fr-FR', {weekday:'short', day:'2-digit', month:'short'})
            + ' · ' + now.toLocaleTimeString('fr-FR');
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Fermer modal sur overlay click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', e => {
            if (e.target === overlay) overlay.classList.remove('open');
        });
    });
</script>
</body>
</html>
