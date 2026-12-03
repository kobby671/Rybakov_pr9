<?php
declare(strict_types=1);
namespace App\Controller;

use App\Core\View;
use App\Service\CartService;
use App\Repository\CartProductRepository;
use InvalidArgumentException;

final class CartController
{
    public function __construct(private readonly CartService $cart, private readonly CartProductRepository $products) {}
    public function index(): void
    {
        $lines=$this->cart->lines();
        View::render('cart/index',['lines'=>$lines,'total'=>$this->cart->total(),'cartCount'=>$this->cart->count(),'availableProducts'=>$this->products->all(),'pageTitle'=>'Корзина']);
    }
    public function add(): void
    {
        $id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT);
        try { if (!$id || $id<1) throw new InvalidArgumentException('Некорректный идентификатор товара.'); $this->cart->add($id); $_SESSION['flash']='Товар добавлен в корзину.'; }
        catch (InvalidArgumentException $e) { $_SESSION['flash']=$e->getMessage(); }
        $this->redirect('/cart');
    }
    public function update(): void
    {
        $id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT);
        $quantity=filter_input(INPUT_POST,'quantity',FILTER_VALIDATE_INT);
        try { if (!$id || $id<1 || $quantity===false || $quantity===null || $quantity<1) throw new InvalidArgumentException('Укажите положительное целое количество.'); $this->cart->setQuantity($id,$quantity); $_SESSION['flash']='Количество обновлено.'; }
        catch (InvalidArgumentException $e) { $_SESSION['flash']=$e->getMessage(); }
        $this->redirect('/cart');
    }
    public function remove(): void
    {
        $id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT);
        if ($id && $id>0) { $this->cart->remove($id); $_SESSION['flash']='Товар удалён из корзины.'; }
        else $_SESSION['flash']='Некорректный идентификатор товара.';
        $this->redirect('/cart');
    }
    private function redirect(string $path): void { header('Location: '.$path, true, 303); exit; }
}
