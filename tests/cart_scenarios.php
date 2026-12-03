<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/src/bootstrap.php';
use App\Repository\CartProductRepository;
use App\Service\CartService;
session_start();
$root=dirname(__DIR__); $products=new CartProductRepository($root.'/data/dataset/products.json');
$scenarios=json_decode(file_get_contents($root.'/data/dataset/cart_scenarios.json'),true,512,JSON_THROW_ON_ERROR);
$passed=0;
foreach($scenarios as $index=>$scenario){ $_SESSION['cart']=[]; $cart=new CartService($products);
 foreach($scenario['steps'] as $step){ $parts=explode(':',$step); $action=$parts[0]; $id=(int)$parts[1];
  if($action==='add') $cart->add($id); elseif($action==='remove') $cart->remove($id); elseif($action==='set') $cart->setQuantity($id,(int)$parts[2]);
 }
 $actual=$_SESSION['cart']; ksort($actual); $expected=$scenario['expected']; ksort($expected);
 if($actual!==$expected){fwrite(STDERR,'FAIL scenario '.($index+1).': '.json_encode($actual).' expected '.json_encode($expected).PHP_EOL); exit(1);} echo 'PASS scenario '.($index+1).PHP_EOL; $passed++;
}
echo "Всего пройдено: {$passed}/".count($scenarios).PHP_EOL;
