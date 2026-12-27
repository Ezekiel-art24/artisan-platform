<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

final class HomeController
{
    public function index(): void
    {
        View::render('home', ['title' => 'Home']);
    }

    public function privacy(): void
    {
        View::render('privacy', ['title' => 'Privacy notice']);
    }

    public function health(): void
    {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'ok']);
    }
}
