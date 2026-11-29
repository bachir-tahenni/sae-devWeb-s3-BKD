<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class TableauDeBordView extends Vue
{
    public function afficher(): void
    {
        $this->debutContenu();
        echo '<h1>Tableau de bord</h1>';
        echo '<p>Page en construction.</p>';
        $this->afficherPage('Tableau de bord');
    }
}
