<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Core\Database;
use App\Core\Env;

try {
    // Locally, create the database itself if it does not exist yet
    if (Env::get('APP_ENV') === 'development') {
        $server = new PDO(
            sprintf('mysql:host=%s;port=%s', Env::get('DB_HOST', '127.0.0.1'), Env::get('DB_PORT', '3306')),
            Env::get('DB_USER', 'root'),
            Env::get('DB_PASSWORD', ''),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $name = str_replace('`', '', Env::get('DB_NAME', 'artisan_platform'));
        $server->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }

    $pdo = Database::connection();
    foreach (['schema.sql', 'seed.sql'] as $file) {
        // One statement per ";" at the end of a line
        foreach (preg_split('/;\s*$/m', file_get_contents(__DIR__ . "/$file")) as $sql) {
            if (trim($sql) !== '') {
                $pdo->exec($sql);
            }
        }
        echo "Done: $file\n";
    }
} catch (PDOException $e) {
    fwrite(STDERR, 'Database error: ' . $e->getMessage() . "\n");
    exit(1);
}
