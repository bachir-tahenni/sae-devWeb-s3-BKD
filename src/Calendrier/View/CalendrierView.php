<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class CalendrierView extends Vue
{
    public function afficher(): void
    {
        $this->debutContenu();
        echo '<h1 class="h3 fw-bold mb-3">Calendrier</h1>';
        echo '<div class="alert alert-info">Page en construction.</div>';
        $this->afficherPage('Calendrier');
    }
}
