<?php

namespace App\Controllers;

class Game extends BaseController {

    public function index() {
        $gameModel = new \App\Models\GameModel();
        $categoryModel = new \App\Models\CategoryModel();
        $userId = session()->get('user')->id;

        $data['games'] = $gameModel
                ->where('id_user', $userId)
                ->where('visible', 1)
                ->findAll();

        $data['categories'] = $categoryModel->findAll();

        return view('game/index', $data);
    }

    public function add() {
        $gameModel = new \App\Models\GameModel();
        $params = $this->request->getPost();
        $params['id_user'] = session()->get('user')->id;

        $file = $this->request->getFile('userfile');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/', $newName);
            $params['cover_image'] = $newName;
        }

        $gameModel->insert($params);
        return redirect()->to('/game');
    }

    public function edit() {
        $gameModel = new \App\Models\GameModel();
        $params = $this->request->getPost();
        $gameModel->update($params['id'], $params);
        return redirect()->to('/game');
    }

    public function delete($id) {
        $gameModel = new \App\Models\GameModel();
        $gameModel->update($id, ['visible' => 0]);
        return redirect()->to('/game');
    }
}
