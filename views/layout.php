<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Учебный интернет-магазин на PHP с архитектурой MVC.">
    <title><?= htmlspecialchars($pageTitle ?? 'Учебный магазин', ENT_QUOTES, 'UTF-8') ?> — Учебный магазин</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/" aria-label="На главную">
            <img src="/assets/shop-logo.svg" alt="Логотип учебного магазина">
            <span>Учебный магазин</span>
        </a>
        <nav class="navigation" aria-label="Основная навигация">
            <a href="/">Главная</a>
            <a href="/catalog">Каталог</a>
            <a href="/about">О проекте</a>
            <a href="/cart">Корзина <span class="cart-badge"><?= (int)($GLOBALS['cart_count'] ?? 0) ?></span></a>
        </nav>
    </div>
</header>
<main class="container main-content">
    <?php $flash = $GLOBALS['app_flash'] ?? null; require $viewFile; ?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <span>Учебный проект по дисциплине «Технологии разработки программного обеспечения»</span>
        <span>PHP · MVC · 2026</span>
    </div>
</footer>
</body>
</html>
