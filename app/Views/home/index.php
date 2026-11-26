<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>Nextplay - Dashboard</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb with-sidebar">
        <?php echo view('templates/navbar'); ?>

        <div class="container mt-4">

            <!-- JEUX -->
            <h2 class="mb-3 text-white">🎮 Mes Jeux</h2>
            <table id="tableGames" class="table table table-striped">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Plateforme</th>
                        <th>Statut</th>
                        <th>Favori</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><?php echo $game->title;?></td>
                            <td><?php echo $game->category_label;?></td>
                            <td><?php echo $game->platform;?></td>
                            <td><?php echo $game->status;?></td>
                            <td><?php echo $game->is_favorite ? '⭐' : '';?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- ARTICLES -->
            <h2 class="mb-3 mt-5 text-white">📝 Mes Articles</h2>
            <table id="tableArticles" class="table table table-striped">
                <thead>
                    <tr>
                        <th>Jeu</th>
                        <th>Sujet</th>
                        <th>Contenu</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td><?php echo $article->game; ?></td>
                            <td><?php echo $article->subject; ?></td>
                            <td><?php echo substr($article->content, 0, 50); ?></td>
                            <td><?php echo $article->created_at; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- ACTUS -->
            <h2 class="mb-3 mt-5 text-white">📰 Mes Actualités</h2>
            <table id="tableActus" class="table table-striped">
                <thead>
                    <tr>
                        <th>Jeu</th>
                        <th>Type</th>
                        <th>Contenu</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($actus as $actu): ?>
                        <tr>
                            <td><?php echo $actu->game; ?></td>
                            <td><?php echo $actu->type; ?></td>
                            <td><?php echo substr($actu->content, 0, 50); ?></td>
                            <td><?php echo $actu->created_at; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
        </div><!-- fin margin-left -->

        <script>
        $( document ).ready(function() {
            let tableGames = new DataTable('#tableGames');
            let tableArticles = new DataTable('#tableArticles');
            let tableActus = new DataTable('#tableActus');
        });
        </script>
    </body>
</html>