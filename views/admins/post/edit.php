<?php

use App\HTML\Form;
use App\Database\Connection;
use App\Helpers\Upload;
use App\Helpers\Session;
use App\Models\Repository\PostTable;
use App\Helpers\Hydrator;
use App\Models\Repository\CategoryTable;
use App\Validators\PostValidator;

$link = $router->url('admin_posts');

$id = (int) $params['id'];
$pdo = Connection::getPDO();

$table = new PostTable($pdo);
$post = $table->findPost($id);

$table->hydratePost($post);
$categoryTable = new CategoryTable($pdo);
$categories = $categoryTable->listCategorie();

$errors = [];

if (!empty($_POST)) {
    //dd($post->getId());
    //dd($categories);

    $data = $_POST + ['categories_id' => []] + $_FILES;

    $v = new PostValidator($data, $table, $categories, $post->getId());

    if ($v->validate()) {
        Hydrator::hydrate($post, $data, ['name', 'slug', 'content', 'created_at', 'image']);
        $idCategories = array_values(array_unique(
            array_filter(array_map('intval', $data['categories_id']), fn($v) => $v > 0)
        ));

        $request = $table->updatePost($post, $idCategories);
        //dd($request);
        if ($request) {
            Session::setFlash('success', "L’article #{$id} a bien été mis à jour ✅");

            if (is_array($data['image']) && $data['image']['size'] > 0) {
                $path = Upload::save($data['image'], $post->getImage());
            }
        } else {
            Session::setFlash('danger', "Une erreur est survenue lors de la mise à jour de l’article #{$id}.");
        }

        $table->hydratePost($post);
    } else {
        Session::setFlash('danger', "Impossible de mettre à jour l’article #{$id}.");
        $errors = $v->errors();
    }
}

$form = new Form($post, $errors);





?>

<?php require 'form.php';
