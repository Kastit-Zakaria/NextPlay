<?php

namespace App\Models;

use CodeIgniter\Model;

class LikeModel extends Model {

    protected $table = 'likes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Models\Like::class;
    protected $allowedFields = ['id_user', 'id_actu', 'created_at'];
}
