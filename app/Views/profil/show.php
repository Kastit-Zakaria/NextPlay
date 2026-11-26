<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>MonJeu</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb with-sidebar">
        <?php echo view('templates/navbar'); ?>
        <div class="container mt-4">

            <!-- INFOS PROFIL -->
            <div class="d-flex align-items-center gap-4 mb-4">
                <img src="<?php echo $membre->avatar ? 'http://localhost/MonJeu/public/uploads/' . $membre->avatar : 'http://localhost/MonJeu/public/img/default_avatar.png'; ?>" class="rounded-circle" width="100" height="100" style="object-fit: cover;"/>
                <div>
                    <h2><?php echo $membre->firstname . ' ' . $membre->lastname; ?></h2>
                    <?php if ($membre->bio): ?>
                        <p><?php echo $membre->bio; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- BADGES -->
            <h3 class="mb-3 mt-5">🏆 Badges</h3>
            <?php if (!empty($badges)) { ?>
                <div class="mb-4">
                    <div class="d-flex gap-3 flex-wrap">
                        <?php foreach ($badges as $badge) { ?>
                            <div class="text-center">
                                <img src="http://localhost/MonJeu/public/img/<?php echo $badge->icon_path; ?>" width="120" title="<?php echo $badge->label; ?>"/>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } else { ?>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <p>Pas encore de badges gagnés.</p>
                </div>
            <?php } ?>

            <!-- COLLECTION DE JEUX -->
            <h3 class="mb-3">🎮 Collection de jeux</h3>
            <?php if (empty($games)): ?>
                <p class="text-muted">Aucun jeu dans la collection.</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($games as $game): ?>
                        <div class="col-md-3 mb-4">
                            <div class="card bg-dark text-white h-100">
                                <?php if ($game->cover_image): ?>
                                    <img src="http://localhost/MonJeu/public/uploads/<?php echo $game->cover_image; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fa-solid fa-gamepad fa-3x"></i>
                                    </div>
                                <?php endif; ?>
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
                                        <span class="badge <?php echo $statusClass[$game->status] ?? 'bg-secondary'; ?>">
                                            <?php echo $game->status; ?>
                                        </span>
                                        <?php if ($game->is_favorite): ?>
                                            <span class="ms-1">⭐</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- POSTS -->
            <h3 class="mb-3 mt-5">📰 Posts</h3>
            <?php if (empty($actus)): ?>
                <p class="text-muted">Aucun post publié.</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($actus as $actu): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card" style="border-radius: 15px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <img src="<?php echo $actu->avatar ? 'http://localhost/MonJeu/public/uploads/' . $actu->avatar : 'http://localhost/MonJeu/public/img/default_avatar.png'; ?>" class="rounded-circle" width="50" height="50" style="object-fit: cover;"/>
                                        <div>
                                            <strong><?php echo $actu->firstname . ' ' . $actu->lastname; ?></strong><br>
                                            <small class="text-muted"><?php echo $actu->created_at; ?></small>
                                        </div>
                                    </div>
                                    <span class="badge bg-primary mb-2"><?php echo $actu->type; ?></span>
                                    <h5><?php echo $actu->game; ?></h5>
                                    <p style="word-wrap: break-word; overflow-wrap: break-word;"><?php echo substr($actu->content, 0, 120); ?></p>
                                    <?php if ($actu->image): ?>
                                        <img src="http://localhost/MonJeu/public/uploads/<?php echo $actu->image; ?>" class="img-fluid rounded" style="max-height: 300px; width: 100%; object-fit: cover;">
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div><!-- fin margin-left -->
</body>
</html>