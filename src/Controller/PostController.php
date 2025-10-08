<?php

namespace App\Controller;

use App\Routing\Router;
use App\Models\Repository\PostTable;
use App\Database\Connection; // si tu as changé le namespace, sinon App\Connection

class PostController extends BaseController
{
    public function __construct(
        private ?\PDO $pdo = null
    ) {
        $this->pdo = $this->pdo ?: Connection::getPDO();
    }

    /**
     * Action liste des articles (page d’accueil du blog).
     */
    public function index(Router $router): void
    {
        $postTable = new PostTable($this->pdo);
        [$posts, $paginated] = $postTable->findPaginatedPost();

        $title = 'Mon blog';
        $link = $router->url('home'); // On garde ton helper de génération d’URL

        $this->renderAndEcho('clients/post/index', [
            'title'          => $title,
            'posts'          => $posts,
            'paginatedquery' => $paginated,
            'link'           => $link,
            'active'         => 'articles',
            'router'         => $router, // si la vue l’utilise
        ]);
    }
}
