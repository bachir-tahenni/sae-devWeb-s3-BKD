<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class AccueilView extends Vue
{
    public function afficher(): void
    {
        $this->debutContenu();
        echo '<h1>Bienvenue sur Abonio</h1>';
        echo '<p>Tous vos abonnements, enfin au même endroit.</p>';
        $this->afficherPage('Accueil');
    }
}
