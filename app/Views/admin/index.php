<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>MonJeu</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb with-sidebar">
        <?php echo view('templates/navbar'); ?>

        <div class="container mt-4">

            <!-- dataTable pour users -->
            <h2 class="mb-3">👥 Utilisateurs</h2>
            <table id="tableUsers" class="table table-striped">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Prénom</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><img src="<?php echo $user->avatar ? 'http://localhost/MonJeu/public/uploads/' . $user->avatar : 'http://localhost/MonJeu/public/img/default_avatar.png'; ?>" width="40" height="40" class="rounded-circle"/></td>
                            <td><?php echo $user->firstname; ?></td>
                            <td><?php echo $user->lastname; ?></td>
                            <td><?php echo $user->email; ?></td>
                            <td><?php echo $user->role; ?></td>
                            <td>
                                <?php
                                if ($user->visible) {
                                    $classe = 'btn-danger';
                                    $texte = 'Désactiver';
                                } else {
                                    $classe = 'btn-success';
                                    $texte = 'Réactiver';
                                }
                                ?>
                                <?php if ($user->role != 'admin') { ?>
                                    <button id="btnUser_<?php echo $user->id; ?>" 
                                            class="btn btn-sm <?php echo $classe; ?>"
                                            onclick="toggleUser(<?php echo $user->id; ?>)">
                                                <?php echo $texte; ?>
                                    </button>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- graph pour les user -->
            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="card p-3" style="border-radius: 15px;">
                        <h5 class="mb-3">👥 Inscriptions par mois</h5>
                        <canvas id="chartUsers"></canvas>
                    </div>
                </div>
            </div>

            <!-- dataTable jeux -->
            <h2 class="mb-3 mt-5">🎮 Jeux</h2>
            <table id="tableGames" class="table table-striped">
                <thead>
                    <tr>
                        <th>Ajouté par</th>
                        <th>Titre</th>
                        <th>Plateforme</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><?php echo $game->firstname . ' ' . $game->lastname; ?></td>
                            <td><?php echo $game->title; ?></td>
                            <td><?php echo $game->platform; ?></td>
                            <td><?php echo $game->status; ?></td>
                            <td>
                                <form action="http://localhost/MonJeu/admin/deleteGame/<?php echo $game->id; ?>" method="POST">
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- dataTable articles -->
            <h2 class="mb-3 mt-5">📝 Articles</h2>
            <table id="tableArticles" class="table table-striped">
                <thead>
                    <tr>
                        <th>Ajouté par</th>
                        <th>Jeu</th>
                        <th>Sujet</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td><?php echo $article->firstname . ' ' . $article->lastname; ?></td>
                            <td><?php echo $article->game; ?></td>
                            <td><?php echo $article->subject; ?></td>
                            <td><?php echo $article->created_at; ?></td>
                            <td>
                                <form action="http://localhost/MonJeu/admin/deleteArticle/<?php echo $article->id; ?>" method="POST">
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- dataTatble actu -->
            <h2 class="mb-3 mt-5">📰 Actus</h2>
            <table id="tableActus" class="table table-striped">
                <thead>
                    <tr>
                        <th>Ajouté par</th>
                        <th>Jeu</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($actus as $actu): ?>
                        <tr>
                            <td><?php echo $actu->firstname . ' ' . $actu->lastname; ?></td>
                            <td><?php echo $actu->game; ?></td>
                            <td><?php echo $actu->type; ?></td>
                            <td><?php echo $actu->created_at; ?></td>
                            <td>
                                <form action="http://localhost/MonJeu/admin/deleteActu/<?php echo $actu->id; ?>" method="POST">
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <script>
                $(document).ready(function () {
                    new DataTable('#tableUsers');
                    new DataTable('#tableGames');
                    new DataTable('#tableArticles');
                    new DataTable('#tableActus');
                });
                function toggleUser(id) {
                    $.get('http://localhost/MonJeu/admin/toggleUser/' + id, function (data) {
                        var btn = $('#btnUser_' + id);
                        if (data == 'desactive') {
                            btn.removeClass('btn-danger').addClass('btn-success').text('Réactiver');
                        } else {
                            btn.removeClass('btn-success').addClass('btn-danger').text('Désactiver');
                        }
                    });
                }
                var labelsUsers = <?php echo json_encode(array_column($stats_users, 'mois')); ?>;
                var dataUsers = <?php echo json_encode(array_column($stats_users, 'total')); ?>;
                new Chart(document.getElementById('chartUsers'), {
                    type: 'line',
                    data: {
                        labels: labelsUsers,
                        datasets: [{
                                label: 'Nouveaux utilisateurs',
                                data: dataUsers,
                                borderColor: 'rgba(54, 162, 235, 1)',
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                tension: 0.4,
                                fill: true
                            }]
                    },
                    options: {
                        scales: {
                            y: {
                                ticks: {
                                    stepSize: 1,
                                    precision: 0
                                },
                                beginAtZero: true
                            }
                        }
                    }
                });
            </script>
    </body>
</html>