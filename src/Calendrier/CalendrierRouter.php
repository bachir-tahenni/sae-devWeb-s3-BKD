<?php
require_once __DIR__ . '/Controller/CalendrierController.php';

class CalendrierRouter
{
    public function __construct(private CalendrierController $controleur) {}

    public function router(): void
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
