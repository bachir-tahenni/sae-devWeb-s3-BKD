<?php
require_once __DIR__ . '/../View/AbonnementView.php';
require_once __DIR__ . '/../Model/AbonnementModele.php';

class AbonnementController
{
    private $vue;
    private $modele;

    public function __construct($vue)
    {
        $this->vue = $vue;
        $this->modele = new AbonnementModele();
    }

    public function liste()
    {
        $this->vue->liste($this->modele->liste($_SESSION['id_utilisateur']));
    }

    public function formulaire()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $valeurs = [
            'nom' => '',
            'prix' => '',
            'frequence' => 'mensuel',
            'date_renouvellement' => '',
            'id_categorie' => 0,
            'id_fournisseur' => 0
        ];
        $erreurs = [];

        if ($id > 0) {
            $valeurs = $this->modele->trouver($id, $_SESSION['id_utilisateur']);
            if ($valeurs == null) {
                http_response_code(404);
                die('Abonnement introuvable');
            }
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $valeurs = [
                'nom' => trim($_POST['nom'] ?? ''),
                'prix' => str_replace(',', '.', trim($_POST['prix'] ?? '')),
                'frequence' => $_POST['frequence'] ?? '',
                'date_renouvellement' => $_POST['date_renouvellement'] ?? '',
                'id_categorie' => (int) ($_POST['id_categorie'] ?? 0),
                'id_fournisseur' => (int) ($_POST['id_fournisseur'] ?? 0)
            ];

            if ($valeurs['nom'] == '') {
                $erreurs[] = 'Saisissez un nom.';
            }
            if (!is_numeric($valeurs['prix']) || $valeurs['prix'] < 0) {
                $erreurs[] = 'Saisissez un prix positif.';
            }
            if ($valeurs['frequence'] != 'mensuel' && $valeurs['frequence'] != 'annuel') {
                $erreurs[] = 'Choisissez une fréquence.';
            }
            if (!$this->dateValide($valeurs['date_renouvellement'])) {
                $erreurs[] = 'Saisissez la date de renouvellement.';
            }
            if (!$this->modele->categorieExiste($valeurs['id_categorie'])) {
                $erreurs[] = 'Choisissez une catégorie.';
            }
            if ($valeurs['id_fournisseur'] != 0 && !$this->modele->fournisseurExiste($valeurs['id_fournisseur'])) {
                $erreurs[] = 'Fournisseur inconnu.';
            }

            if (empty($erreurs)) {
                if ($id > 0) {
                    $this->modele->modifier($id, $_SESSION['id_utilisateur'], $valeurs);
                    $_SESSION['message'] = 'Abonnement modifié.';
                } else {
                    $this->modele->ajouter($_SESSION['id_utilisateur'], $valeurs);
                    $_SESSION['message'] = 'Abonnement ajouté.';
                }
                header('Location: index.php?module=abonnement&route=liste');
                exit;
            }
        }

        $this->vue->formulaire($id, $valeurs, $erreurs, $this->modele->categories(), $this->modele->fournisseurs());
    }

    private function dateValide($date)
    {
        $parties = explode('-', $date);
        if (count($parties) != 3) {
            return false;
        }
        return checkdate((int) $parties[1], (int) $parties[2], (int) $parties[0]);
    }
}
