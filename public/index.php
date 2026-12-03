<?php
declare(strict_types=1);

use App\Controller\CatalogController;
use App\Controller\CartController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Router;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Repository\CartProductRepository;
use App\Service\CartService;

// Встроенный PHP-сервер должен передавать динамические URL через этот front controller,
// но отдавать существующие статические файлы (CSS, SVG) напрямую.
if (PHP_SAPI === 'cli-server') {
    $requestedPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $staticFile = __DIR__ . $requestedPath;
    if ($requestedPath !== '/' && is_file($staticFile)) {
        return false;
    }
}

require_once dirname(__DIR__) . '/src/bootstrap.php';

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

$dataDirectory = dirname(__DIR__) . '/data';
$productRepository = new ProductRepository($dataDirectory . '/products.json');
$categoryRepository = new CategoryRepository($dataDirectory . '/categories.json');

$cartProducts = new CartProductRepository($dataDirectory . '/dataset/products.json');
$cartService = new CartService($cartProducts);
$GLOBALS['cart_count'] = $cartService->count();

$controllers = [
    'HomeController' => new HomeController(),
    'CatalogController' => new CatalogController($productRepository, $categoryRepository),
    'CartController' => new CartController($cartService, $cartProducts),
    'ErrorController' => new ErrorController(),
];

$router = new Router($dataDirectory . '/routes.csv', $controllers);
$_flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$GLOBALS['app_flash'] = $_flash;
$router->dispatch(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'
);
