<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model {

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Models\User::class;
    protected $allowedFields = ['lastname', 'firstname', 'email', 'password', 'role', 'avatar', 'bio', 'created_at', 'visible'];
}
