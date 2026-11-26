<?php

namespace App\Models;

use CodeIgniter\Model;

class ChallengeModel extends Model {

    protected $table = 'challenges';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Models\Challenge::class;
    protected $allowedFields = ['id_sender', 'id_receiver', 'id_game', 'description', 'status', 'created_at', 'proof_sender', 'proof_receiver', 'signalement', 'visible', 'id_winner'];

    public function getChallengesForUser($userId) {
        return $this->db->query("
            select challenges.*, u1.firstname as sender_firstname, u1.lastname as sender_lastname,
            u2.firstname as receiver_firstname, u2.lastname as receiver_lastname,
            games.title as game_title
            from challenges
            join users u1 on challenges.id_sender = u1.id
            join users u2 on challenges.id_receiver = u2.id
            join games on challenges.id_game = games.id
            where (challenges.id_sender = $userId OR challenges.id_receiver = $userId)
            and challenges.visible = 1
            order by challenges.created_at desc
        ")->getResult();
    }

    public function countWins($winner) {
        return $this->db->query("
            select count(*) as total from challenges where id_winner = $winner
        ")->getRow()->total;
    }
}
