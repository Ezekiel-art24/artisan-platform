<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['_token'] ??= bin2hex(random_bytes(32));
    }

    // Put this inside every POST form
    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . self::token() . '">';
    }

    public static function check(mixed $token): bool
    {
        return is_string($token) && isset($_SESSION['_token']) && hash_equals($_SESSION['_token'], $token);
    }
}
