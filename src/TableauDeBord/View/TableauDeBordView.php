<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class TableauDeBordView extends Vue
{
    public function afficher(): void
    {
        $this->debutContenu();
        echo '<h1 class="h3 fw-bold mb-3">Tableau de bord</h1>';
        echo '<div class="alert alert-info">Page en construction.</div>';
        $this->afficherPage('Tableau de bord');
    }
}
