<?php
require_once __DIR__ . '/Controller/AuthentificationController.php';

class AuthentificationRouter
{
    private $controleur;

    public function __construct($controleur)
    {
        $this->controleur = $controleur;
    }

    public function router()
    {
        $route = $_GET['route'] ?? 'connexion';

        if ($route === 'connexion') {
            $this->controleur->connexion();
        } elseif ($route === 'inscription') {
            $this->controleur->inscription();
        } elseif ($route === 'deconnexion' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->controleur->deconnexion();
        } else {
            http_response_code(404);
            die('Route inconnue');
        }
    }
}
