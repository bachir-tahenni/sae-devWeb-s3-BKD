<?php
require_once __DIR__ . '/../View/AuthentificationView.php';
require_once __DIR__ . '/../Model/UtilisateurModele.php';

class AuthentificationController
{
    private $vue;
    private $modele;

    public function __construct($vue)
    {
        $this->vue = $vue;
        $this->modele = new UtilisateurModele();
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
            $utilisateur = $this->modele->parEmail($email);

            if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
                session_regenerate_id(true);
                $_SESSION['id_utilisateur'] = $utilisateur['id'];
                $_SESSION['pseudo'] = $utilisateur['pseudo'];
                $_SESSION['role'] = $utilisateur['role'];
                header('Location: index.php');
                exit;
            }
            $erreur = 'Adresse e-mail ou mot de passe incorrect.';
        }
        $this->vue->connexion($email, $erreur);
    }

    public function inscription()
    {
        if (isset($_SESSION['role'])) {
            header('Location: index.php');
            exit;
        }
        $pseudo = '';
        $email = '';
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pseudo = trim($_POST['pseudo'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            if ($this->modele->parEmail($email)) {
                $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
            }
            if ($motDePasse == '') {
                $erreurs[] = 'Saisissez un mot de passe.';
            }

            if (empty($erreurs)) {
                $id = $this->modele->creer($pseudo, $email, $motDePasse);
                session_regenerate_id(true);
                $_SESSION['id_utilisateur'] = $id;
                $_SESSION['pseudo'] = $pseudo;
                $_SESSION['role'] = 'utilisateur';
                $_SESSION['message'] = 'Votre compte est créé.';
                header('Location: index.php');
                exit;
            }
        }
        $this->vue->inscription($pseudo, $email, $erreurs);
    }

    public function deconnexion()
    {
        session_destroy();
        header('Location: index.php?module=authentification&route=connexion');
        exit;
    }
}
