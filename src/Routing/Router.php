<?php

namespace App\Routing;

class Router
{

    private $viewsPath;
    private $router;
    public function __construct($viewsPath)
    {
        $this->viewsPath = $viewsPath;
        $this->router = new \AltoRouter();
    }
    public function get(string $url, string $view, ?string $name = null): self
    {
        $this->router->map('GET', $url, $view, $name);
        return $this;
    }

    public function post(string $url, string $view, ?string $name = null): self
    {
        $this->router->map('POST', $url, $view, $name);
        return $this;
    }

    public function match(string $url, string $view, ?string $name = null): self
    {
        $this->router->map('POST|GET', $url, $view, $name);
        return $this;
    }

    public function run(): self
    {
        $match = $this->router->match();

        // 🚨 Si aucune route ne correspond
        if ($match === false || empty($match['target'])) {
            $require = $this->viewsPath . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . '404.php';
        } else {
            $view   = $match['target'];
            $params = $match['params'];
            $require =  $this->viewsPath . DIRECTORY_SEPARATOR . $view . '.php';
        }




        ob_start();
        $router = $this;
        require $require;
        $content = ob_get_clean();

        require $this->viewsPath . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'default.php';
        return $this;
    }


    public function url(string $name, array $params = []): string
    {
        return $this->router->generate($name, $params);
    }
}
