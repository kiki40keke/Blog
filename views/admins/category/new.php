<?php

use App\HTML\Form;
use App\Database\Connection;
use App\Helpers\Session;
use App\Helpers\Hydrator;
use App\Models\Category;
use App\Models\Repository\CategoryTable;
use App\Validators\CategoryValidator;

$link = $router->url('admin_categories');


$errors = [];
$category = new Category();

if (!empty($_POST)) {
    //dd($post->getId());
    $pdo = Connection::getPDO();

    $table = new CategoryTable($pdo);

    $v = new CategoryValidator($_POST, $table);

    if ($v->validate()) {

        //dd($created_at);

        Hydrator::hydrate($category, $_POST, ['name', 'slug']);

        $id = $table->insertCategory($category);
        // dd($id);
        Session::setFlash('success', 'la categorie a bien été créé ✅');
        header('Location: ' . $link);
        exit;
    } else {
        $errors = $v->errors();
    }
}

$form = new Form($category, $errors);
?>

<h1 class="text-center">Enregistrement </h1>



<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        c'est pas enregistrer
    </div>
<?php endif ?>
<?php require 'form.php';
