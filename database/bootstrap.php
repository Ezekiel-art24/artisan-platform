<?php
declare(strict_types=1);

// Shared by the command line scripts in this folder
if (PHP_SAPI !== 'cli') {
    exit('Command line only.');
}

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/src/Core/Env.php';
require BASE_PATH . '/src/Core/Database.php';

App\Core\Env::load(BASE_PATH . '/.env');
