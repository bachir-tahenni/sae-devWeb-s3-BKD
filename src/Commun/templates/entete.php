<?php
$module = $_GET['module'] ?? 'accueil';
?>
<header class="col-lg-3 col-xl-2 bg-dark" data-bs-theme="dark">
    <nav class="navbar navbar-expand-lg flex-lg-column align-items-lg-stretch">
        <div class="d-flex justify-content-between align-items-center w-100">
            <span class="navbar-brand">
                <span class="badge bg-success">&#8635;</span> <span class="fw-bold">Abonio</span>
            </span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        <div class="collapse navbar-collapse align-items-lg-stretch flex-lg-column mt-lg-3" id="menu">
            <ul class="navbar-nav nav-pills flex-lg-column w-100">
                <li class="nav-item">
                    <a class="nav-link px-3 <?= $module == 'accueil' ? 'active bg-success' : '' ?>"
                       href="index.php?module=accueil&amp;route=afficher">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= $module == 'tableau_de_bord' ? 'active bg-success' : '' ?>"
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
            </ul>
        </div>
    </nav>
</header>
