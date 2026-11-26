<?php

namespace App\Controllers;

class Challenge extends BaseController {

    public function index() {
        $challengeModel = new \App\Models\ChallengeModel();
        $badgeModel = new \App\Models\BadgeModel();
        $userId = session()->get('user')->id;

        $data['challenges'] = $challengeModel->getChallengesForUser($userId);
        $data['mon_badge'] = $badgeModel->getCurrentBadgeForUser($userId);
        $data['statusClass'] = [
            'en attente' => 'bg-warning text-dark',
            'accepté' => 'bg-success',
            'refusé' => 'bg-danger',
            'terminé' => 'bg-primary'
        ];

        return view('challenge/index', $data);
    }

    public function send() {
        $challengeModel = new \App\Models\ChallengeModel();
        $params = $this->request->getPost();
        $params['id_sender'] = session()->get('user')->id;
        $params['status'] = 'en attente';
        $params['created_at'] = date('Y-m-d H:i:s');
        $challengeModel->insert($params);
        return redirect()->to('/challenge');
    }

    public function accept($id) {
        $challengeModel = new \App\Models\ChallengeModel();
        $challengeModel->update($id, ['status' => 'accepté']);
        return redirect()->to('/challenge');
    }

    public function refuse($id) {
        $challengeModel = new \App\Models\ChallengeModel();
        $challengeModel->update($id, ['status' => 'refusé']);
        return redirect()->to('/challenge');
    }

    public function delete($id) {
        $challengeModel = new \App\Models\ChallengeModel();
        $challengeModel->update($id, ['visible' => 0]);
        return redirect()->to('/challenge');
    }

    public function uploadProof($id) {
        $challengeModel = new \App\Models\ChallengeModel();
        $userId = session()->get('user')->id;
        $challenge = $challengeModel->find($id);

        $file = $this->request->getFile('proof');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/', $newName);

            if ($challenge->id_sender == $userId) {
                $challengeModel->update($id, ['proof_sender' => $newName]);
            } else {
                $challengeModel->update($id, ['proof_receiver' => $newName]);
            }
        }
        return redirect()->to('/challenge');
    }

    public function terminer($id) {
        $challengeModel = new \App\Models\ChallengeModel();
        $badgeModel = new \App\Models\BadgeModel();
        $userId = session()->get('user')->id;
        $challenge = $challengeModel->find($id);

        if ($challenge->id_sender == $userId) {
            $winner = $challenge->id_receiver;
        } else {
            $winner = $challenge->id_sender;
        }
        $challengeModel->update($id, [
            'status' => 'terminé',
            'id_winner' => $winner
        ]);
        $wins = $challengeModel->countWins($winner);
        $max = min($wins, 5);
        for ($i = 1; $i <= $max; $i++) {
            $badgeModel->unlockBadge($winner, $i);
        }

        return redirect()->to('/challenge');
    }
}
