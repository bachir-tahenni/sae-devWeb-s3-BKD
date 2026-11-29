<?php
require_once __DIR__ . '/../View/AccueilView.php';

class AccueilController
{
    public function __construct(private AccueilView $vue) {}

    public function afficher(): void
    {
        $this->vue->afficher();
    }
}
