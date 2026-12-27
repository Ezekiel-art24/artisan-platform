<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;

final class AccountController
{
    public function customer(): void
    {
        $this->show('My account', 'Your orders will appear here.');
    }

    public function artisan(): void
    {
        $this->show('My workshop', 'You will set up your shop and products here.');
    }

    public function admin(): void
    {
        $this->show('Administration', 'You will manage users, products and orders here.');
    }

    private function show(string $title, string $message): void
    {
        View::render('account', ['title' => $title, 'name' => Auth::user()['name'], 'message' => $message]);
    }
}
