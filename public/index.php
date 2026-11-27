<?php
require_once __DIR__ . "/../src/connexion.php";
require_once __DIR__ . "/../src/Controleur/AccueilControleur.php";
require_once __DIR__ . "/../src/Controleur/TableauDeBordControleur.php";
require_once __DIR__ . "/../src/Controleur/AbonnementControleur.php";
require_once __DIR__ . "/../src/Controleur/CalendrierControleur.php";

$accueilControleur = new AccueilControleur();
$tableauDeBordControleur = new TableauDeBordControleur();
$abonnementControleur = new AbonnementControleur();
$calendrierControleur = new CalendrierControleur();

$routes = [
    "accueil" => [
        "afficher" => [$accueilControleur, "afficher"]
    ],
    "tableau_de_bord" => [
        "afficher" => [$tableauDeBordControleur, "afficher"]
    ],
    "abonnement" => [
        "liste" => [$abonnementControleur, "liste"]
    ],
    "calendrier" => [
        "afficher" => [$calendrierControleur, "afficher"]
    ]
];

$module = $_GET["module"] ?? "accueil";
$action = $_GET["action"] ?? "afficher";

if (!isset($routes[$module][$action])) {
    http_response_code(404);
    require __DIR__ . "/../vues/erreur404.php";
    return;
}

$route = $routes[$module][$action];
$route();
