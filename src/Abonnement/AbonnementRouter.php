<?php
require_once __DIR__ . '/Controller/AbonnementController.php';

class AbonnementRouter
{
    private $controleur;

    public function __construct($controleur)
    {
        $this->controleur = $controleur;
    }

    public function router()
    {
        $route = $_GET['route'] ?? 'liste';

        if ($route === 'liste') {
            $this->controleur->liste();
        } elseif ($route === 'formulaire') {
            $this->controleur->formulaire();
        } else {
            http_response_code(404);
            die('Route inconnue');
        }
    }
}
