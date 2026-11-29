<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class AbonnementView extends Vue
{
    public function liste(): void
    {
        $this->debutContenu();
        echo '<h1>Mes abonnements</h1>';
        echo '<p>Page en construction.</p>';
        $this->afficherPage('Mes abonnements');
    }
}
