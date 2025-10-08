<?php

declare(strict_types=1);

require '../vendor/autoload.php';


use App\Routing\Router;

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


if (isset($_GET['page']) && $_GET['page'] === '1') {
    $uri = explode('?', $_SERVER['REQUEST_URI'])[0];
    $get = $_GET;
    unset($get['page']);
    $query = http_build_query($get);
    if (!empty($query)) {
        $uri = $uri . '?' . $query;
    }
    http_response_code(301);
    header('Location: ' . $uri);
    exit();
}

$router = new Router(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views');

$router->get('/', 'clients\post\index', 'home')
    ->get('/blog/category/[*:slug]-[i:id]', 'clients\category\show', 'category')
    ->get('/blog/[*:slug]-[i:id]', 'clients\post\show', 'post')


    ->match('/login', 'admins\auth\login', 'login')
    ->get('/logout', 'admins\auth\logout', 'logout')

    ->get('/admin', 'admins\post\index', 'admin_posts')
    ->get('/admin/post/show/[i:id]', 'admins\post\show', 'admin_post')
    ->match('/admin/post/edit/[i:id]', 'admins\post\edit', 'admin_post_edit')
    ->post('/admin/post/delete/[i:id]', 'admins\post\delete', 'admin_post_delete')
    ->match('/admin/post/new', 'admins\post\new', 'admin_post_new')
    ->get('/admin/category', 'admins\category\index', 'admin_categories')
    ->match('/admin/category/edit/[i:id]', 'admins\category\edit', 'admin_category_edit')
    ->post('/admin/category/delete/[i:id]', 'admins\category\delete', 'admin_category_delete')
    ->match('/admin/category/new', 'admins\category\new', 'admin_category_new')


    ->run();
