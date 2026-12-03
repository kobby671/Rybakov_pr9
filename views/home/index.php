<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Учебный проект · Практическая работа №7</span>
        <h1><?= htmlspecialchars($page->storeName, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="lead"><?= htmlspecialchars($page->tagline, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="button" href="/catalog">Перейти в каталог</a>
    </div>
    <div class="hero-art"><img src="/assets/shop-logo.svg" alt="Иллюстрация учебного магазина"></div>
</section>
<section class="section">
    <div class="section-heading"><span class="eyebrow">Преимущества</span><h2>Что реализовано в проекте</h2></div>
    <div class="benefit-grid">
        <?php foreach ($page->benefits as $index => $benefit): ?>
            <article class="benefit-card">
                <span class="card-number">0<?= $index + 1 ?></span>
                <h3><?= htmlspecialchars($benefit, ENT_QUOTES, 'UTF-8') ?></h3>
                <p>Отдельные компоненты отвечают за свою часть приложения.</p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<section class="info-strip"><div><strong>Единая точка входа</strong><span>Все запросы проходят через public/index.php</span></div><div><strong>Маршрутизация</strong><span>Адреса загружаются из data/routes.csv</span></div><div><strong>Представления</strong><span>Контроллеры передают подготовленные данные в View</span></div></section>
