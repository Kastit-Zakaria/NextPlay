<?php

namespace App\Controllers;

class Home extends BaseController {

    public function index() {
        $gameModel = new \App\Models\GameModel();
        $articleModel = new \App\Models\ArticleModel();
        $actuModel = new \App\Models\ActuModel();
        $userId = session()->get('user')->id;

        $data['games'] = $gameModel
                ->select('games.*, categories.label as category_label')
                ->join('categories', 'games.id_category = categories.id', 'left')
                ->where('games.id_user', $userId)
                ->where('games.visible', 1)
                ->findAll();

        $data['articles'] = $articleModel
                ->where('id_user', $userId)
                ->where('visible', 1)
                ->findAll();

        $data['actus'] = $actuModel
                ->where('id_user', $userId)
                ->where('visible', 1)
                ->findAll();

        return view('home/index', $data);
    }
}
