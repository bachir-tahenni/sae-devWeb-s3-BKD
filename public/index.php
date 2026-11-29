<?php
session_start();

require_once __DIR__ . '/../src/Accueil/AccueilRouter.php';
require_once __DIR__ . '/../src/TableauDeBord/TableauDeBordRouter.php';
require_once __DIR__ . '/../src/Abonnement/AbonnementRouter.php';
require_once __DIR__ . '/../src/Calendrier/CalendrierRouter.php';

$module = $_GET['module'] ?? 'accueil';

if ($module === 'accueil') {
    $routeur = new AccueilRouter(new AccueilController(new AccueilView()));
} elseif ($module === 'tableau_de_bord') {
    $routeur = new TableauDeBordRouter(new TableauDeBordController(new TableauDeBordView()));
} elseif ($module === 'abonnement') {
    $routeur = new AbonnementRouter(new AbonnementController(new AbonnementView()));
} elseif ($module === 'calendrier') {
    $routeur = new CalendrierRouter(new CalendrierController(new CalendrierView()));
} else {
    http_response_code(404);
    die('Module inconnu');
}

$routeur->router();
