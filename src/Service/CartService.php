<?php
declare(strict_types=1);
namespace App\Service;

use App\Repository\CartProductRepository;
use InvalidArgumentException;

final class CartService
{
    public function __construct(private readonly CartProductRepository $products) {}
    private function &state(): array
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart'] = [];
        return $_SESSION['cart'];
    }
    public function add(int $productId): void
    {
        if ($this->products->find($productId) === null) throw new InvalidArgumentException('Товар не найден.');
        $cart =& $this->state(); $cart[$productId] = (int)($cart[$productId] ?? 0) + 1;
    }
    public function remove(int $productId): void
    {
        $cart =& $this->state(); unset($cart[$productId]);
    }
    public function setQuantity(int $productId, int $quantity): void
    {
        if ($this->products->find($productId) === null) throw new InvalidArgumentException('Товар не найден.');
        if ($quantity < 1) throw new InvalidArgumentException('Количество должно быть положительным целым числом.');
        $cart =& $this->state(); $cart[$productId] = $quantity;
    }
    public function lines(): array
    {
        $lines=[]; $cart =& $this->state();
        foreach ($cart as $id=>$quantity) {
            $product=$this->products->find((int)$id);
            if ($product === null || (int)$quantity < 1) { unset($cart[$id]); continue; }
            $quantity=(int)$quantity;
            $lines[]=['product'=>$product,'quantity'=>$quantity,'subtotal'=>$product['price']*$quantity];
        }
        return $lines;
    }
    public function total(): float { return array_sum(array_map(static fn($line)=>(float)$line['subtotal'],$this->lines())); }
    public function count(): int { return array_sum(array_map(static fn($line)=>(int)$line['quantity'],$this->lines())); }
    public function clear(): void { $_SESSION['cart']=[]; }
}
