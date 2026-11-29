<?php
require_once __DIR__ . '/../View/AbonnementView.php';

class AbonnementController
{
    public function __construct(private AbonnementView $vue) {}

    public function liste(): void
    {
        $this->vue->liste();
    }
}
