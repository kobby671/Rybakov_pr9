<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

final class CatalogController
{
    public function __construct(
        private readonly ProductRepository $products,
        private readonly CategoryRepository $categories
    ) {}

    public function index(): void
    {
        $allProducts = $this->products->all();
        $categories = $this->categories->all();
        $categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
        $categoryId = $categoryId !== false && $categoryId !== null && $categoryId > 0 ? $categoryId : null;
        $sort = (string) ($_GET['sort'] ?? 'name');
        if (!in_array($sort, ['name', 'price', 'price_desc'], true)) $sort = 'name';

        $filtered = array_values(array_filter($allProducts, static function ($product) use ($categoryId): bool {
            return $categoryId === null || $product->categoryId === $categoryId;
        }));
        usort($filtered, static function ($a, $b) use ($sort): int {
            return match ($sort) {
                'price' => ($a->price <=> $b->price) ?: ($a->id <=> $b->id),
                'price_desc' => ($b->price <=> $a->price) ?: ($a->id <=> $b->id),
                default => strnatcasecmp($a->name, $b->name) ?: ($a->id <=> $b->id),
            };
        });

        View::render('catalog/index', [
            'products' => $filtered,
            'categories' => $categories,
            'selectedCategory' => $categoryId,
            'sort' => $sort,
            'pageTitle' => 'Каталог товаров',
        ]);
    }

    public function show(int $id): void
    {
        $product = $this->products->find($id);
        if ($product === null) {
            View::render('errors/404', ['pageTitle' => 'Товар не найден'], 404);
            return;
        }
        $category = $this->categories->find($product->categoryId);
        View::render('catalog/show', [
            'product' => $product,
            'category' => $category,
            'pageTitle' => $product->name,
        ]);
    }
}
