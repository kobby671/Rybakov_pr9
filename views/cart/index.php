<section class="page-intro"><span class="eyebrow">Ваш заказ</span><h1>Корзина</h1><p>Состояние корзины хранится в PHP session, сведения о товарах загружаются из dataset/products.json.</p></section>
<?php if (!empty($flash)): ?><div class="flash-message" role="status"><?= htmlspecialchars($flash,ENT_QUOTES,'UTF-8') ?></div><?php endif; ?>
<?php if ($lines === []): ?>
<div class="empty-state"><span class="eyebrow">Пока пусто</span><h2>В корзине нет товаров</h2><p>Добавьте товар из списка ниже, чтобы оформить учебный заказ.</p><a class="button button-primary" href="/catalog">Перейти в каталог</a></div>
<?php else: ?>
<div class="cart-table-wrap"><table class="cart-table"><thead><tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th>Действие</th></tr></thead><tbody>
<?php foreach($lines as $line): $p=$line['product']; ?><tr><td><?= htmlspecialchars($p['name'],ENT_QUOTES,'UTF-8') ?></td><td><?= number_format($p['price'],0,',',' ') ?> ₽</td><td><form class="quantity-form" method="post" action="/cart/update"><input type="hidden" name="product_id" value="<?= $p['id'] ?>"><input type="number" min="1" step="1" name="quantity" value="<?= $line['quantity'] ?>" required><button class="button button-small" type="submit">Обновить</button></form></td><td><strong><?= number_format($line['subtotal'],0,',',' ') ?> ₽</strong></td><td><form method="post" action="/cart/remove"><input type="hidden" name="product_id" value="<?= $p['id'] ?>"><button class="button button-danger button-small" type="submit">Удалить</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><div class="cart-total"><span>Итого</span><strong><?= number_format($total,0,',',' ') ?> ₽</strong></div>
<?php endif; ?>
<section class="cart-products"><h2>Товары для добавления</h2><div class="product-grid">
<?php foreach($availableProducts as $product): ?><article class="product-card"><div class="product-content"><span class="product-id">АРТИКУЛ №<?= $product['id'] ?></span><h3><?= htmlspecialchars($product['name'],ENT_QUOTES,'UTF-8') ?></h3><strong class="price"><?= number_format($product['price'],0,',',' ') ?> ₽</strong><form method="post" action="/cart/add"><input type="hidden" name="product_id" value="<?= $product['id'] ?>"><button class="button button-primary" type="submit">Добавить в корзину</button></form></div></article><?php endforeach; ?>
</div></section>
