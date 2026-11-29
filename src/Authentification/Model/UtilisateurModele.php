<?php
require_once __DIR__ . '/../../Commun/BDD.php';

class UtilisateurModele extends BDD
{
    public function parEmail($email)
    {
        $requete = self::$pdo->prepare('SELECT * FROM utilisateur WHERE email = ?');
        $requete->execute([strtolower($email)]);
        return $requete->fetch(PDO::FETCH_ASSOC);
    }

    public function creer($pseudo, $email, $motDePasse)
    {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
        $requete = self::$pdo->prepare('INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash) VALUES (?, ?, ?)');
        $requete->execute([$pseudo, strtolower($email), $hash]);
        return self::$pdo->lastInsertId();
    }
}
