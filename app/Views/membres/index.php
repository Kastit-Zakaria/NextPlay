<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>MonJeu - Membres</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb with-sidebar">
        <?php echo view('templates/navbar'); ?>

        <div class="container mt-4">
            <div class="row">
                <?php foreach ($membres as $membre): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card text-center" style="border-radius: 15px;">
                            <div class="card-body">
                                <img src="<?php echo $membre->avatar ? 'http://localhost/MonJeu/public/uploads/' . $membre->avatar : 'http://localhost/MonJeu/public/img/default_avatar.png'; ?>" class="rounded-circle mb-3" width="80" height="80" style="object-fit: cover;"/>
                                <h5 class="card-title"><?php echo $membre->firstname . ' ' . $membre->lastname; ?></h5>
                                <?php if($membre->bio): ?>
                                    <p class="text-muted small"><?php echo substr($membre->bio, 0, 60) . (strlen($membre->bio) > 60 ? '...' : ''); ?></p>
                                <?php endif; ?>
                            </div>
                            <?php if ($membre->id != session()->get('user')->id): ?>
                                <div class="card-footer d-flex gap-2 justify-content-center">
                                    <button class="btn btn-warning btn-sm" onclick="defier(<?php echo $membre->id; ?>, '<?php echo $membre->firstname; ?>')">⚔️ Défier</button>
                                    <a href="http://localhost/MonJeu/profil/show/<?php echo $membre->id; ?>" class="btn btn-success btn-sm">👤 Voir profil</a>
                                </div>
                            <?php else: ?>
                                <div class="card-footer text-center">
                                    <span class="badge bg-primary">C'est vous !</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- MODAL DEFIER -->
        <div class="modal fade" id="defierModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">⚔️ Défier <span id="defierName"></span></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="defierForm" action="http://localhost/MonJeu/challenge/send" method="POST">
                            <input type="hidden" name="id_receiver" id="defierId">
                            <div class="mb-3">
                                <label class="form-label fw-bold">🎮 Choisis un jeu :</label>
                                <select class="form-select" name="id_game">
                                    <?php foreach ($games as $game): ?>
                                        <option value="<?php echo $game->id; ?>"><?php echo $game->title; ?> — <?php echo $game->platform; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">📝 Décris ton défi :</label>
                                <textarea class="form-control" name="description" rows="4" placeholder="Ex: Je te défie de finir ce jeu avant moi, le premier qui termine gagne !"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-warning" onclick="sendDefierForm()">⚔️ Lancer le défi !</button>
                    </div>
                </div>
            </div>
        </div>

        </div><!-- fin de lamargin left -->

        <script>
        function defier(id, firstname){
            $('#defierId').val(id);
            $('#defierName').text(firstname);
            $('#defierModal').modal('show');
        }

        function sendDefierForm(){
            $('#defierForm').submit();
        }
        </script>
    </body>
</html>