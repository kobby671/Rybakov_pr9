<?php
declare(strict_types=1);

namespace App\Core;

use App\Controller\ErrorController;

final class Router
{
    private array $routes = [];

    public function __construct(
        private readonly string $routesFile,
        private readonly array $controllers
    ) {
        $this->loadRoutes();
    }

    private function loadRoutes(): void
    {
        if (!is_file($this->routesFile) || !is_readable($this->routesFile)) {
            throw new \RuntimeException('Не удалось прочитать файл маршрутов: ' . $this->routesFile);
        }
        $handle = fopen($this->routesFile, 'rb');
        if ($handle === false) throw new \RuntimeException('Не удалось открыть файл маршрутов.');
        try {
            // Пятый аргумент задаёт пустой escape-символ и устраняет Deprecated в PHP 8.4.
            $header = fgetcsv($handle, 0, ';', '"', '');
            if ($header === false) throw new \RuntimeException('Файл маршрутов пуст.');
            $header = array_map(static fn ($value) => trim((string) $value, " \t\n\r\0\x0B\xEF\xBB\xBF"), $header);
            while (($row = fgetcsv($handle, 0, ';', '"', '')) !== false) {
                if (count($row) < count($header)) continue;
                $item = array_combine($header, array_slice($row, 0, count($header)));
                if (!is_array($item) || !isset($item['method'], $item['path'], $item['controller'], $item['action'])) continue;
                $this->routes[] = [
                    'method' => strtoupper(trim((string) $item['method'])),
                    'path' => '/' . trim((string) $item['path'], '/'),
                    'controller' => trim((string) $item['controller']),
                    'action' => trim((string) $item['action']),
                ];
            }
        } finally {
            fclose($handle);
        }
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $path = '/' . trim($path, '/');
        if ($path === '//') $path = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            $pattern = preg_replace_callback('/\\{([a-zA-Z_][a-zA-Z0-9_]*)\\}/', static fn () => '([0-9]+)', $route['path']);
            if (!preg_match('#^' . $pattern . '$#', $path, $matches)) continue;
            $controller = $this->controllers[$route['controller']] ?? null;
            if (!is_object($controller) || !method_exists($controller, $route['action'])) {
                (new ErrorController())->serverError();
                return;
            }
            if (isset($matches[1])) {
                $controller->{$route['action']}((int) $matches[1]);
            } else {
                $controller->{$route['action']}();
            }
            return;
        }
        (new ErrorController())->notFound();
    }
}
