<?php
session_start();
date_default_timezone_set('Europe/Paris');

require_once __DIR__ . '/../src/Authentification/AuthentificationRouter.php';
require_once __DIR__ . '/../src/TableauDeBord/TableauDeBordRouter.php';
require_once __DIR__ . '/../src/Abonnement/AbonnementRouter.php';
require_once __DIR__ . '/../src/Calendrier/CalendrierRouter.php';
require_once __DIR__ . '/../src/Resiliation/ResiliationRouter.php';
require_once __DIR__ . '/../src/Communaute/CommunauteRouter.php';
require_once __DIR__ . '/../src/Administration/AdministrationRouter.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !Csrf::verifier($_POST['jeton'] ?? '')) {
    http_response_code(403);
    die('Formulaire expiré, rechargez la page.');
}

$role = $_SESSION['role'] ?? '';

if (isset($_GET['module'])) {
    $module = $_GET['module'];
} elseif ($role == 'utilisateur') {
    $module = 'tableau_de_bord';
} elseif ($role == 'administrateur') {
    $module = 'administration';
} else {
    $module = 'authentification';
}

$modulesUtilisateur = ['tableau_de_bord', 'abonnement', 'calendrier', 'resiliation', 'communaute'];

if (in_array($module, $modulesUtilisateur) && $role != 'utilisateur') {
    header('Location: index.php?module=authentification&route=connexion');
    exit;
}

if ($module === 'authentification') {
    $routeur = new AuthentificationRouter(new AuthentificationController(new AuthentificationView()));
} elseif ($module === 'tableau_de_bord') {
    $routeur = new TableauDeBordRouter(new TableauDeBordController(new TableauDeBordView()));
} elseif ($module === 'abonnement') {
    $routeur = new AbonnementRouter(new AbonnementController(new AbonnementView()));
} elseif ($module === 'calendrier') {
    $routeur = new CalendrierRouter(new CalendrierController(new CalendrierView()));
} elseif ($module === 'resiliation') {
    $routeur = new ResiliationRouter(new ResiliationController(new ResiliationView()));
} elseif ($module === 'communaute') {
    $routeur = new CommunauteRouter(new CommunauteController(new CommunauteView()));
} elseif ($module === 'administration') {
    $routeur = new AdministrationRouter(new AdministrationController(new AdministrationView()));
} else {
    http_response_code(404);
    die('Module inconnu');
}

$routeur->router();
