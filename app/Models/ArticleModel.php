<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model {

    protected $table = 'articles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Models\Article::class;
    protected $allowedFields = ['id_user', 'game', 'subject', 'content', 'cover_image', 'created_at', 'visible'];
}
