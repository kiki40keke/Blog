<?php

use App\Database\Connection;
use App\Helpers\Upload;
use App\Models\Repository\PostTable;

$id = (int) $params['id'];
$slug = $params['slug'];
$pdo = Connection::getPDO();

$table = new PostTable($pdo);
$post = $table->findPost($id);

if ($post->getSlug() !== $slug) {
    $url = $router->url('post', ['slug' => $post->getSlug(), 'id' => $id]);
    http_response_code(301);
    header('Location: ' . $url);
    exit();
}

$table->hydratePost($post);

$title = "Article {$post->getName()}";

?>

<h1><?= e($post->getName()) ?></h1>
<p><?= $post->getFormatDate() ?></p>
<?php foreach ($post->getCategories() as $k => $category): ?>
    <?php if ($k > 0) : ?>
        ,
    <?php endif ?>

    <a href="<?= $router->url('category', ['id' => $category->getId(), 'slug' => $category->getSlug()]) ?>">


        <?= $category->getName() ?></a>
<?php endforeach ?>
<div class="text-center mb-4">
    <?= Upload::viewImage($post->getImage(), 'img-fluid big-image') ?>
</div>

<p><?= $post->getFormatedContent() ?></p>