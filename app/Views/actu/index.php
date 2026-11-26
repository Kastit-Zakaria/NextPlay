<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>MonJeu</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb with-sidebar">
        <?php echo view('templates/navbar'); ?>
        <div class="container mt-4">
            <div class="d-flex gap-3 mb-4">
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addActuModal">
                    Nouveau post
                </button> 
                <input class="form-control" type="text" id="searchActu" placeholder="🔍 Rechercher une actualité...">
            </div>

            <div class="row">
                <?php foreach ($actus as $actu) { ?>
                    <div class="col-md-4 mb-4">
                        <div class="card" style="border-radius: 15px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="<?php echo $actu->avatar ? 'http://localhost/MonJeu/public/uploads/' . $actu->avatar : 'http://localhost/MonJeu/public/img/default_avatar.png'; ?>" class="rounded-circle" width="50" height="50"/>
                                    <div>
                                        <strong><?php echo $actu->firstname . ' ' . $actu->lastname; ?></strong><br>
                                        <small class="text-muted"><?php echo $actu->created_at; ?></small>
                                    </div>
                                </div>
                                <span class="badge bg-primary mb-2"><?php echo $actu->type; ?></span>
                                <h5><?php echo $actu->game; ?></h5>
                                <p style="word-wrap: break-word; overflow-wrap: break-word;"><?php echo substr($actu->content, 0, 120); ?></p>
                                <?php if ($actu->image) { ?>
                                    <img src="http://localhost/MonJeu/public/uploads/<?php echo $actu->image; ?>" class="img-fluid rounded mb-3" style="max-height: 400px; width: 100%; object-fit: cover;">
                                <?php } ?>

                                <!-- like et com -->
                                <div class="d-flex align-items-center gap-3 mt-2">
                                    <span id="heart_<?php echo $actu->id; ?>" onclick="toggleLike(<?php echo $actu->id; ?>)" style="cursor: pointer; font-size: 1.2rem;">
                                        <?php echo $actu->user_liked ? '❤️' : '🤍'; ?>
                                        <span id="likes_<?php echo $actu->id; ?>"><?php echo $actu->nb_likes; ?></span>
                                    </span>
                                    <span onclick="toggleComments(<?php echo $actu->id; ?>)" style="cursor: pointer; font-size: 1.2rem;">
                                        💬 <?php echo $actu->nb_commentaires; ?>
                                    </span>
                                </div>
                                <!-- écrire un comm -->
                                <div id="comments_<?php echo $actu->id; ?>" style="display:none;" class="mt-3">
                                    <?php foreach ($commentaires as $commentaire) { ?>
                                        <?php if ($commentaire->id_actu == $actu->id) { ?>
                                            <div class="d-flex gap-2 mb-2">
                                                <strong><?php echo $commentaire->firstname; ?></strong>
                                                <span><?php echo $commentaire->content; ?></span>
                                            </div>
                                        <?php } ?>
                                    <?php } ?>
                                    <form action="http://localhost/MonJeu/commentaire/add" method="POST" class="mt-2">
                                        <input type="hidden" name="id_actu" value="<?php echo $actu->id; ?>">
                                        <div class="d-flex gap-2">
                                            <input class="form-control form-control-sm" type="text" name="content" placeholder="Écrire un commentaire...">
                                            <button type="submit" class="btn btn-sm btn-primary">Envoyer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <?php if ($actu->id_user == session()->get('user')->id) { ?>
                                <div class="card-footer d-flex gap-2">
                                    <button class="btn btn-warning btn-sm" onclick="editActu('<?php echo $actu->id; ?>', '<?php echo $actu->game; ?>', '<?php echo $actu->type; ?>', '<?php echo addslashes($actu->content); ?>')">Modifier</button>
                                    <form action="http://localhost/MonJeu/actu/delete/<?php echo $actu->id; ?>" method="POST">
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>                                
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- MODAL AJOUTER ACTU -->
        <div class="modal fade" id="addActuModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Publier une actualité</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addActuForm" action="http://localhost/MonJeu/actu/add" method="POST" enctype="multipart/form-data">
                            Jeu:<input class="form-control" type="text" name="game"><br>
                            Contenu:<textarea class="form-control" name="content" rows="5" maxlength="120"></textarea><br>
                            Image (optionnel):<input class="form-control" type="file" name="userfile"><br>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" class="btn btn-primary" onclick="sendAddActuForm()">Publier</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL MODIFIER ACTU -->
        <div class="modal fade" id="editActuModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Modifier une actualité</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editActuForm" action="http://localhost/MonJeu/actu/edit" method="POST">
                            <input type="hidden" name="id" id="editActuId">
                            Jeu:<input class="form-control" type="text" name="game" id="editActuGame"><br>
                            Contenu:<textarea class="form-control" name="content" id="editActuContent" rows="5" maxlength="120"></textarea><br>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" class="btn btn-primary" onclick="sendEditActuForm()">Modifier</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function sendAddActuForm() {
            $('#addActuForm').submit();
        }
        function sendEditActuForm() {
            $('#editActuForm').submit();
        }
        function editActu(id, game, typeActu, content) {
            $('#editActuId').val(id);
            $('#editActuGame').val(game);
            $('#editActuType').val(typeActu);
            $('#editActuContent').val(content);
            $('#editActuModal').modal('show');
        }
        function toggleLike(id) {
            $.get('http://localhost/MonJeu/like/toggle/' + id, function (data) {
                let nbLikes = parseInt($('#likes_' + id).text());
                if (data == 'like') {
                    $('#heart_' + id).html('❤️ <span id="likes_' + id + '">' + (nbLikes + 1) + '</span>');
                } else {
                    $('#heart_' + id).html('🤍 <span id="likes_' + id + '">' + (nbLikes - 1) + '</span>');
                }
            });
        }
        function toggleComments(id) {
            $('#comments_' + id).toggle();
        }
        $('#searchActu').on('keyup', function () {
            let recherche = $('#searchActu').val().toLowerCase();

            $('.card').each(function () {
                let texteDeLaCard = $(this).text().toLowerCase();
                if (texteDeLaCard.includes(recherche)) {
                    $(this).parent().show();
                } else {
                    $(this).parent().hide();
                }
            });
        });
    </script>
</body>
</html>