<?php
declare(strict_types=1);

namespace App\Repository;

use App\Model\Category;

final class CategoryRepository
{
    public function __construct(
        private readonly string $file,
        private readonly JsonFileReader $reader = new JsonFileReader()
    ) {}

    /** @return Category[] */
    public function all(): array
    {
        $categories = [];
        foreach ($this->reader->read($this->file) as $row) {
            if (!isset($row['id'], $row['name'])) continue;
            $categories[] = new Category((int) $row['id'], (string) $row['name']);
        }
        return $categories;
    }

    public function find(int $id): ?Category
    {
        foreach ($this->all() as $category) {
            if ($category->id === $id) return $category;
        }
        return null;
    }
}
