<?php
declare(strict_types=1);

use App\Controllers\ArticleController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Core\Router;
use Dotenv\Dotenv;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);

if (file_exists($root . '/.env')) {
    Dotenv::createImmutable($root)->safeLoad();
}

if (($_ENV['APP_DEBUG'] ?? getenv('APP_DEBUG')) === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    ini_set('display_errors', '0');
}

$router = new Router();
$router->get('/',                   [HomeController::class,     'index']);
$router->get('/category/{slug}',    [CategoryController::class, 'show']);
$router->get('/article/{slug}',     [ArticleController::class,  'show']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
