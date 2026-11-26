<?php

namespace App\Controllers;

class Article extends BaseController {

    public function index() {
        $articleModel = new \App\Models\ArticleModel();

        $data['articles'] = $articleModel
                ->select('articles.*, users.firstname, users.lastname')
                ->join('users', 'articles.id_user = users.id')
                ->where('articles.visible', 1)
                ->orderBy('articles.created_at', 'DESC')
                ->findAll();

        return view('article/index', $data);
    }

    public function add() {
        $articleModel = new \App\Models\ArticleModel();
        $params = $this->request->getPost();
        $params['id_user'] = session()->get('user')->id;
        $params['created_at'] = date('Y-m-d H:i:s');

        $file = $this->request->getFile('userfile');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/', $newName);
            $params['cover_image'] = $newName;
        }

        $articleModel->insert($params);
        return redirect()->to('/article');
    }

    public function edit() {
        $articleModel = new \App\Models\ArticleModel();
        $params = $this->request->getPost();
        $articleModel->update($params['id'], $params);
        return redirect()->to('/article');
    }

    public function delete($id) {
        $articleModel = new \App\Models\ArticleModel();
        $articleModel->update($id, ['visible' => 0]);
        return redirect()->to('/article');
    }
}
