<?php
declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;

final class ProductRepository
{
    public function __construct(
        private readonly string $file,
        private readonly JsonFileReader $reader = new JsonFileReader()
    ) {}

    /** @return Product[] */
    public function all(): array
    {
        $products = [];
        foreach ($this->reader->read($this->file) as $row) {
            if (!isset($row['id'], $row['name'], $row['price'], $row['category_id'], $row['stock'])) {
                continue;
            }
            $products[] = new Product(
                (int) $row['id'],
                (string) $row['name'],
                (float) $row['price'],
                (int) $row['category_id'],
                (int) $row['stock']
            );
        }
        return $products;
    }

    public function find(int $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->id === $id) return $product;
        }
        return null;
    }
}
