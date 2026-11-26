<?php

namespace App\Controllers;

class Like extends BaseController {

    public function toggle($id_actu) {
        $likeModel = new \App\Models\LikeModel();
        $userId = session()->get('user')->id;

        $like = $likeModel->where('id_user', $userId)->where('id_actu', $id_actu)->first();

        if ($like) {
            $likeModel->delete($like->id);
            echo 'unlike';
        } else {
            $likeModel->insert([
                'id_user' => $userId,
                'id_actu' => $id_actu,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            echo 'like';
        }
    }
}
