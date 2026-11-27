<?php
class TableauDeBordControleur
{
    public function afficher(): void
    {
        $titre = "Tableau de bord";
        require __DIR__ . "/../../vues/tableau_de_bord/afficher.php";
    }
}
