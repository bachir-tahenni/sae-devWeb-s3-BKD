<?php
require_once __DIR__ . '/../View/TableauDeBordView.php';

class TableauDeBordController
{
    public function __construct(private TableauDeBordView $vue) {}

    public function afficher(): void
    {
        $this->vue->afficher();
    }
}
