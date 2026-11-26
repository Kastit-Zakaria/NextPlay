<!-- barre du menu en verticale-->
<div style="position: fixed; top: 0; left: 0; width: 200px; height: 100vh; background: #111; z-index: 999; padding: 20px 10px; display: flex; flex-direction: column;">

    <!-- le logo de la nav -->
    <div style="text-decoration: none; color: white; margin-bottom: 30px;">
        <h5><i class="fa-solid fa-dragon me-2"></i>Nextplay</h5>
    </div>

    <ul class="navbar-nav flex-grow-1">
        <li class="nav-item mb-2">
            <a href="http://localhost/MonJeu/home" class="nav-link text-white">🏠 Dashboard</a>
        </li>
        <li class="nav-item mb-2">
            <a href="http://localhost/MonJeu/game" class="nav-link text-white">🎮 Mes jeux</a>
        </li>
        <li class="nav-item mb-2">
            <a href="http://localhost/MonJeu/actu" class="nav-link text-white">📰 Posts</a>
        </li>
        <li class="nav-item mb-2">
            <a href="http://localhost/MonJeu/article" class="nav-link text-white">📝  Articles</a>
        </li>
        <li class="nav-item mb-2">
            <a href="http://localhost/MonJeu/membres" class="nav-link text-white">👥 Membres</a>
        </li>
        <li class="nav-item mb-2">
            <a href="http://localhost/MonJeu/challenge" class="nav-link text-white">⚔️ Challenges</a>
        </li>
        <?php if (session()->get('user') && session()->get('user')->role == 'admin'): ?>
            <li class="nav-item mb-2">
                <a href="http://localhost/MonJeu/admin" class="nav-link text-danger">🛡️ Admin</a>
            </li>
        <?php endif; ?>
    </ul>

    <hr style="border-color: #444;">

    <ul class="navbar-nav">
        <li class="nav-item mb-2">
            <a href="http://localhost/MonJeu/profil" class="nav-link text-white">
                👤 modifier profil
            </a>
        </li>
        <li class="nav-item">
            <a href="http://localhost/MonJeu/auth/logout" class="nav-link text-light">🚪 Logout</a>
        </li>
    </ul>
</div>

<!-- div avec margin pour que la page ne soit pas en dessous de la nav -->
<div style="margin-left: 220px;">