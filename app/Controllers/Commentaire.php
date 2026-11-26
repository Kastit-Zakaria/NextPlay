<?php

namespace App\Controllers;

class Commentaire extends BaseController {

    public function add() {
        $commentaireModel = new \App\Models\CommentaireModel();
        $params = $this->request->getPost();
        $params['id_user'] = session()->get('user')->id;
        $params['created_at'] = date('Y-m-d H:i:s');
        $commentaireModel->insert($params);
        return redirect()->to('/actu');
    }
}
