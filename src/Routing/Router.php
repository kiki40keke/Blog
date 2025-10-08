<?php

namespace App\Routing;

class Router
{
    private string $viewsPath;
    private \AltoRouter $router;

    public function __construct(string $viewsPath)
    {
        $this->viewsPath = $viewsPath;
        $this->router = new \AltoRouter();
    }

    public function get(string $url, $target, ?string $name = null): self
    {
        $this->router->map('GET', $url, $target, $name);
        return $this;
    }

    public function match(string $methodUrl, $target, ?string $name = null): self
    {
        [$method, $url] = explode(' ', $methodUrl, 2);
        $this->router->map(strtoupper($method), $url, $target, $name);
        return $this;
    }

    public function post(string $url, $target, ?string $name = null): self
    {
        $this->router->map('POST', $url, $target, $name);
        return $this;
    }

    public function run(): void
    {
        $match = $this->router->match();
        if ($match === false) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        $target = $match['target'];
        $params = $match['params'] ?? [];

        // Dispatcher: controller callable vs ancienne vue
        if (is_array($target) && isset($target[0], $target[1])) {
            // [ClassName, 'method']
            $class = $target[0];
            $method = $target[1];
            $controller = new $class();
            // On passe le router si l’action le veut (ajouter param selon signature)
            $this->invokeController($controller, $method, $params);
            return;
        }

        if (is_callable($target)) {
            echo call_user_func_array($target, [$params, $this]);
            return;
        }

        // Mode legacy: $target = 'clients/post/index'
        $this->renderLegacyView($target, $params);
    }

    private function invokeController(object $controller, string $method, array $params): void
    {
        $ref = new \ReflectionMethod($controller, $method);
        $args = [];

        foreach ($ref->getParameters() as $p) {
            $name = $p->getName();

            // Si paramètre typé Router
            if (
                $p->getType() && $p->getType() instanceof \ReflectionNamedType
                && $p->getType()->getName() === self::class
            ) {
                $args[] = $this;
                continue;
            }

            // Paramètres de route (id, slug, etc.)
            if (array_key_exists($name, $params)) {
                $args[] = $params[$name];
                continue;
            }

            // Valeur par défaut sinon
            if ($p->isDefaultValueAvailable()) {
                $args[] = $p->getDefaultValue();
                continue;
            }

            // Si rien trouvé -> null
            $args[] = null;
        }

        $ref->invokeArgs($controller, $args);
    }

    private function renderLegacyView(string $view, array $params): void
    {
        extract($params, EXTR_SKIP);
        $router = $this; // compat si les anciennes vues utilisent $router

        $file = $this->viewsPath . '/' . $view . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo "View not found: $file";
            return;
        }
        require $file;
    }

    public function url(string $name, array $params = []): string
    {
        return $this->router->generate($name, $params);
    }
}
