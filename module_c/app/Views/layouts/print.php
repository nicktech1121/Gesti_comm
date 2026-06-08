<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Impression – <?= e(APP_NAME) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; font-size: 12px; color: #1a1a1a; background: #fff; }
        @media print {
            .no-print { display: none !important; }
            body { font-size: 11px; }
        }
        .print-actions { padding: 10px 20px; background: #f8f9fa; border-bottom: 1px solid #dee2e6; display: flex; gap: 10px; }
        .btn-print { padding: 6px 16px; background: #1a472a; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-family: inherit; font-size: 12px; }
        .btn-close-print { padding: 6px 16px; background: #6c757d; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-family: inherit; font-size: 12px; }
    </style>
    <link href="<?= BASE_URL ?>/css/print.css" rel="stylesheet">
</head>
<body>
<div class="print-actions no-print">
    <button class="btn-print" onclick="window.print()"><i>🖨</i> Imprimer</button>
    <button class="btn-close-print" onclick="window.close()">✕ Fermer</button>
</div>
<?= $content ?>
</body>
</html>
