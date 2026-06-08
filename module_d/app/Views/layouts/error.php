<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Erreur <?= $code ?? 500 ?> — GestiCom</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family:'DM Sans',sans-serif; background:#0d0f14; color:#e8eaf0; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
        .box { text-align:center; max-width:480px; padding:40px; }
        .code { font-family:'Syne',sans-serif; font-size:5rem; font-weight:800; color:#4f7cff; line-height:1; }
        h1 { font-family:'Syne',sans-serif; font-size:1.4rem; margin:16px 0 12px; }
        p { color:#9ba3b8; font-size:.9rem; line-height:1.6; }
        a { display:inline-block; margin-top:24px; padding:10px 24px; background:#4f7cff; color:#fff; border-radius:8px; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
    <div class="box">
        <div class="code"><?= $code ?? 500 ?></div>
        <h1>Accès refusé ou page introuvable</h1>
        <p><?= htmlspecialchars($message ?? 'Une erreur est survenue.', ENT_QUOTES) ?></p>
        <a href="/module_d/public/dashboard">← Retour au tableau de bord</a>
    </div>
</body>
</html>
