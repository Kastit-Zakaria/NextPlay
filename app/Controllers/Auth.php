<?php

namespace App\Controllers;

class Auth extends BaseController {

    public function index() {
        return view('auth/index');
    }

    public function register() {
        $userModel = new \App\Models\UserModel();
        $params = $this->request->getPost();
        $pwd = $params['pwd'];
        $hashedPwd = password_hash($pwd, PASSWORD_BCRYPT);
        $params['password'] = $hashedPwd;
        $params['created_at'] = date('Y-m-d H:i:s');
        $file = $this->request->getFile('userfile');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/', $newName);
            $params['avatar'] = $newName;
        } else {
            $params['avatar'] = 'default_avatar.png';
        }
        unset($params['pwd']);
        $userModel->insert($params);
        
        $auth = new \App\Models\Authenticator();
        $auth->authenticate($params['email'], $pwd);
        return redirect()->to('/home');
    }

    public function loginAjax() {
        $params = $this->request->getPost();
        $auth = new \App\Models\Authenticator();
        $user = $auth->authenticate($params['email'], $params['pwd']);
        if ($user) {
            echo 'ok';
        } else {
            echo 'error';
        }
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/');
    }
}
