<?php
declare(strict_types=1);
namespace App\Repository;

final class CartProductRepository
{
    private array $products = [];
    public function __construct(string $file)
    {
        $reader = new JsonFileReader();
        foreach ($reader->read($file) as $row) {
            if (!isset($row['id'], $row['name'], $row['price'])) continue;
            $id = (int)$row['id'];
            if ($id <= 0) continue;
            $this->products[$id] = ['id'=>$id, 'name'=>(string)$row['name'], 'price'=>(float)$row['price']];
        }
    }
    public function find(int $id): ?array { return $this->products[$id] ?? null; }
    public function all(): array { return array_values($this->products); }
}
