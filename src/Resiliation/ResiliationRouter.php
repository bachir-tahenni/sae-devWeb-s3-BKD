<?php
require_once __DIR__ . '/Controller/ResiliationController.php';

class ResiliationRouter
{
    private $controleur;

    public function __construct($controleur)
    {
        $this->controleur = $controleur;
    }

    public function router()
    {
        $route = $_GET['route'] ?? 'suivi';

        if ($route === 'suivi') {
            $this->controleur->suivi();
        } elseif ($route === 'resilier' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->controleur->resilier();
        } else {
            http_response_code(404);
            die('Route inconnue');
        }
    }
}
