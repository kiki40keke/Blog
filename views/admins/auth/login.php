<?php

use App\Auth\Auth;
use App\HTML\Form;
use App\Database\Connection;
use App\Models\User;
use App\Helpers\Session;
use App\Models\Repository\UserTable;
use App\Validators\UserValidator;

Auth::requireGuest();


$pdo = Connection::getPDO();
$user = new User();
$errors = [];

if (!empty($_POST)) {
    $table = new UserTable($pdo);
    $data = $_POST;
    $v = new UserValidator($data, $table);
    $user->setUsername($data['username']);

    if ($v->validate()) {
        $find = $table->findUser($data['username']);
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'       => $find->getId(),
            'username' => $find->getUsername()
        ];
        Session::setFlash('success', 'Bienvenue ' . $find->getUsername());
        header('Location: ' . $router->url('admin_posts'));
        exit;
    } else {
        $errors = $v->errors();
    }
}
$form = new Form($user, $errors);
?>

<?php if (!empty($errors['login'])): ?>
    <div class="alert alert-danger">
        <?= implode('<br>', $errors['login']) ?>
    </div>
<?php endif ?>

<form action="" method="post">
    <?= $form->input('username', 'Nom', 'text'); ?>
    <?= $form->input('password', 'Mot de passe', 'password'); ?>
    <input type="hidden" name="login" value="1">

    <?= $form->button('Se connecter') ?>
</form>