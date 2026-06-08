<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — GestiCom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg:     #0d0f14;
            --bg2:    #141720;
            --border: #252a3a;
            --accent: #4f7cff;
            --accent3:#00d4aa;
            --danger: #ff4d6d;
            --text:   #e8eaf0;
            --text2:  #9ba3b8;
            --text3:  #5a6278;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT PANEL */
        .left-panel {
            background: linear-gradient(145deg, #0d1220 0%, #111827 50%, #0a0d16 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            top: -100px; left: -100px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(79,124,255,.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px; right: -80px;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(0,212,170,.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.8rem;
            color: var(--text);
            letter-spacing: -2px;
            position: relative; z-index: 1;
        }
        .brand span { color: var(--accent); }
        .brand-sub {
            font-size: .85rem;
            color: var(--text3);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 6px;
            position: relative; z-index: 1;
        }
        .module-info {
            margin-top: 60px;
            position: relative; z-index: 1;
        }
        .module-badge {
            display: inline-block;
            padding: 5px 14px;
            background: rgba(0,212,170,.1);
            border: 1px solid rgba(0,212,170,.25);
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent3);
            margin-bottom: 20px;
        }
        .module-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1.3;
        }
        .module-desc {
            margin-top: 12px;
            font-size: .88rem;
            color: var(--text2);
            line-height: 1.7;
            max-width: 340px;
        }
        .features-list {
            margin-top: 32px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: .84rem;
            color: var(--text2);
        }
        .feature-icon {
            width: 32px; height: 32px;
            background: rgba(79,124,255,.12);
            border: 1px solid rgba(79,124,255,.2);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem;
            color: var(--accent);
            flex-shrink: 0;
        }

        /* RIGHT PANEL */
        .right-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            background: var(--bg2);
        }
        .login-header { margin-bottom: 36px; }
        .login-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text);
        }
        .login-subtitle {
            font-size: .88rem;
            color: var(--text2);
            margin-top: 6px;
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
        .form-label {
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: var(--text3);
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute;
            left: 14px; top: 50%; transform: translateY(-50%);
            color: var(--text3);
            font-size: .88rem;
            pointer-events: none;
        }
        .form-control {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem;
            padding: 12px 14px 12px 42px;
            transition: all .2s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,124,255,.15);
        }
        .form-control::placeholder { color: var(--text3); }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: .92rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all .2s ease;
            margin-top: 8px;
        }
        .btn-login:hover {
            background: #3d6ce0;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79,124,255,.35);
        }

        .error-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,77,109,.1);
            border: 1px solid rgba(255,77,109,.3);
            color: var(--danger);
            padding: 12px 16px;
            border-radius: 10px;
            font-size: .85rem;
            margin-bottom: 20px;
            animation: shake .4s ease;
        }
        @keyframes shake {
            0%,100%{transform:translateX(0)} 20%,60%{transform:translateX(-4px)} 40%,80%{transform:translateX(4px)}
        }

        .login-footer {
            margin-top: 32px;
            text-align: center;
            font-size: .76rem;
            color: var(--text3);
        }

        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 40px 30px; }
        }
    </style>
</head>
<body>

<div class="left-panel">
    <div class="brand">Gesti<span>Com</span></div>
    <div class="brand-sub">Système de gestion commerciale</div>

    <div class="module-info">
        <span class="module-badge">Module D</span>
        <div class="module-title">Gestion des<br>Utilisateurs</div>
        <p class="module-desc">
            Contrôle d'accès centralisé, gestion des groupes, attribution des droits et audit complet des connexions.
        </p>
        <div class="features-list">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-users"></i></div>
                <span>Gestion complète des utilisateurs</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <span>Groupes & droits granulaires</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-history"></i></div>
                <span>Journal d'audit et corbeille XML</span>
            </div>
        </div>
    </div>
</div>

<div class="right-panel">
    <div class="login-header">
        <div class="login-title">Connexion</div>
        <div class="login-subtitle">Entrez vos identifiants pour accéder au module.</div>
    </div>

    <?php if (!empty($error)): ?>
    <div class="error-box">
        <i class="fas fa-exclamation-circle"></i>
        <?= htmlspecialchars($error, ENT_QUOTES) ?>
    </div>
    <?php endif; ?>

    <form action="/module_d/public/login" method="POST">
        <div class="form-group">
            <label class="form-label" for="login">Identifiant</label>
            <div class="input-wrap">
                <i class="fas fa-user input-icon"></i>
                <input type="text" id="login" name="login" class="form-control" placeholder="Votre login" autocomplete="username" required autofocus>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-wrap">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" autocomplete="current-password" required>
            </div>
        </div>
        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt"></i>
            Se connecter
        </button>
    </form>

    <div class="login-footer">
        GestiCom v1.0 &mdash; Module D · Gestion des Utilisateurs<br>
        <span style="color:#3a4055">Compte par défaut : admin / Admin@1234</span>
    </div>
</div>

</body>
</html>
