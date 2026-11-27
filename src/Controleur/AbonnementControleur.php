<?php
class AbonnementControleur
{
    public function liste(): void
    {
        $titre = "Mes abonnements";
        require __DIR__ . "/../../vues/abonnement/liste.php";
    }
}
