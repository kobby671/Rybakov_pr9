<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

final class ErrorController
{
    public function notFound(): void
    {
        View::render('errors/404', ['pageTitle' => 'Страница не найдена'], 404);
    }

    public function serverError(): void
    {
        View::render('errors/500', ['pageTitle' => 'Ошибка приложения'], 500);
    }
}
