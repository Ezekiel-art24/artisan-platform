<?php
declare(strict_types=1);

namespace App\Core;

use App\Repositories\UserRepository;

final class Auth
{
    // Read from the database each time, so a suspension takes effect at once
    public static function user(): ?array
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        $user = (new UserRepository())->findById((int) $_SESSION['user_id']);
        if ($user === null || !$user['is_active']) {
            self::logout();
            return null;
        }
        return $user;
    }

    public static function login(int $userId): void
    {
        session_regenerate_id(true); // prevents session fixation
        unset($_SESSION['_token']);
        $_SESSION['user_id'] = $userId;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function homePath(string $role): string
    {
        return ['admin' => '/admin', 'artisan' => '/artisan'][$role] ?? '/account';
    }
}
