<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Repository\PageRepository;

final class HomeController
{
    public function index(): void
    {
        $page = (new PageRepository(dirname(__DIR__, 2) . '/data/pages.json'))->getHomePage();
        View::render('home/index', ['page' => $page, 'pageTitle' => 'Главная']);
    }

    public function about(): void
    {
        View::render('home/about', ['pageTitle' => 'О проекте']);
    }
}
