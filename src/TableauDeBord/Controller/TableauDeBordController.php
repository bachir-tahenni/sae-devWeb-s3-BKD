<?php
require_once __DIR__ . '/../View/TableauDeBordView.php';
require_once __DIR__ . '/../../Abonnement/Model/AbonnementModele.php';

class TableauDeBordController
{
    private $vue;
    private $modele;

    public function __construct($vue)
    {
        $this->vue = $vue;
        $this->modele = new AbonnementModele();
    }

    public function afficher()
    {
        $categorie = (int) ($_GET['categorie'] ?? 0);
        $abonnements = $this->modele->listeActifs($_SESSION['id_utilisateur'], $categorie);

        $coutMensuel = 0;
        $repartition = [];
        foreach ($abonnements as $a) {
            $coutMensuel = $coutMensuel + $a['cout_mensuel'];
            if (!isset($repartition[$a['categorie']])) {
                $repartition[$a['categorie']] = 0;
            }
            $repartition[$a['categorie']] = $repartition[$a['categorie']] + $a['cout_mensuel'];
        }
        arsort($repartition);

        $plusCouteux = $abonnements;
        usort($plusCouteux, 'comparerPrix');
        $plusCouteux = array_slice($plusCouteux, 0, 3);

        $this->vue->afficher($this->modele->categories(), $categorie, $coutMensuel, $repartition, $plusCouteux);
    }
}
