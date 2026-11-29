<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class AbonnementView extends Vue
{
    public function liste(): void
    {
        $this->debutContenu();
        echo '<h1 class="h3 fw-bold mb-3">Mes abonnements</h1>';
        echo '<div class="alert alert-info">Page en construction.</div>';
        $this->afficherPage('Mes abonnements');
    }
}
