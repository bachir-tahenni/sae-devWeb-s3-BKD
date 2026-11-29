<?php
require_once __DIR__ . '/../View/CalendrierView.php';
require_once __DIR__ . '/../../Abonnement/Model/AbonnementModele.php';

class CalendrierController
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
        $mois = (int) ($_GET['mois'] ?? date('n'));
        $annee = (int) ($_GET['annee'] ?? date('Y'));
        if ($mois < 1 || $mois > 12 || $annee < 2000 || $annee > 2100) {
            $mois = (int) date('n');
            $annee = (int) date('Y');
        }
        $abonnements = $this->modele->listeActifs($_SESSION['id_utilisateur']);

        $nombreJours = (int) date('t', mktime(0, 0, 0, $mois, 1, $annee));
        $jours = [];
        foreach ($abonnements as $a) {
            $moisDebut = (int) date('n', strtotime($a['date_renouvellement']));
            $anneeDebut = (int) date('Y', strtotime($a['date_renouvellement']));

            if ($annee < $anneeDebut || ($annee == $anneeDebut && $mois < $moisDebut)) {
                continue;
            }
            if ($a['frequence'] == 'annuel' && $mois != $moisDebut) {
                continue;
            }

            $jour = (int) date('j', strtotime($a['date_renouvellement']));
            if ($jour > $nombreJours) {
                $jour = $nombreJours;
            }
            $jours[$jour][] = $a;
        }

        $this->vue->afficher($mois, $annee, $jours, $abonnements);
    }
}
