<?php
require_once __DIR__ . '/Controller/TableauDeBordController.php';

class TableauDeBordRouter
{
    private $controleur;

    public function __construct($controleur)
    {
        $this->controleur = $controleur;
    }

    public function router()
    {
        $route = $_GET['route'] ?? 'afficher';

        if ($route === 'afficher') {
            $this->controleur->afficher();
        } else {
            http_response_code(404);
            die('Route inconnue');
        }
    }
}
