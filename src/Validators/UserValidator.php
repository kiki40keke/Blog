<?php

namespace App\Validators;

use App\Models\Repository\UserTable;
use App\Models\User;

class UserValidator extends ValidatorBase
{
    public function __construct(array $data, UserTable $table)
    {
        parent::__construct($data, $table);

        $v = $this->validator;

        $v->labels([
            'username'       => 'Nom d\'utilisateur',
            'password'       => 'Mot de passe',
        ]);

        $v->rule('required', ['username', 'password']);
        $v->rule('validLogin', 'login', 'username', 'password')
            ->message('Pseudo ou mot de passe incorrect.');
    }
}
