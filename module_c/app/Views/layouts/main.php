<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Structure') ?> – <?= e(APP_NAME) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/app.css" rel="stylesheet">
</head>
<body>
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-diagram-3"></i></div>
        <div class="brand-text">
            <span class="brand-name">Structure</span>
            <span class="brand-sub">Module C</span>
        </div>
    </div>

    <div class="sidebar-section-label">Principal</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('dashboard','index') ?>" class="<?= (($_GET['controller']??'dashboard')==='dashboard')?'active':'' ?>">
            <i class="bi bi-speedometer2"></i><span>Tableau de bord</span>
        </a></li>
        <li><a href="<?= url('produit','stock') ?>" class="<?= (($_GET['controller']??'')==='produit'&&($_GET['action']??'')==='stock')?'active':'' ?>">
            <i class="bi bi-boxes"></i><span>État du stock</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">Catalogue</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('familleproduit','index') ?>" class="<?= (($_GET['controller']??'')==='familleproduit')?'active':'' ?>">
            <i class="bi bi-folder2-open"></i><span>Familles de produits</span>
        </a></li>
        <li><a href="<?= url('produit','index') ?>" class="<?= (($_GET['controller']??'')==='produit'&&!in_array(($_GET['action']??''),['stock','parFamille']))?'active':'' ?>">
            <i class="bi bi-box-seam"></i><span>Produits</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">Tiers</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('fournisseur','index') ?>" class="<?= (($_GET['controller']??'')==='fournisseur')?'active':'' ?>">
            <i class="bi bi-truck"></i><span>Fournisseurs</span>
        </a></li>
        <li><a href="<?= url('client','index') ?>" class="<?= (($_GET['controller']??'')==='client'&&($_GET['action']??'')==='index')?'active':'' ?>">
            <i class="bi bi-people"></i><span>Clients</span>
        </a></li>
        <li><a href="<?= url('client','categories') ?>" class="<?= (($_GET['controller']??'')==='client'&&($_GET['action']??'')==='categories')?'active':'' ?>">
            <i class="bi bi-tags"></i><span>Catégories clients</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">Finance</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('banque','index') ?>" class="<?= (($_GET['controller']??'')==='banque')?'active':'' ?>">
            <i class="bi bi-bank"></i><span>Banques</span>
        </a></li>
        <li><a href="<?= url('versement','index') ?>" class="<?= (($_GET['controller']??'')==='versement'&&($_GET['action']??'')==='index')?'active':'' ?>">
            <i class="bi bi-cash-coin"></i><span>Versements</span>
        </a></li>
        <li><a href="<?= url('versement','etatperiode') ?>" class="<?= (($_GET['controller']??'')==='versement'&&($_GET['action']??'')==='etatperiode')?'active':'' ?>">
            <i class="bi bi-calendar-range"></i><span>État par période</span>
        </a></li>
    </ul>

    <div class="sidebar-section-label">Éditions</div>
    <ul class="sidebar-nav">
        <li><a href="<?= url('produit','imprimerliste') ?>" target="_blank">
            <i class="bi bi-printer"></i><span>Liste des produits</span>
        </a></li>
        <li><a href="<?= url('fournisseur','imprimer') ?>" target="_blank">
            <i class="bi bi-printer"></i><span>Liste fournisseurs</span>
        </a></li>
        <li><a href="<?= url('client','imprimer') ?>" target="_blank">
            <i class="bi bi-printer"></i><span>Liste clients</span>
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
        <a href="<?= url('auth','logout') ?>" class="btn-logout"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>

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
