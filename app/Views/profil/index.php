<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>MonJeu</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body class="imgb">
        <?php echo view('templates/navbar'); ?>

        <div class="container mt-4">
            <h2 class="mb-4">Mon Profil</h2>

            <!-- PHOTO DE PROFIL -->
            <div class="mb-4">
                <?php if (session()->get('user')->avatar): ?>
                    <img src="http://localhost/MonJeu/public/uploads/<?php echo session()->get('user')->avatar; ?>" class="rounded-circle" width="100" height="100"/>
                <?php else: ?>
                    <img src="http://localhost/MonJeu/public/img/default_avatar.png" class="rounded-circle" width="100" height="100"/>
                <?php endif; ?>
            </div>

            <!-- uplaod image -->
            <form id="avatarForm" action="http://localhost/MonJeu/profil/uploadAvatar" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Changer la photo de profil</label>
                    <input class="form-control" type="file" name="userfile">
                </div>
                <button type="button" class="btn btn-success" onclick="sendAvatarForm()">Uploader</button>
            </form>

            <hr>

            <!-- formulaire changer info -->
            <h5 class="mb-3">Mes informations</h5>
            <form id="profilForm" action="http://localhost/MonJeu/profil/update" method="POST">
                <div class="mb-3">
                    <label>Prénom</label>
                    <input class="form-control" type="text" name="firstname" value="<?php echo session()->get('user')->firstname; ?>">
                </div>
                <div class="mb-3">
                    <label>Nom</label>
                    <input class="form-control" type="text" name="lastname" value="<?php echo session()->get('user')->lastname; ?>">
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input class="form-control" type="text" name="email" value="<?php echo session()->get('user')->email; ?>">
                </div>
                <div class="mb-3">
                    <label>Bio</label>
                    <textarea class="form-control" name="bio" rows="4" placeholder="Parle-nous de toi, de tes jeux préférés..."><?php echo session()->get('user')->bio; ?></textarea>
                </div>
                <button type="button" class="btn btn-success" onclick="sendProfilForm()">Modifier</button>
            </form>

            <hr>

            <!-- formulaire changer mdp -->
            <h5 class="mb-3">Changer le mot de passe</h5>
            <form id="pwdForm" action="http://localhost/MonJeu/profil/updatePassword" method="POST">
                <div class="mb-3">
                    <label>Nouveau mot de passe</label>
                    <input class="form-control" type="password" name="pwd" id="pwd">
                </div>
                <div class="mb-3">
                    <label>Confirmer le mot de passe</label>
                    <input class="form-control" type="password" name="pwd_confirm" id="pwd_confirm">
                </div>
                <span id="pwdError" class="text-danger" style="display:none;">Les mots de passe ne correspondent pas !</span>
                <button type="button" class="btn btn-success mt-2" onclick="sendPwdForm()">Changer</button>
            </form>
            <hr>
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">désactiver mon compte</button>            
            <p></p>
            <!-- modal confirmation -->
            <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5 text-danger">désactiver mon compte</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Êtes-vous sûr de vouloir désactiver votre compte ? Cette action est définitive.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <form action="http://localhost/MonJeu/profil/desactivate" method="POST">
                                <button type="submit" class="btn btn-danger">Confirmer la désactivation</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function sendAvatarForm() {
                $('#avatarForm').submit();
            }
            function sendProfilForm() {
                $('#profilForm').submit();
            }
            function sendPwdForm() {
                if ($('#pwd').val() != $('#pwd_confirm').val()) {
                    $('#pwdError').show();
                    return;
                }
                $('#pwdError').hide();
                $('#pwdForm').submit();
            }
        </script>
    </body>
</html>
