<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>MonJeu - Articles</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb with-sidebar">
        <?php echo view('templates/navbar'); ?>
        <div class="container mt-4">
            <div class="d-flex gap-3 mb-4">
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addArticleModal">
                    Écrire un article
                </button>
                <input class="form-control" type="text" id="searchMembre" placeholder="🔍 Rechercher un article...">
            </div>

            <div class="row">
                <?php foreach ($articles as $article): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100" style="border-radius: 15px; overflow: hidden;">
                            <?php if ($article->cover_image): ?>
                                <img src="http://localhost/MonJeu/public/uploads/<?php echo $article->cover_image; ?>" style="height: 200px; object-fit: cover;" class="card-img-top">
                            <?php else: ?>
                                <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fa-solid fa-newspaper fa-3x text-white"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-primary"><?php echo $article->game; ?></span>
                                    <small class="text-muted"><?php echo $article->created_at; ?></small>
                                </div>
                                <h5 class="card-title"><?php echo $article->subject; ?></h5>
                                <p class="card-text"><?php echo substr($article->content, 0, 100) . '...'; ?></p>
                                <small class="text-muted">Par <?php echo $article->firstname . ' ' . $article->lastname; ?></small>
                            </div>
                            <div class="card-footer d-flex gap-2">
                                <button class="btn btn-info btn-sm" onclick="readArticle('<?php echo addslashes($article->game); ?>', '<?php echo addslashes($article->subject); ?>', '<?php echo addslashes($article->content); ?>')">Lire</button>
                                <?php if ($article->id_user == session()->get('user')->id): ?>
                                    <button class="btn btn-warning btn-sm" onclick="editArticle('<?php echo $article->id; ?>', '<?php echo $article->game; ?>', '<?php echo $article->subject; ?>', '<?php echo addslashes($article->content); ?>')">Modifier</button>
                                    <form action="http://localhost/MonJeu/article/delete/<?php echo $article->id; ?>" method="POST">
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- modal pour ajouter un article -->
        <div class="modal fade" id="addArticleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">✏️ Écrire un article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addArticleForm" action="http://localhost/MonJeu/article/add" method="POST" enctype="multipart/form-data">
                            Jeu:<input class="form-control" type="text" name="game"><br>
                            Sujet:<input class="form-control" type="text" name="subject"><br>
                            Contenu:<textarea class="form-control" name="content" rows="5"></textarea><br>
                            Image (optionnel):<input class="form-control" type="file" name="userfile"><br>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" class="btn btn-primary" onclick="sendAddArticleForm()">Publier</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- modal pour modifier un article -->
        <div class="modal fade" id="editArticleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Modifier un article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editArticleForm" action="http://localhost/MonJeu/article/edit" method="POST">
                            <input type="hidden" name="id" id="editArticleId">
                            Jeu:<input class="form-control" type="text" name="game" id="editArticleGame"><br>
                            Sujet:<input class="form-control" type="text" name="subject" id="editArticleSubject"><br>
                            Contenu:<textarea class="form-control" name="content" id="editArticleContent" rows="5"></textarea><br>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" class="btn btn-primary" onclick="sendEditArticleForm()">Modifier</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- modal pour lire un article -->
        <div class="modal fade" id="readArticleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="readArticleGame"></h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex gap-2 mb-3">
                            <h6>Sujet:</h6>
                            <h6 id="readArticleSubject"></h6>
                        </div>
                        <p id="readArticleContent" style="word-wrap: break-word; overflow-wrap: break-word;"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function sendAddArticleForm() {
            $('#addArticleForm').submit();
        }

        function sendEditArticleForm() {
            $('#editArticleForm').submit();
        }

        function editArticle(id, game, subject, content) {
            $('#editArticleId').val(id);
            $('#editArticleGame').val(game);
            $('#editArticleSubject').val(subject);
            $('#editArticleContent').val(content);
            $('#editArticleModal').modal('show');
        }

        function readArticle(game, subject, content) {
            $('#readArticleGame').text(game);
            $('#readArticleSubject').text(subject);
            $('#readArticleContent').text(content);
            $('#readArticleModal').modal('show');
        }
        $(document).ready(function () {
            $('#searchMembre').on('keyup', function () {
                var value = $(this).val().toLowerCase();
                $('.card').each(function () {
                    var text = $(this).text().toLowerCase();
                    $(this).closest('.col-md-6').toggle(text.indexOf(value) > -1);
                });
            });
        });
    </script>
</body>
</html>