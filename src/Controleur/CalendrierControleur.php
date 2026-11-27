<?php
class CalendrierControleur
{
    public function afficher(): void
    {
        $titre = "Calendrier";
        require __DIR__ . "/../../vues/calendrier/afficher.php";
    }
}
