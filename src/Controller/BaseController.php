<?php

namespace App\Controller;

class BaseController
{
    /**
     * Rend une vue et retourne le contenu (output buffering).
     * $template est un chemin relatif depuis le dossier views (sans .php de préférence optionnel).
     * Exemple: 'clients/post/index'
     */
    protected function render(string $template, array $params = []): string
    {
        // Rendre disponibles les variables dans la vue
        extract($params, EXTR_SKIP);

        // $router peut être injecté globalement si nécessaire; pour l’instant on suppose qu’on le rend disponible avant.
        $viewsPath = dirname(__DIR__, 2) . '/views';

        $file = $viewsPath . '/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("View file not found: $file");
        }

        ob_start();
        require $file;
        return ob_get_clean();
    }

    /**
     * Raccourci pour envoyer directement la réponse.
     */
    protected function renderAndEcho(string $template, array $params = []): void
    {
        $viewsPath = dirname(__DIR__, 2) . '/views';

        echo $this->render($template, $params);
        require $viewsPath . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'default.php';
    }
}
