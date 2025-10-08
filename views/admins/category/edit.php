<?php

use App\HTML\Form;
use App\Database\Connection;
use App\Helpers\Session;
use App\Models\Repository\CategoryTable;
use App\Helpers\Hydrator;
use App\Validators\CategoryValidator;
use App\Validators\PostValidator;

$link = $router->url('admin_categories');

$id = (int) $params['id'];
$pdo = Connection::getPDO();

$table = new CategoryTable($pdo);
$category = $table->findCategory($id);
$errors = [];
if (!empty($_POST)) {
    $v = new CategoryValidator($_POST, $table, $category->getId());
    if ($v->validate()) {
        Hydrator::hydrate($category, $_POST, ['name', 'slug']);

        $table->updateCategory($category);
        Session::setFlash('success', "L’article #{$id} a bien été mis à jour ✅");
    } else {
        Session::setFlash('danger', "Impossible de mettre à jour l’article #{$id}.");
        $errors = $v->errors();
    }
}
$form = new Form($category, $errors);

?>
<?php if ($message = Session::getFlash('success')): ?>
    <div class="alert alert-success">
        <?= $message ?>
    </div>
<?php endif ?>
<?php if ($msg = Session::getFlash('danger')): ?>
    <div class="alert alert-danger"><?= $msg ?></div>
<?php endif; ?>
<?php require 'form.php';
