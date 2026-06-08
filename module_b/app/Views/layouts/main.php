<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Ventes') ?> – <?= e(APP_NAME) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/app.css" rel="stylesheet">
</head>
<body>

<!-- SIDEBAR -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-cart3"></i></div>
        <div class="brand-text">
            <span class="brand-name">Ventes</span>
            <span class="brand-sub">Module B</span>
        </div>
    </div>

    <div class="sidebar-section-label">Principal</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('dashboard','index') ?>" class="<?= (($_GET['controller']??'dashboard')==='dashboard')?'active':'' ?>">
            <i class="bi bi-speedometer2"></i><span>Tableau de bord</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">Commandes</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('commandeclient','index') ?>" class="<?= (($_GET['controller']??'')==='commandeclient')?'active':'' ?>">
            <i class="bi bi-file-earmark-text"></i><span>Commandes client</span>
        </a></li>
        <li><a href="<?= url('bonlivraisonclient','index') ?>" class="<?= (($_GET['controller']??'')==='bonlivraisonclient')?'active':'' ?>">
            <i class="bi bi-truck"></i><span>Bons de livraison</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">Facturation</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('factureclient','index') ?>" class="<?= (($_GET['controller']??'')==='factureclient')?'active':'' ?>">
            <i class="bi bi-receipt"></i><span>Factures client</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">Vente directe</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('ventecomptant','creer') ?>" class="btn-caisse <?= (($_GET['controller']??'')==='ventecomptant'&&($_GET['action']??'')==='creer')?'active':'' ?>">
            <i class="bi bi-cash-register"></i><span>Caisse – Vente comptant</span>
        </a></li>
        <li><a href="<?= url('ventecomptant','index') ?>" class="<?= (($_GET['controller']??'')==='ventecomptant'&&($_GET['action']??'index')==='index')?'active':'' ?>">
            <i class="bi bi-journal-text"></i><span>Historique ventes</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">Sorties stock</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('bonsortie','index') ?>" class="<?= (($_GET['controller']??'')==='bonsortie')?'active':'' ?>">
            <i class="bi bi-box-arrow-up-right"></i><span>Bons de sortie</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">États</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('etatvente','parjour') ?>" class="<?= (($_GET['controller']??'')==='etatvente'&&($_GET['action']??'')==='parjour')?'active':'' ?>">
            <i class="bi bi-calendar-day"></i><span>Ventes par jour</span>
        </a></li>
        <li><a href="<?= url('etatvente','annuel') ?>" class="<?= (($_GET['controller']??'')==='etatvente'&&($_GET['action']??'')==='annuel')?'active':'' ?>">
            <i class="bi bi-bar-chart"></i><span>Ventes annuelles</span>
        </a></li>
    </ul>

    <div class="sidebar-footer">
        <div class="user-info">
            <i class="bi bi-person-circle"></i>
            <div>
                <div class="user-name"><?= e(($_SESSION['user']['prenom']??'').' '.($_SESSION['user']['nom']??'')) ?></div>
                <div class="user-role"><?= e($_SESSION['user']['groupe'] ?? 'Utilisateur') ?></div>
            </div>
        </div>
        <a href="<?= url('auth','logout') ?>" class="btn-logout" title="Déconnexion">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</nav>

<!-- MAIN -->
<main id="main-content">
    <div class="topbar">
        <button id="sidebar-toggle" class="btn-icon"><i class="bi bi-list"></i></button>
        <div class="topbar-title"><?= e($title ?? '') ?></div>
        <div class="topbar-right">
            <span class="date-display"><i class="bi bi-calendar3"></i> <?= date('d/m/Y') ?></span>
        </div>
    </div>

    <?php $flash = flash_pop(); if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mx-3 mt-3" role="alert">
        <i class="bi bi-<?= $flash['type']==='success'?'check-circle':($flash['type']==='danger'?'x-circle':'info-circle') ?>"></i>
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="page-content"><?= $content ?></div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body>
</html>
