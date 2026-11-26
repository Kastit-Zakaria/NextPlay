<?php

namespace App\Models;

use CodeIgniter\Model;

class ActuModel extends Model {

    protected $table = 'actus';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Models\Actu::class;
    protected $allowedFields = ['id_user', 'game', 'type', 'content', 'image', 'created_at', 'visible'];

    public function getActusWithStats($userId) {
        return $this->db->query("
            select actus.*, users.firstname, users.lastname, users.avatar,
            (select count(*) from likes where likes.id_actu = actus.id) as nb_likes,
            (select count(*) from likes where likes.id_actu = actus.id and likes.id_user = $userId) as user_liked,
            (select count(*) from commentaires where commentaires.id_actu = actus.id) as nb_commentaires
            from actus
            join users on actus.id_user = users.id 
            where actus.visible = 1     
            order by actus.created_at desc
        ")->getResult();
    }

    public function getActusByUser($id) {
        return $this->db->query("
            select actus.*, users.firstname, users.lastname, users.avatar
            from actus
            join users on actus.id_user = users.id
            where actus.id_user = $id and actus.visible = 1
            order by actus.created_at desc
        ")->getResult();
    }
}
