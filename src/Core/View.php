<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    // Use View::e() for every value that comes from a user or the database
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require BASE_PATH . "/templates/$template.php";
        $content = ob_get_clean();
        require BASE_PATH . '/templates/layout.php';
    }
}
