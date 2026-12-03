<section class="page-intro catalog-intro">
    <span class="eyebrow">Ассортимент магазина</span>
    <h1>Каталог товаров</h1>
    <p>Данные загружаются из JSON через ProductRepository и CategoryRepository. Фильтрация и сортировка выполняются в контроллере.</p>
</section>
<form class="catalog-toolbar" method="get" action="/catalog">
    <label>Категория
        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>" <?= $selectedCategory === $category->id ? 'selected' : '' ?>><?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Сортировка
        <select name="sort">
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>По названию</option>
            <option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>Сначала дешевле</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Сначала дороже</option>
        </select>
    </label>
    <button class="button button-primary" type="submit">Применить</button>
    <a class="reset-link" href="/catalog">Сбросить</a>
</form>
<p class="catalog-count">Найдено товаров: <strong><?= count($products) ?></strong></p>
<?php if ($products === []): ?>
    <div class="empty-state"><span class="eyebrow">Ничего не найдено</span><h2>В этой категории пока нет товаров</h2><p>Выберите другую категорию или сбросьте фильтр.</p><a class="button button-primary" href="/catalog">Показать весь каталог</a></div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <?php $category = null; foreach ($categories as $item) { if ($item->id === $product->categoryId) { $category = $item; break; } } ?>
            <article class="product-card">
                <div class="product-visual"><span><?= htmlspecialchars($category?->name ?? 'Каталог', ENT_QUOTES, 'UTF-8') ?></span><div class="product-symbol">✦</div></div>
                <div class="product-content">
                    <span class="product-id">АРТИКУЛ №<?= $product->id ?></span>
                    <h2><a href="/catalog/<?= $product->id ?>"><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></a></h2>
                    <p>Остаток на складе: <?= $product->stock ?></p>
                    <strong class="price"><?= htmlspecialchars($product->formattedPrice(), ENT_QUOTES, 'UTF-8') ?></strong>
                    <a class="product-link" href="/catalog/<?= $product->id ?>">Подробнее →</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
