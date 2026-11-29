<?php
require_once __DIR__ . '/Controller/AbonnementController.php';

class AbonnementRouter
{
    public function __construct(private AbonnementController $controleur) {}

    public function router(): void
    {
        $route = $_GET['route'] ?? 'liste';

        if ($route === 'liste') {
            $this->controleur->liste();
        } else {
            http_response_code(404);
            die('Route inconnue');
        }
    }
}
