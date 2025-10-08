<?php

namespace App\Routing\Middleware;

class NormalizePageOne
{
    public static function handle(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] === 'GET'
            && isset($_GET['page'])
            && ctype_digit($_GET['page'])
            && (int)$_GET['page'] === 1
        ) {
            $requestUri = explode('#', $_SERVER['REQUEST_URI'])[0];
            $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
            $params = $_GET;
            unset($params['page']);
            $query = http_build_query($params);
            $target = $path . ($query ? '?' . $query : '');
            if ($target !== $requestUri) {
                http_response_code(301);
                header('Location: ' . $target);
                exit();
            }
        }
    }
}
