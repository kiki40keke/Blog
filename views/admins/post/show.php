<?php

use App\Database\Connection;
use App\Models\Repository\PostTable;

$link = $router->url('admin_posts');

$id = (int) $params['id'];
$pdo = Connection::getPDO();

$table = new PostTable($pdo);
$post = $table->findPost($id);
$title = "Article {$post->getName()}";
$linkedit = $router->url('admin_post_edit', ['id' => $post->getId()]);
$linkdelete = $router->url('admin_post_delete', ['id' => $post->getId()]);

?>

<h1><?= e($post->getName()) ?></h1>
<p><?= $post->getFormatDate() ?></p>
<p><?= $post->getFormatedContent() ?></p>

<div class="d-flex justify-content-between">
    <a type="button" href="<?= $linkedit ?>" class="btn btn-warning">Modifier</a>
    <form action="<?= $linkdelete ?>" method="post" onsubmit="return confirm('Voulez le vous vraiment effectuez cette action')">
        <button type="submit" class="btn btn-danger">Supprimer</button>
    </form>

</div>