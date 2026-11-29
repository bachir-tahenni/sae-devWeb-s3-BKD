<?php
const MOIS = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

const COULEURS_CATEGORIES = [
    'Streaming' => 'warning',
    'Musique' => 'primary',
    'Télécom' => 'info',
    'Sport' => 'success'
];

function euros($montant)
{
    return number_format($montant, 2, ',', ' ') . ' €';
}

function dateFr($date)
{
    return date('d/m/Y', strtotime($date));
}

function ajouterMois($date, $nombre)
{
    $jour = (int) date('j', strtotime($date));
    $mois = (int) date('n', strtotime($date)) + $nombre;
    $annee = (int) date('Y', strtotime($date));

    while ($mois > 12) {
        $mois = $mois - 12;
        $annee = $annee + 1;
    }
    while (!checkdate($mois, $jour, $annee)) {
        $jour = $jour - 1;
    }
    return sprintf('%04d-%02d-%02d', $annee, $mois, $jour);
}

function prochaineDate($date, $frequence)
{
    if ($frequence == 'annuel') {
        $pas = 12;
    } else {
        $pas = 1;
    }

    $nombre = 0;
    $prochaine = $date;
    while ($prochaine < date('Y-m-d')) {
        $nombre = $nombre + $pas;
        $prochaine = ajouterMois($date, $nombre);
    }
    return $prochaine;
}

function comparerDates($a, $b)
{
    return strcmp($a['prochaine'], $b['prochaine']);
}

function comparerPrix($a, $b)
{
    if ($a['cout_mensuel'] == $b['cout_mensuel']) {
        return 0;
    }
    if ($a['cout_mensuel'] < $b['cout_mensuel']) {
        return 1;
    }
    return -1;
}

function afficherLogo()
{
    $fichier = __DIR__ . '/../../public/uploads/logo.png';
    if (file_exists($fichier)) {
        echo '<img src="uploads/logo.png?v=' . filemtime($fichier) . '" alt="" height="36"> ';
    } else {
        echo '<span class="badge bg-success">&#8635;</span> ';
    }
    echo '<span class="fw-bold">Abonio</span>';
}
