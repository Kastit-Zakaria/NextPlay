<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>Nexplay</title>
        <?php echo view('templates/head'); ?>
    </head>
    <body>
        <nav class="navbar bg-dark" data-bs-theme="dark">
            <div class="container-fluid">
                <a href='http://localhost/MonJeu/' class="logo navbar-brand">
                    <i class="fa-solid fa-dragon fa-2x text-primary" style="font-size: 1.8rem"></i>
                    <span class="text-light" style="font-size: 15px">NEXTPLAY</span>
                </a>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#loginModal">Se connecter</button>
                    <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#registerModal">S'inscrire</button>
                </div>
            </div>
        </nav>

        <!-- caroussel d'images -->
        <div class="container mt-4">
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner rounded">
                    <div class="carousel-item active">
                        <img src="http://localhost/MonJeu/public/img/carousel1.jpg" class="d-block w-100" alt="carousel1">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Gérez votre collection</h5>
                            <p>Ajoutez vos jeux et suivez votre progression.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="http://localhost/MonJeu/public/img/carousel2.jpg" class="d-block w-100" alt="carousel2">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Défiez vos amis</h5>
                            <p>Lancez des challenges et prouvez qui est le meilleur.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="http://localhost/MonJeu/public/img/carousel3.jpg" class="d-block w-100" alt="carousel3">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Partagez du contenu</h5>
                            <p>Publiez des articles et des actualités sur vos jeux.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>

        <div class="container mt-5 text-center">
            <h1 class="fw-bold">Bienvenue sur Nexplay</h1>
            <p class="lead mt-3">La plateforme ultime dédiée aux passionnés de jeux vidéo.</p>
            <p class="mt-3">Nexplay est né d'une passion commune pour le gaming. Que tu sois un joueur casual ou un hardcore gamer, notre plateforme s'adapte à ton style de jeu et te permet de vivre une expérience gaming unique et sociale.</p>
            <div class="row mt-5">
                <div class="col-md-3">
                    <i class="fa-solid fa-gamepad fa-3x"></i>
                    <h5 class="mt-3">Collection</h5>
                    <p>Gérez tous vos jeux en un seul endroit.</p>
                </div>
                <div class="col-md-3">
                    <i class="fa-solid fa-shield fa-3x"></i>
                    <h5 class="mt-3">Challenges</h5>
                    <p>Défiez vos amis et prouvez votre valeur.</p>
                </div>
                <div class="col-md-3">
                    <i class="fa-solid fa-trophy fa-3x"></i>
                    <h5 class="mt-3">Badges</h5>
                    <p>Débloquez des badges exclusifs.</p>
                </div>
                <div class="col-md-3">
                    <i class="fa-solid fa-newspaper fa-3x"></i>
                    <h5 class="mt-3">Communauté</h5>
                    <p>Partagez du contenu avec les autres joueurs.</p>
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold">Pourquoi Nexplay ?</h2>
                    <p class="lead mt-3">La plateforme dédiée aux passionnés de jeux vidéo.</p>
                    <p>Gérez votre collection personnelle, suivez votre progression, partagez vos articles et actualités avec la communauté. Défiez vos amis et débloquez des badges exclusifs !</p>
                    <ul class="mt-3">
                        <li>Gérez votre collection de jeux</li>
                        <li>Défiez vos amis</li>
                        <li>Débloquez des badges</li>
                        <li>Partagez du contenu</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <img src="http://localhost/MonJeu/public/img/carousel1.jpg" class="img-fluid rounded" alt="MonJeu"/>
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="http://localhost/MonJeu/public/img/carousel2.jpg" class="img-fluid rounded" alt="MonJeu"/>
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold">Une communauté de gamers passionnés</h2>
                    <p class="lead mt-3">Rejoins des milliers de joueurs qui partagent ta passion.</p>
                    <p>Sur Nexplay, tu n'es jamais seul. Découvre les collections des autres joueurs, lis leurs articles et actualités, et lance-toi dans des défis épiques. Chaque victoire te rapproche d'un nouveau badge exclusif !</p>
                    <ul class="mt-3">
                        <li>Rejoins une communauté active</li>
                        <li>Lis les articles des autres gamers</li>
                        <li>Relève les défis les plus difficiles</li>
                        <li>Décroche des badges rares</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- MODAL LOGIN -->
        <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Se connecter</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="loginForm">
                            Email:<input class="form-control" type="text" id="loginEmail" name="email"><br>
                            Password:<input class="form-control" type="password" id="loginPwd" name="pwd"><br>
                            <div>
                                <input type="checkbox" id="saveAccount" name="saveAccount" />
                                <label for="saveAccount">Se souvenir de moi</label>
                            </div><br>
                            <a href="#" target="target">Mot de passe oublié</a>
                        </form>
                        <span id="loginError" class="text-danger" style="display:none;">Adresse e-mail ou mot de passe incorrect</span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" class="btn btn-primary" onclick="sendLoginForm()">Connexion</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL REGISTER -->
        <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">S'inscrire</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="registerForm" action="http://localhost/MonJeu/auth/register" method="POST" enctype="multipart/form-data">
                            Name:<input class="form-control" type="text" name="lastname"><br>
                            Firstname:<input class="form-control" type="text" name="firstname"><br>
                            Email:<input class="form-control" type="text" name="email"><br>
                            Password:<input class="form-control" type="password" name="pwd" id="regPwd"><br>
                            Confirm Password:<input class="form-control" type="password" id="regPwdConfirm"><br>
                            <span id="regPwdError" class="text-danger" style="display:none;">Les mots de passe ne correspondent pas !</span><br>
                            Photo de profil (optionnel):<input class="form-control" type="file" name="userfile"><br>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="sendRegisterForm()">Register</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="game-zone">
            <img id="spaceship" src="http://localhost/MonJeu/public/img/spaceship.png" alt="spaceship"/>
        </div>

        <!-- FOOTER -->
        <footer class="bg-dark text-white mt-5 pt-5 pb-3">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <h5 class="fw-bold"><i class="fa-solid fa-dragon me-2"></i>Nexplay</h5>
                        <p class="mt-3 text-white-50">Découvrez la plateforme dédiée aux passionnés de jeux vidéo. Gérez votre collection, défiez vos amis et partagez votre passion avec une communauté de gamers.</p>
                        <div class="d-flex gap-3 mt-3">
                            <a href="#" class="btn btn-outline-light btn-sm"><i class="fa-brands fa-facebook"></i></a>
                            <a href="#" class="btn btn-outline-light btn-sm"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#" class="btn btn-outline-light btn-sm"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#" class="btn btn-outline-light btn-sm"><i class="fa-brands fa-discord"></i></a>
                        </div>
                    </div>
                    <div class="col-md-2 mb-4">
                        <h6 class="fw-bold text-uppercase mb-3">Pages</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="http://localhost/MonJeu/" class="text-white-50 text-decoration-none">Accueil</a></li>
                            <li class="mb-2"><a href="http://localhost/MonJeu/home" class="text-white-50 text-decoration-none">Dashboard</a></li>
                            <li class="mb-2"><a href="http://localhost/MonJeu/membres" class="text-white-50 text-decoration-none">Membres</a></li>
                            <li class="mb-2"><a href="http://localhost/MonJeu/challenge" class="text-white-50 text-decoration-none">Challenges</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 mb-4">
                        <h6 class="fw-bold text-uppercase mb-3">Contenu</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="http://localhost/MonJeu/game" class="text-white-50 text-decoration-none">Mes Jeux</a></li>
                            <li class="mb-2"><a href="http://localhost/MonJeu/article" class="text-white-50 text-decoration-none">Articles</a></li>
                            <li class="mb-2"><a href="http://localhost/MonJeu/actu" class="text-white-50 text-decoration-none">Actualités</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 mb-4">
                        <h6 class="fw-bold text-uppercase mb-3">À propos</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2 text-white-50">Politique de confidentialité</li>
                            <li class="mb-2 text-white-50">Conditions d'utilisation</li>
                            <li class="mb-2 text-white-50">Contact</li>
                        </ul>
                    </div>
                </div>
                <hr class="border-secondary">
                <div class="d-flex justify-content-between align-items-center">
                    <p class="text-white-50 mb-0">Copyright © 2026 Nexplay, All rights reserved</p>
                    <p class="text-white-50 mb-0">Made with ❤️ for gamers</p>
                </div>
            </div>
        </footer>

        <script>
            function sendLoginForm() {
                var email = $('#loginEmail').val();
                var pwd = $('#loginPwd').val();
                $.post('http://localhost/MonJeu/auth/loginAjax', 'email=' + email + '&pwd=' + pwd, function (data) {
                    if (data == 'ok') {
                        window.location.href = 'http://localhost/MonJeu/home';
                    } else {
                        $('#loginError').show();
                    }
                });
            }
            function sendRegisterForm() {
                if ($('#regPwd').val() != $('#regPwdConfirm').val()) {
                    $('#regPwdError').show();
                    return;
                }
                $('#regPwdError').hide();
                $('#registerForm').submit();
            }
        </script>
    </body>
</html>