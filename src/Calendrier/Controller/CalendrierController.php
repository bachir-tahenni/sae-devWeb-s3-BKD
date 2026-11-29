<?php
require_once __DIR__ . '/../View/CalendrierView.php';

class CalendrierController
{
    public function __construct(private CalendrierView $vue) {}

    public function afficher(): void
    {
        $this->vue->afficher();
    }
}
