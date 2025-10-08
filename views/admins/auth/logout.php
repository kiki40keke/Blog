<?php

use App\Helpers\Session;

unset($_SESSION['user']);

Session::setFlash('success', 'Vous êtes bien déconnecté.');
header('Location: /login');
exit;
