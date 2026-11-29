<?php
$module = $_GET['module'] ?? '';
$route = $_GET['route'] ?? '';
?>
<header class="col-lg-3 col-xl-2 bg-dark" data-bs-theme="dark">
    <nav class="navbar navbar-expand-lg flex-lg-column align-items-lg-stretch">
        <div class="d-flex justify-content-between align-items-center w-100">
            <span class="navbar-brand"><?php afficherLogo(); ?></span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        <div class="collapse navbar-collapse align-items-lg-stretch flex-lg-column mt-lg-3" id="menu">
            <ul class="navbar-nav nav-pills flex-lg-column w-100">
                <?php if ($_SESSION['role'] == 'administrateur') : ?>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $route != 'catalogue' ? 'active bg-success' : '' ?>"
                           href="index.php?module=administration&amp;route=moderation">Modération</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $route == 'catalogue' ? 'active bg-success' : '' ?>"
                           href="index.php?module=administration&amp;route=catalogue">Catalogue et visuels</a>
                    </li>
                <?php else : ?>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= ($module == 'tableau_de_bord' || $module == '') ? 'active bg-success' : '' ?>"
                           href="index.php?module=tableau_de_bord&amp;route=afficher">Tableau de bord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $module == 'abonnement' ? 'active bg-success' : '' ?>"
                           href="index.php?module=abonnement&amp;route=liste">Mes abonnements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $module == 'calendrier' ? 'active bg-success' : '' ?>"
                           href="index.php?module=calendrier&amp;route=afficher">Calendrier</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $module == 'communaute' ? 'active bg-success' : '' ?>"
                           href="index.php?module=communaute&amp;route=afficher">Communauté</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $module == 'resiliation' ? 'active bg-success' : '' ?>"
                           href="index.php?module=resiliation&amp;route=suivi">Résiliations</a>
                    </li>
                <?php endif; ?>
            </ul>
            <form method="post" action="index.php?module=authentification&amp;route=deconnexion" class="mt-lg-5 px-3">
                <?= Csrf::champ() ?>
                <div class="text-secondary small mb-1"><?= e($_SESSION['pseudo']) ?></div>
                <button class="btn btn-outline-light btn-sm">Se déconnecter</button>
            </form>
        </div>
    </nav>
</header>
