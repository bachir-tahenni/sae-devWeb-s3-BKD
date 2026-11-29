<?php
require_once __DIR__ . '/../View/CommunauteView.php';
require_once __DIR__ . '/../Model/CommunauteModele.php';

class CommunauteController
{
    private $vue;
    private $modele;

    public function __construct($vue)
    {
        $this->vue = $vue;
        $this->modele = new CommunauteModele();
    }

    public function afficher()
    {
        $communautes = $this->modele->communautes($_SESSION['id_utilisateur']);
        $fournisseur = (int) ($_GET['fournisseur'] ?? 0);

        if ($fournisseur > 0) {
            $this->verifierAcces($fournisseur);
        } elseif (!empty($communautes)) {
            $fournisseur = $communautes[0]['id'];
        }

        $messages = $this->modele->messages($fournisseur);
        foreach ($messages as $i => $message) {
            $messages[$i]['signale'] = $this->modele->dejaSignale($message['id'], $_SESSION['id_utilisateur']);
        }

        $this->vue->afficher($communautes, $fournisseur, $messages);
    }

    public function envoyer()
    {
        $fournisseur = (int) ($_POST['fournisseur'] ?? 0);
        $this->verifierAcces($fournisseur);
        $contenu = trim($_POST['contenu'] ?? '');

        if ($contenu != '') {
            $this->modele->ajouterMessage($fournisseur, $_SESSION['id_utilisateur'], $contenu);
            $_SESSION['message'] = 'Message envoyé.';
        }
        header('Location: index.php?module=communaute&route=afficher&fournisseur=' . $fournisseur);
        exit;
    }

    public function signaler()
    {
        $fournisseur = (int) ($_POST['fournisseur'] ?? 0);
        $this->verifierAcces($fournisseur);
        $idMessage = (int) ($_POST['message'] ?? 0);
        $message = $this->modele->trouverMessage($idMessage);

        if ($message
            && $message['id_fournisseur'] == $fournisseur
            && $message['id_utilisateur'] != $_SESSION['id_utilisateur']
            && !$this->modele->dejaSignale($idMessage, $_SESSION['id_utilisateur'])) {
            $this->modele->signaler($idMessage, $_SESSION['id_utilisateur']);
            $_SESSION['message'] = 'Message signalé à l\'administrateur.';
        }
        header('Location: index.php?module=communaute&route=afficher&fournisseur=' . $fournisseur);
        exit;
    }

    public function donnerAvis()
    {
        $fournisseur = (int) ($_POST['fournisseur'] ?? 0);
        $this->verifierAcces($fournisseur);
        $positif = $_POST['positif'] ?? '';
        $commentaire = trim($_POST['commentaire'] ?? '');

        if (($positif == '0' || $positif == '1') && $commentaire != '') {
            if ($this->modele->aDejaUnAvis($fournisseur, $_SESSION['id_utilisateur'])) {
                $this->modele->modifierAvis($fournisseur, $_SESSION['id_utilisateur'], $positif, $commentaire);
            } else {
                $this->modele->ajouterAvis($fournisseur, $_SESSION['id_utilisateur'], $positif, $commentaire);
            }
            $_SESSION['message'] = 'Votre avis est publié.';
        }
        header('Location: index.php?module=communaute&route=afficher&fournisseur=' . $fournisseur);
        exit;
    }

    private function verifierAcces($fournisseur)
    {
        foreach ($this->modele->communautes($_SESSION['id_utilisateur']) as $communaute) {
            if ($communaute['id'] == $fournisseur) {
                return;
            }
        }
        http_response_code(403);
        die("Vous n'avez pas accès à cette communauté");
    }
}
