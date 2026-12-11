<?php

declare(strict_types=1);

/** @var string $title */
/** @var string $viewFile */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f8fafc; color: #0f172a; }
        .container { max-width: 980px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        nav { margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0; display: flex; gap: 16px; }
        nav a { text-decoration: none; font-weight: bold; color: #0284c7; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; }
        input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        button { padding: 8px 14px; border: none; border-radius: 4px; cursor: pointer; background: #0284c7; color: #fff; font-weight: bold; }
        button.danger { background: #dc2626; }
        button.secondary { background: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f1f5f9; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 14px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 14px; }
        .inline-form { display: inline; }
    </style>
</head>
<body>
<div class="container">
    <nav>
        <a href="/">Beranda</a>
        <a href="/buku">Data Buku (CRUD)</a>
    </nav>
    <?php require $viewFile; ?>
</div>
</body>
</html>
