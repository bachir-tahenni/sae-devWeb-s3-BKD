<?php
require_once __DIR__ . '/Controller/CommunauteController.php';

class CommunauteRouter
{
    private $controleur;

    public function __construct($controleur)
    {
        $this->controleur = $controleur;
    }

    public function router()
    {
        $route = $_GET['route'] ?? 'afficher';
        $post = $_SERVER['REQUEST_METHOD'] == 'POST';

        if ($route === 'afficher') {
            $this->controleur->afficher();
        } elseif ($route === 'envoyer' && $post) {
            $this->controleur->envoyer();
        } elseif ($route === 'signaler' && $post) {
            $this->controleur->signaler();
        } elseif ($route === 'avis' && $post) {
            $this->controleur->donnerAvis();
        } else {
            http_response_code(404);
            die('Route inconnue');
        }
    }
}
