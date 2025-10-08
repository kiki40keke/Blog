<?php

use App\HTML\Form;
use App\Database\Connection;
use App\Models\Post;
use App\Helpers\Date;
use App\Helpers\Upload;
use App\Helpers\Session;
use App\Models\Repository\PostTable;
use App\Helpers\Hydrator;
use App\Models\Repository\CategoryTable;
use App\Validators\PostValidator;

$link = $router->url('admin_posts');

$pdo = Connection::getPDO();

$errors = [];
$post = new Post();
$post->setCreated_at(date('Y-m-d H:i:s'));
$categoryTable = new CategoryTable($pdo);
$categories = $categoryTable->listCategorie();
//dd($categories);
if (!empty($_POST)) {

    $table = new PostTable($pdo);
    $data = $_POST + ['categories_id' => []] + $_FILES;

    $v = new PostValidator($data, $table, $categories, $post->getId());

    if ($v->validate()) {

        $data['created_at'] = Date::normalizeCreatedAt($data['created_at']);
        Hydrator::hydrate($post, $data, ['name', 'slug', 'content', 'created_at', 'image']);
        $idCategories = array_values(array_unique(
            array_filter(array_map('intval', $data['categories_id']), fn($v) => $v > 0)
        ));

        $id = $table->insertPost($post, $idCategories);
        if ($id > 0) {
            Session::setFlash('success', 'L’article a bien été créé ✅');
            if (is_array($data['image']) && $data['image']['size'] > 0) {
                $path = Upload::save($data['image'], $post->getImage());
            }
        } else {
            Session::setFlash('danger', "Une erreur est survenue lors de la création de l’article.");
        }

        header('Location: ' . $link);
        exit;
    } else {
        $errors = $v->errors();
    }
}

$form = new Form($post, $errors);
?>

<h1 class="text-center">Enregistrement </h1>



<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        Remplissez correctement le formulaire
    </div>
<?php endif ?>
<?php require 'form.php';
