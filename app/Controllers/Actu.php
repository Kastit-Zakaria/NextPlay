<?php

namespace App\Controllers;

class Actu extends BaseController {

    public function index() {
        $actuModel = new \App\Models\ActuModel();
        $commentaireModel = new \App\Models\CommentaireModel();
        $userId = session()->get('user')->id;

        $data['actus'] = $actuModel->getActusWithStats($userId);

        $data['commentaires'] = $commentaireModel
                ->select('commentaires.*, users.firstname')
                ->join('users', 'commentaires.id_user = users.id')
                ->orderBy('commentaires.created_at', 'ASC')
                ->findAll();

        return view('actu/index', $data);
    }

    public function add() {
        $actuModel = new \App\Models\ActuModel();
        $params = $this->request->getPost();
        $params['id_user'] = session()->get('user')->id;
        $params['created_at'] = date('Y-m-d H:i:s');

        $file = $this->request->getFile('userfile');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/', $newName);
            $params['image'] = $newName;
        }

        $actuModel->insert($params);
        return redirect()->to('/actu');
    }

    public function edit() {
        $actuModel = new \App\Models\ActuModel();
        $params = $this->request->getPost();
        $actuModel->update($params['id'], $params);
        return redirect()->to('/actu');
    }

    public function delete($id) {
        $actuModel = new \App\Models\ActuModel();
        $actuModel->update($id, ['visible' => 0]);
        return redirect()->to('/actu');
    }
}
