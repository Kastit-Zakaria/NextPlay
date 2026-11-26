<?php

namespace App\Models;

use CodeIgniter\Model;

class GameModel extends Model
{
    protected $table      = 'games';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = \App\Models\Game::class;
    protected $allowedFields = ['id_user', 'id_category', 'title', 'platform', 'cover_image', 'status', 'is_favorite', 'visible'];
}