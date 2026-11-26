<?php

namespace App\Models;

use CodeIgniter\Model;

class BadgeModel extends Model {

    protected $table = 'badges';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Models\Badge::class;
    protected $allowedFields = ['label', 'icon_path', 'visible'];

    public function getBadgesByUser($id) {
        return $this->db->query("
            select badges.*, users_badges.unlocked_at
            from users_badges
            join badges on users_badges.id_badge = badges.id
            where users_badges.id_user = $id
        ")->getResult();
    }

    public function getCurrentBadgeForUser($userId) {
        return $this->db->query("
            select badges.* from users_badges
            join badges on users_badges.id_badge = badges.id
            where users_badges.id_user = $userId
            order by users_badges.id_badge desc limit 1
        ")->getRow();
    }

    public function unlockBadge($userId, $badgeId) {
        $deja = $this->db->table('users_badges')
                ->where('id_user', $userId)
                ->where('id_badge', $badgeId)
                ->countAllResults();
        if ($deja == 0) {
            $this->db->table('users_badges')->insert([
                'id_user' => $userId,
                'id_badge' => $badgeId,
                'unlocked_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
