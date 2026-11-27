<?php
class AccueilControleur
{
    public function afficher(): void
    {
        $titre = "Accueil";
        require __DIR__ . "/../../vues/accueil/afficher.php";
    }
}
