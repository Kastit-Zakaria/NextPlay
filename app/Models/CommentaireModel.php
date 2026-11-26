<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentaireModel extends Model {

    protected $table = 'commentaires';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Models\Commentaire::class;
    protected $allowedFields = ['id_user', 'id_actu', 'content', 'created_at'];
}
