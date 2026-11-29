<?php
require_once __DIR__ . '/../View/AdministrationView.php';
require_once __DIR__ . '/../Model/AdministrationModele.php';
require_once __DIR__ . '/../../Authentification/Model/UtilisateurModele.php';

class AdministrationController
{
    private $vue;
    private $modele;

    public function __construct($vue)
    {
        $this->vue = $vue;
        $this->modele = new AdministrationModele();
    }

    public function connexion()
    {
        if (isset($_SESSION['role'])) {
            header('Location: index.php');
            exit;
        }
        $email = '';
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';
            $modeleUtilisateur = new UtilisateurModele();
            $utilisateur = $modeleUtilisateur->parEmail($email);

            if ($utilisateur && $utilisateur['role'] == 'administrateur'
                && password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
                session_regenerate_id(true);
                $_SESSION['id_utilisateur'] = $utilisateur['id'];
                $_SESSION['pseudo'] = $utilisateur['pseudo'];
                $_SESSION['role'] = $utilisateur['role'];
                header('Location: index.php?module=administration&route=moderation');
                exit;
            }
            $erreur = 'Identifiants incorrects ou compte non administrateur.';
        }
        $this->vue->connexion($email, $erreur);
    }

    public function moderation()
    {
        $this->vue->moderation($this->modele->messagesSignales(), $this->modele->tousLesAvis());
    }

    public function catalogue()
    {
        $this->vue->catalogue($this->modele->fournisseurs());
    }

    public function ajouterFournisseur()
    {
        $nom = trim($_POST['nom'] ?? '');

        if ($nom == '') {
            $_SESSION['message'] = 'Saisissez un nom de fournisseur.';
        } elseif ($this->modele->fournisseurExiste($nom)) {
            $_SESSION['message'] = 'Ce fournisseur est déjà dans le catalogue.';
        } else {
            $this->modele->ajouterFournisseur($nom);
            $_SESSION['message'] = 'Fournisseur ajouté au catalogue.';
        }
        header('Location: index.php?module=administration&route=catalogue');
        exit;
    }

    public function remplacerLogo()
    {
        $dossier = __DIR__ . '/../../../public/uploads';

        if (!isset($_FILES['logo']) || $_FILES['logo']['error'] != 0) {
            $_SESSION['message'] = 'Choisissez une image à envoyer.';
        } else {
            $infos = getimagesize($_FILES['logo']['tmp_name']);
            if ($infos === false || $infos['mime'] != 'image/png') {
                $_SESSION['message'] = 'Le logo doit être une image PNG.';
            } else {
                if (!is_dir($dossier)) {
                    mkdir($dossier);
                }
                move_uploaded_file($_FILES['logo']['tmp_name'], $dossier . '/logo.png');
                $_SESSION['message'] = 'Logo remplacé.';
            }
        }
        header('Location: index.php?module=administration&route=catalogue');
        exit;
    }
}
