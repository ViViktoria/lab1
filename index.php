<?php

declare(strict_types=1);

require __DIR__ . '/site_with_basket.php';
require __DIR__ . '/source_sqlite.php';

use Lab8\Site;
use Lab8\SiteWithBasket;
use Lab8\SourceSqlite;

$site = new SiteWithBasket(new SourceSqlite(__DIR__ . '/data.db'));
$lang = Site::language();
?>
<!doctype html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($site->title()) ?></title>
    <style>
        :root {
            --blue: #1d5b73;
            --blue-dark: #123e50;
            --cream: #fffaf0;
            --ink: #263238;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            min-width: 280px;
            color: var(--ink);
            background: linear-gradient(145deg, #eff8f7 0%, var(--cream) 55%, #fff 100%);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
        }
        .page { width: min(1120px, calc(100% - 32px)); margin: 0 auto; }
        header {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid rgba(29, 91, 115, 0.18);
        }
        .brand { color: var(--blue-dark); font-size: 22px; font-weight: 800; }
        .language-menu { display: flex; gap: 8px; }
        .language-menu a {
            color: var(--blue);
            padding: 6px 10px;
            border: 1px solid rgba(29, 91, 115, 0.2);
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
        }
        main { padding: 44px 0 30px; }
        h1, h2, h3 {
            color: var(--blue-dark);
            font-family: Georgia, "Times New Roman", serif;
            line-height: 1.15;
        }
        h1 { margin: 0 0 12px; font-size: clamp(38px, 7vw, 68px); }
        h2 { margin: 0 0 22px; font-size: clamp(27px, 4vw, 38px); }
        h3 { margin: 0 0 10px; font-size: 22px; }
        .intro { max-width: 760px; margin: 0 0 28px; color: #5a6a70; font-size: 18px; }
        nav.catalog {
            margin: 26px 0 44px;
            padding: 22px 26px;
            border: 1px solid rgba(29, 91, 115, 0.12);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.82);
        }
        nav.catalog a, .back-link { color: var(--blue); font-weight: 700; }
        section {
            padding: 42px 0;
            border-top: 1px solid rgba(29, 91, 115, 0.12);
            scroll-margin-top: 20px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .card {
            overflow: hidden;
            border: 1px solid rgba(29, 91, 115, 0.12);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 14px 34px rgba(18, 62, 80, 0.08);
        }
        .card a { display: block; background: #eef7f6; }
        .card img {
            width: 100%;
            height: 220px;
            display: block;
            object-fit: contain;
        }
        .card-body { padding: 20px; }
        .card p { min-height: 78px; margin: 0 0 16px; color: #5a6a70; }
        .price { color: var(--blue); font-size: 24px; font-weight: 800; }
        .back-link { display: inline-block; margin-top: 24px; }
        .session-info {
            display: flex;
            gap: 16px;
            margin: 18px 0;
            color: #5a6a70;
        }
        .basket-link,
        .remove-link {
            color: var(--blue);
            font-weight: 800;
            text-decoration: none;
        }
        .basket-form {
            display: flex;
            gap: 8px;
            padding: 0 20px 20px;
        }
        .basket-form input {
            width: 70px;
            padding: 8px;
        }
        .basket-form button {
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: #fff;
            padding: 8px 12px;
            cursor: pointer;
        }
        .basket-item {
            display: grid;
            grid-template-columns: 180px 1fr auto;
            align-items: center;
            gap: 20px;
            margin-bottom: 16px;
            padding: 16px;
            border: 1px solid rgba(29, 91, 115, 0.12);
            border-radius: 16px;
            background: #fff;
        }
        .basket-item img {
            width: 180px;
            height: 110px;
            object-fit: contain;
            background: #eef7f6;
        }
        .basket-total {
            text-align: right;
            font-size: 28px;
            color: var(--blue-dark);
        }
        footer {
            min-height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-top: 1px solid rgba(29, 91, 115, 0.16);
            color: #6b7c81;
            font-size: 14px;
        }
        @media (max-width: 900px) { .product-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) {
            .page { width: min(100% - 24px, 1120px); }
            header { min-height: 68px; align-items: flex-start; padding: 12px 0; }
            .language-menu { flex-wrap: wrap; justify-content: flex-end; }
            main { padding-top: 32px; }
            .product-grid { grid-template-columns: 1fr; }
            .card p { min-height: 0; }
            footer { padding: 20px 0; align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="page">
    <header id="top">
        <div class="brand"><?= htmlspecialchars($site->title()) ?></div>
        <?= Site::languageMenu() ?>
    </header>
    <main>
        <?= $site->contents() ?>
    </main>
    <footer>
        <span><?= htmlspecialchars($site->title()) ?></span>
        <span>
            <?= htmlspecialchars(match ($lang) {
                'uk' => 'Свіжість · Якість · Натуральність',
                'sp' => 'Frescura · Calidad · Naturalidad',
                default => 'Freshness · Quality · Naturalness',
            }) ?>
        </span>
    </footer>
</div>
</body>
</html>
