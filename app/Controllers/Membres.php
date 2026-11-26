<?php

namespace App\Controllers;

class Membres extends BaseController {

    public function index() {
        $userModel = new \App\Models\UserModel();
        $gameModel = new \App\Models\GameModel();
        
        $data['membres'] = $userModel->where('visible', 1)->findAll();
        $data['games'] = $gameModel->where('id_user', session()->get('user')->id)->where('visible', 1)->findAll();
        return view('membres/index', $data);
    }
}
