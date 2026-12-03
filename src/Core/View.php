<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], int $statusCode = 200): void
    {
        http_response_code($statusCode);
        $viewFile = dirname(__DIR__, 2) . '/views/' . $template . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'Ошибка: представление не найдено.';
            return;
        }
        extract($data, EXTR_SKIP);
        require dirname(__DIR__, 2) . '/views/layout.php';
    }
}
