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

use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Core\DbSessionHandler;
use App\Core\Env;
use App\Core\Router;
use App\Core\View;

Env::load(BASE_PATH . '/.env');

ini_set('display_errors', Env::get('APP_ENV', 'production') === 'development' ? '1' : '0');
ini_set('log_errors', '1');

$router = new Router();
$router->get('/', [HomeController::class, 'index']);
$router->get('/health', [HomeController::class, 'health']);
$router->get('/privacy', [HomeController::class, 'privacy']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/account', [AccountController::class, 'customer'], ['customer']);
$router->get('/artisan', [AccountController::class, 'artisan'], ['artisan']);
$router->get('/admin', [AccountController::class, 'admin'], ['admin']);

try {
    // The health check must work without the database, so it has no session
    if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) !== '/health') {
        ini_set('session.use_strict_mode', '1');
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => Env::get('APP_ENV') === 'production',
        ]);
        session_set_save_handler(new DbSessionHandler(), true);
        session_start();
    }
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    View::render('error', ['title' => 'Something went wrong', 'message' => 'Please try again in a moment.']);
}
