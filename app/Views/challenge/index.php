<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>MonJeu</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb with-sidebar">
        <?php echo view('templates/navbar'); ?>
        <div class="container mt-4">
            <h2>🎖️Mon rang</h2>
            <?php if ($mon_badge) { ?>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="http://localhost/MonJeu/public/img/<?php echo $mon_badge->icon_path; ?>" width="100"/>
                </div>
            <?php } else { ?>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <p>Pas encore de badges gagnés.</p>
                </div>
            <?php } ?>
            <h2 class="mb-4">⚔️ Mes challenges</h2>  
            <a href="http://localhost/MonJeu/membres" class="btn btn-warning btn-sm">⚔️ Défier un membre</a> <p></p>
            <?php foreach ($challenges as $challenge): ?>
                <div class="card mb-3" style="border-radius: 15px;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <h5 class="mb-1"><?php echo $challenge->game_title; ?></h5>
                                <small class="text-muted"> créé le : <?php echo $challenge->created_at; ?></small>
                            </div>
                            <div class="col-md-3 text-center">
                                <small>De</small><br>
                                <strong><?php echo $challenge->sender_firstname . ' ' . $challenge->sender_lastname; ?>
                                    <?php if ($challenge->id_winner == $challenge->id_sender) { ?>🏆<?php } ?>
                                </strong>
                                <?php if ($challenge->proof_sender != null) { ?>
                                    <a href="http://localhost/MonJeu/public/uploads/<?php echo $challenge->proof_sender; ?>" target="_blank">
                                        <img src="http://localhost/MonJeu/public/uploads/<?php echo $challenge->proof_sender; ?>" width="60" height="60" class="rounded mt-1" style="object-fit: cover;">
                                    </a>
                                <?php } ?>
                            </div>
                            <div class="col-md-1 text-center">
                                <span style="font-size: 1.5rem;">⚔️</span>
                            </div>
                            <div class="col-md-3 text-center">
                                <small class="text-muted">Contre</small><br>
                                <strong><?php echo $challenge->receiver_firstname . ' ' . $challenge->receiver_lastname; ?>
                                    <?php if ($challenge->id_winner == $challenge->id_receiver) { ?>🏆<?php } ?></strong>
                                <?php if ($challenge->proof_receiver) { ?>
                                    <br>
                                    <a href="http://localhost/MonJeu/public/uploads/<?php echo $challenge->proof_receiver; ?>" target="_blank">
                                        <img src="http://localhost/MonJeu/public/uploads/<?php echo $challenge->proof_receiver; ?>" width="60" height="60" class="rounded mt-1" style="object-fit: cover;">
                                    </a>
                                <?php } ?>
                            </div>
                            <div class="col-md-2 text-center">
                                <span class="badge <?php echo $statusClass[$challenge->status]; ?>">
                                    <?php echo $challenge->status; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex gap-2 flex-wrap">
                        <button class="btn btn-info btn-sm" onclick="readChallenge('<?php echo $challenge->game_title; ?>', '<?php echo addslashes($challenge->description); ?>')">Lire le défi</button>

                        <?php if ($challenge->id_receiver == session()->get('user')->id && $challenge->status == 'en attente'): ?>
                            <form action="http://localhost/MonJeu/challenge/accept/<?php echo $challenge->id; ?>" method="POST">
                                <button type="submit" class="btn btn-success btn-sm">Accepter</button>
                            </form>
                            <form action="http://localhost/MonJeu/challenge/refuse/<?php echo $challenge->id; ?>" method="POST">
                                <button type="submit" class="btn btn-danger btn-sm">Refuser</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($challenge->status == 'accepté' && !$challenge->proof_sender && !$challenge->proof_receiver): ?>
                            <button class="btn btn-secondary btn-sm" onclick="$('#proofForm_<?php echo $challenge->id; ?>').toggle()">Déposer une preuve</button>
                            <div id="proofForm_<?php echo $challenge->id; ?>" style="display:none; width:100%;" class="mt-2">
                                <form action="http://localhost/MonJeu/challenge/uploadProof/<?php echo $challenge->id; ?>" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                                    <input class="form-control form-control-sm" type="file" name="proof">
                                    <button type="submit" class="btn btn-sm btn-primary">Envoyer</button>
                                </form>
                            </div>
                        <?php endif; ?>

                        <?php if ($challenge->status == 'accepté'): ?>
                            <?php if ($challenge->id_sender == session()->get('user')->id && $challenge->proof_receiver): ?>
                                <form action="http://localhost/MonJeu/challenge/terminer/<?php echo $challenge->id; ?>" method="POST">
                                    <button type="submit" class="btn btn-success btn-sm">Valider</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($challenge->id_receiver == session()->get('user')->id && $challenge->proof_sender): ?>
                                <form action="http://localhost/MonJeu/challenge/terminer/<?php echo $challenge->id; ?>" method="POST">
                                    <button type="submit" class="btn btn-success btn-sm">Valider</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if (($challenge->id_sender == session()->get('user')->id || $challenge->status == 'accepté') && $challenge->status != 'terminé'): ?>
                            <form action="http://localhost/MonJeu/challenge/delete/<?php echo $challenge->id; ?>" method="POST">
                                <button type="submit" class="btn btn-danger btn-sm">Abandonner</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>

        <!-- MODAL LIRE CHALLENGE -->
        <div class="modal fade" id="readChallengeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="readChallengeGame"></h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <span><strong>Description du défi :</strong></span><br>
                        <p id="readChallengeDescription" style="word-wrap: break-word; overflow-wrap: break-word;"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function readChallenge(game, description) {
            $('#readChallengeGame').text(game);
            $('#readChallengeDescription').text(description);
            $('#readChallengeModal').modal('show');
        }
    </script>
</body>
</html>