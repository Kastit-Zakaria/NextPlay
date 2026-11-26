<?php

namespace App\Controllers;

class Profil extends BaseController {

    public function index() {
        return view('profil/index');
    }

    public function uploadAvatar() {
        $file = $this->request->getFile('userfile');
        $newName = $file->getRandomName();
        $file->move(ROOTPATH . 'public/upl
        $userModel = new \App\Modoads/', $newName);

        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user')->id;
        $userModel->update($userId, ['avatar' => $newName]);   
        $user = $userModel->find($userId);
        session()->set('user', $user);

        return redirect()->to('/profil');
    }

    public function update() {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user')->id;
        $params = $this->request->getPost();
        $userModel->update($userId, $params);
        $user = $userModel->find($userId);
        session()->set('user', $user);
        return redirect()->to('/profil');
    }

    public function updatePassword() {
        $params = $this->request->getPost();
        $pwd = $params['pwd'];
        $hashedPwd = password_hash($pwd, PASSWORD_BCRYPT);
        $userModel = new \App\Models\UserModel();
        $userModel->update(session()->get('user')->id, ['password' => $hashedPwd]);
        return redirect()->to('/profil');
    }

    public function show($id) {
        $userModel = new \App\Models\UserModel();
        $gameModel = new \App\Models\GameModel();
        $actuModel = new \App\Models\ActuModel();
        $badgeModel = new \App\Models\BadgeModel();

        $data['membre'] = $userModel->find($id);
        $data['games'] = $gameModel->where('id_user', $id)->where('visible', 1)->findAll();
        $data['actus'] = $actuModel->getActusByUser($id);
        $data['badges'] = $badgeModel->getBadgesByUser($id);

        return view('profil/show', $data);
    }

    public function desactivate() {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user')->id;
        $userModel->update($userId, ['visible' => 0]);
        session()->destroy();
        return redirect()->to('/');
    }
}
