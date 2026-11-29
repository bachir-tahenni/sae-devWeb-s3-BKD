<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class AccueilView extends Vue
{
    public function afficher(): void
    {
        $this->debutContenu();
        echo '<div class="card card-body text-center py-5">';
        echo '<h1 class="fw-bold">Bienvenue sur Abonio</h1>';
        echo '<p class="lead mb-0">Tous vos abonnements, enfin au même endroit.</p>';
        echo '</div>';
        $this->afficherPage('Accueil');
    }
}
