# Практическая работа №9 — Корзина интернет-магазина (PHP MVC)

## Результат
Добавлена корзина на PHP session: просмотр, добавление, изменение количества, удаление, расчёт стоимости, flash-сообщения и счётчик в общем layout.

## Требования
- PHP 8.1+ (проверено на PHP 8.4)
- Встроенный сервер PHP; Composer и БД не требуются.

## Запуск
Из корня проекта выполните:
```powershell
php -S localhost:8000 -t public public/index.php
```
Откройте http://localhost:8000. Перейдите в каталог или откройте /cart.

## Проверка сценариев dataset
```powershell
php tests/cart_scenarios.php
```
Тесты проверяют последовательности из `data/dataset/cart_scenarios.json` на товарах из `data/dataset/products.json`.

## Архитектура
- `public/index.php` — единая точка входа, централизованный `session_start()`.
- `src/Controller/CartController.php` — обработка HTTP-действий и redirect после POST.
- `src/Service/CartService.php` — операции корзины и расчёт итоговой стоимости.
- `src/Repository/CartProductRepository.php` — чтение каталога корзины из JSON.
- `views/cart/index.php` — только отображение уже подготовленных данных.
- `data/dataset/` — исходные данные этой практической работы.

## Что хранится в session
Только массив `product_id => quantity`. Полные сведения о товарах повторно не записываются: они загружаются из repository.

## Почему POST
Добавление, изменение количества и удаление меняют состояние пользователя, поэтому выполняются POST-запросами. После операции сервер отвечает redirect (HTTP 303), чтобы обновление страницы не повторяло POST.

## Где считается сумма
Стоимость позиции и общая стоимость вычисляются в `CartService`, а не в HTML-представлении.

## Проверки вручную
1. Открыть `/cart` в новой приватной вкладке — должна показаться пустая корзина без PHP warnings.
2. Добавить товар — счётчик увеличится, flash-сообщение отобразится один раз.
3. Изменить количество на 3 — сумма пересчитается.
4. Попробовать количество 0 или отрицательное — операция отклоняется.
5. Удалить товар — строка исчезает.
6. Обновить `/cart` после POST — повторного добавления не происходит.

## Git: рекомендуемые содержательные коммиты
1. `feat: add cart product dataset repository`
2. `feat: implement session cart service`
3. `feat: add cart controller and post routes`
4. `feat: build cart view and layout counter`
5. `test: cover cart dataset scenarios and document setup`
