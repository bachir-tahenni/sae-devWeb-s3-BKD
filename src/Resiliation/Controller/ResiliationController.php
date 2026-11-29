<?php
require_once __DIR__ . '/../View/ResiliationView.php';
require_once __DIR__ . '/../../Abonnement/Model/AbonnementModele.php';

class ResiliationController
{
    private $vue;
    private $modele;

    public function __construct($vue)
    {
        $this->vue = $vue;
        $this->modele = new AbonnementModele();
    }

    public function suivi()
    {
        $abonnements = $this->modele->liste($_SESSION['id_utilisateur']);
        $id = (int) ($_GET['id'] ?? 0);
        $selection = null;

        if ($id > 0) {
            $selection = $this->modele->trouver($id, $_SESSION['id_utilisateur']);
            if ($selection == null) {
                http_response_code(404);
                die('Abonnement introuvable');
            }
        }
        $this->vue->suivi($abonnements, $selection);
    }

    public function resilier()
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($this->modele->trouver($id, $_SESSION['id_utilisateur']) == null) {
            http_response_code(400);
            die('Demande invalide');
        }
        $this->modele->resilier($id, $_SESSION['id_utilisateur']);
        $_SESSION['message'] = 'Abonnement marqué comme résilié.';
        header('Location: index.php?module=resiliation&route=suivi&id=' . $id);
        exit;
    }
}
