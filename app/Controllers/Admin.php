<?php

namespace App\Controllers;

class Admin extends BaseController {

    public function index() {
        $user = session()->get('user');
        if (!$user || $user->role != 'admin') {
            return redirect()->to('/');
        }

        $userModel = new \App\Models\UserModel();
        $gameModel = new \App\Models\GameModel();
        $articleModel = new \App\Models\ArticleModel();
        $actuModel = new \App\Models\ActuModel();

        $data['users'] = $userModel->findAll();

        $data['games'] = $gameModel
                ->select('games.*, users.firstname, users.lastname')
                ->join('users', 'games.id_user = users.id')
                ->where('games.visible', 1)
                ->findAll();

        $data['articles'] = $articleModel
                ->select('articles.*, users.firstname, users.lastname')
                ->join('users', 'articles.id_user = users.id')
                ->where('articles.visible', 1)
                ->findAll();

        $data['actus'] = $actuModel
                ->select('actus.*, users.firstname, users.lastname')
                ->join('users', 'actus.id_user = users.id')
                ->where('actus.visible', 1)
                ->findAll();

        $data['stats_users'] = $userModel
                ->select("date_format(created_at, '%Y-%m-%d') as mois, count(*) as total")
                ->where('visible', 1)
                ->groupBy('mois')
                ->orderBy('mois', 'ASC')
                ->findAll();

        return view('admin/index', $data);
    }

    public function deleteGame($id) {
        $gameModel = new \App\Models\GameModel();
        $gameModel->update($id, ['visible' => 0]);
        return redirect()->to('/admin');
    }

    public function deleteArticle($id) {
        $articleModel = new \App\Models\ArticleModel();
        $articleModel->update($id, ['visible' => 0]);
        return redirect()->to('/admin');
    }

    public function deleteActu($id) {
        $actuModel = new \App\Models\ActuModel();
        $actuModel->update($id, ['visible' => 0]);
        return redirect()->to('/admin');
    }

    public function toggleUser($id) {
        $userModel = new \App\Models\UserModel();
        $userCible = $userModel->find($id);
        if ($userCible->visible == 1) {
            $userModel->update($id, ['visible' => 0]);
            echo 'desactive';
        } else {
            $userModel->update($id, ['visible' => 1]);
            echo 'reactive';
        }
    }
}
