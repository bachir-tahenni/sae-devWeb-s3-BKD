<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class CalendrierView extends Vue
{
    public function afficher(): void
    {
        $this->debutContenu();
        echo '<h1>Calendrier</h1>';
        echo '<p>Page en construction.</p>';
        $this->afficherPage('Calendrier');
    }
}
