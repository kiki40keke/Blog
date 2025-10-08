<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';


use App\Routing\Router;
use App\Controller\PostController;
use App\Routing\Middleware\NormalizePageOne;

/** Dossier absolu sur le disque */
const ABS_DIR = __DIR__ . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'post';
//dd(ABS_DIR);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!defined('APP_TIMEZONE')) {
    define('APP_TIMEZONE', 'America/New_York');
}

if (!date_default_timezone_set(APP_TIMEZONE)) {
    throw new RuntimeException('Timezone invalide : ' . APP_TIMEZONE);
}


define('DEBUG_TIME', microtime(true));
$whoops = new \Whoops\Run;
$whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();

// (Ton code existant pour normaliser l’URL / query conserve)
NormalizePageOne::handle();

$router = new Router(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views');

$router
    ->get('/', [PostController::class, 'index'], 'home')
    // Tu pourras migrer progressivement les autres routes:
    // ->get('/blog/category/[*:slug]-[i:id]', [CategoryController::class, 'show'], 'category')
    // ->get('/blog/[*:slug]-[i:id]', [PostController::class, 'show'], 'post')
;

// Lance le dispatch
$router->run();