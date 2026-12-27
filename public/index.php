<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// Works with or without "composer install"
spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = BASE_PATH . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

use App\Controllers\HomeController;
use App\Core\Env;
use App\Core\Router;
use App\Core\View;

Env::load(BASE_PATH . '/.env');

ini_set('display_errors', Env::get('APP_ENV', 'production') === 'development' ? '1' : '0');
ini_set('log_errors', '1');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => Env::get('APP_ENV') === 'production',
]);
session_start();

$router = new Router();
$router->get('/', [HomeController::class, 'index']);
$router->get('/health', [HomeController::class, 'health']);

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    View::render('error', ['title' => 'Something went wrong', 'message' => 'Please try again in a moment.']);
}
