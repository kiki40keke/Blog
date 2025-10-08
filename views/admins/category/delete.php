<?php

use App\Database\Connection;
use App\Helpers\Session;
use App\Models\Repository\CategoryTable;

$link = $router->url('admin_categories');

$id = (int) $params['id'];
$pdo = Connection::getPDO();

$table = new CategoryTable($pdo);
$table->deleteCategory($id);
Session::setFlash('success', "La categorie #{$id} a été supprimé 🗑️");
http_response_code(301);
header('Location: ' . $link);
exit();
