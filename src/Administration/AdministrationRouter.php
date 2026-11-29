<?php
require_once __DIR__ . '/Controller/AdministrationController.php';

class AdministrationRouter
{
    private $controleur;

    public function __construct($controleur)
    {
        $this->controleur = $controleur;
    }

    public function router()
    {
        $route = $_GET['route'] ?? 'moderation';
        $post = $_SERVER['REQUEST_METHOD'] == 'POST';

        if ($route !== 'connexion' && ($_SESSION['role'] ?? '') != 'administrateur') {
            header('Location: index.php?module=administration&route=connexion');
            exit;
        }

        if ($route === 'connexion') {
            $this->controleur->connexion();
        } elseif ($route === 'moderation') {
            $this->controleur->moderation();
        } elseif ($route === 'catalogue') {
            $this->controleur->catalogue();
        } elseif ($route === 'ajouter_fournisseur' && $post) {
            $this->controleur->ajouterFournisseur();
        } elseif ($route === 'remplacer_logo' && $post) {
            $this->controleur->remplacerLogo();
        } else {
            http_response_code(404);
            die('Route inconnue');
        }
    }
}
