<?php
require_once __DIR__ . '/../../Commun/BDD.php';

class AdministrationModele extends BDD
{
    public function messagesSignales()
    {
        $requete = self::$pdo->query(
            'SELECT DISTINCT message.id, message.contenu, message.date_envoi, utilisateur.pseudo, fournisseur.nom AS fournisseur
             FROM signalement
             JOIN message ON message.id = signalement.id_message
             JOIN utilisateur ON utilisateur.id = message.id_utilisateur
             JOIN fournisseur ON fournisseur.id = message.id_fournisseur
             ORDER BY message.date_envoi DESC'
        );
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tousLesAvis()
    {
        $requete = self::$pdo->query(
            'SELECT avis.*, utilisateur.pseudo, fournisseur.nom AS fournisseur
             FROM avis
             JOIN utilisateur ON utilisateur.id = avis.id_utilisateur
             JOIN fournisseur ON fournisseur.id = avis.id_fournisseur
             ORDER BY avis.date_avis DESC'
        );
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function fournisseurs()
    {
        $requete = self::$pdo->query('SELECT * FROM fournisseur ORDER BY nom');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function fournisseurExiste($nom)
    {
        $requete = self::$pdo->prepare('SELECT COUNT(*) FROM fournisseur WHERE LOWER(nom) = LOWER(?)');
        $requete->execute([$nom]);
        return $requete->fetchColumn() > 0;
    }

    public function ajouterFournisseur($nom)
    {
        $requete = self::$pdo->prepare('INSERT INTO fournisseur (nom) VALUES (?)');
        $requete->execute([$nom]);
    }
}
