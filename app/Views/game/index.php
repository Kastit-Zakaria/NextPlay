<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>MonJeu - Mes Jeux</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb with-sidebar">
        <?php echo view('templates/navbar'); ?>
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addGameModal">
                    <i class="fa-solid fa-plus"></i> Ajouter un jeu
                </button>
            </div>

            <div class="row">
                <?php foreach ($games as $game): ?>
                    <div class="col-md-3">
                        <div class="card bg-black text-white h-100">
                            <?php if ($game->cover_image) { ?>
                                <img src="http://localhost/MonJeu/public/uploads/<?php echo $game->cover_image; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                            <?php } else { ?>
                                <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fa-solid fa-gamepad fa-3x"></i>
                                </div>
                            <?php } ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $game->title; ?></h5>
                                <p class="card-text">
                                    <i class="fa-solid fa-desktop"></i> <?php echo $game->platform; ?><br>
                                    <?php
                                    $statusClass = [
                                        'à jouer' => 'bg-secondary',
                                        'en cours' => 'bg-warning text-dark',
                                        'terminé' => 'bg-success',
                                        'abandonné' => 'bg-danger'
                                    ];
                                    ?>
                                    <span class="badge <?php echo $statusClass[$game->status]; ?>">
                                        <?php echo $game->status; ?>
                                    </span>
                                    <?php if ($game->is_favorite): ?>
                                        <span class="ms-1">⭐</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="card-footer d-flex gap-2">
                                <button class="btn btn-warning btn-sm" onclick="editGame(
                                                '<?php echo $game->id; ?>', '<?php echo $game->title; ?>
                                        ', '<?php echo $game->platform; ?>', '<?php echo $game->status; ?>', '<?php echo $game->is_favorite; ?>
                                        ', '<?php echo $game->id_category; ?>'
                                                )">
                                    <i class="fa-solid fa-pen"></i> Modifier
                                </button>
                                <form action="http://localhost/MonJeu/game/delete/<?php echo $game->id; ?>" method="POST">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- MODAL AJOUTER JEU -->
        <div class="modal fade" id="addGameModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Ajouter un jeu</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addGameForm" action="http://localhost/MonJeu/game/add" method="POST" enctype="multipart/form-data">
                            Titre:<input class="form-control" type="text" name="title"><br>
                            Plateforme:<input class="form-control" type="text" name="platform"><br>
                            Catégorie:
                            <select class="form-control" name="id_category">
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>"><?php echo $category->label; ?></option>
                                <?php endforeach; ?>
                            </select><br>
                            Statut:
                            <select class="form-control" name="status">
                                <option value="à jouer">À jouer</option>
                                <option value="en cours">En cours</option>
                                <option value="terminé">Terminé</option>
                                <option value="abandonné">Abandonné</option>
                            </select><br>
                            Favori:
                            <select class="form-control" name="is_favorite">
                                <option value="0">Non</option>
                                <option value="1">Oui</option>
                            </select><br>
                            Cover image (optionnel):<input class="form-control" type="file" name="userfile"><br>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" class="btn btn-primary" onclick="sendAddGameForm()">Ajouter</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL MODIFIER JEU -->
        <div class="modal fade" id="editGameModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Modifier un jeu</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editGameForm" action="http://localhost/MonJeu/game/edit" method="POST">
                            <input type="hidden" name="id" id="editGameId">
                            Titre:<input class="form-control" type="text" name="title" id="editGameTitle"><br>
                            Plateforme:<input class="form-control" type="text" name="platform" id="editGamePlatform"><br>
                            Catégorie:
                            <select class="form-control" name="id_category" id="editGameCategory">
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>"><?php echo $category->label; ?></option>
                                <?php endforeach; ?>
                            </select><br>
                            Statut:
                            <select class="form-control" name="status" id="editGameStatus">
                                <option value="à jouer">À jouer</option>
                                <option value="en cours">En cours</option>
                                <option value="terminé">Terminé</option>
                                <option value="abandonné">Abandonné</option>
                            </select><br>
                            Favori:
                            <select class="form-control" name="is_favorite" id="editGameFavorite">
                                <option value="0">Non</option>
                                <option value="1">Oui</option>
                            </select><br>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" class="btn btn-primary" onclick="sendEditGameForm()">Modifier</button>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- fin margin-left -->
    <script>
        function sendAddGameForm() {
        $('#addGameForm').submit();
        }

        function sendEditGameForm() {
        $('#editGameForm').submit();
        }

        function editGame(id, title, platform, status, is_favorite, id_category) {
        $('#editGameId').val(id);
        $('#editGameTitle').val(title);
        $('#editGamePlatform').val(platform);
        $('#editGameStatus').val(status);
        $('#editGameFavorite').val(is_favorite);
        $('#editGameCategory').val(id_category);    
        $('#editGameModal').modal('show');
        }
    </script>
</body>
</html>