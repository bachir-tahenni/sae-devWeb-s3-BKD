<?php
require_once __DIR__ . '/../../Commun/BDD.php';

class CommunauteModele extends BDD
{
    public function communautes($idUtilisateur)
    {
        $requete = self::$pdo->prepare(
            "SELECT DISTINCT fournisseur.id, fournisseur.nom
             FROM fournisseur
             JOIN abonnement ON abonnement.id_fournisseur = fournisseur.id
             WHERE abonnement.id_utilisateur = ? AND abonnement.statut != 'resilie'
             ORDER BY fournisseur.nom"
        );
        $requete->execute([$idUtilisateur]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function messages($idFournisseur)
    {
        $requete = self::$pdo->prepare(
            'SELECT message.*, utilisateur.pseudo
             FROM message
             JOIN utilisateur ON utilisateur.id = message.id_utilisateur
             WHERE message.id_fournisseur = ?
             ORDER BY message.date_envoi'
        );
        $requete->execute([$idFournisseur]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverMessage($idMessage)
    {
        $requete = self::$pdo->prepare('SELECT * FROM message WHERE id = ?');
        $requete->execute([$idMessage]);
        return $requete->fetch(PDO::FETCH_ASSOC);
    }

    public function ajouterMessage($idFournisseur, $idUtilisateur, $contenu)
    {
        $requete = self::$pdo->prepare(
            'INSERT INTO message (contenu, date_envoi, id_utilisateur, id_fournisseur) VALUES (?, ?, ?, ?)'
        );
        $requete->execute([$contenu, date('Y-m-d H:i:s'), $idUtilisateur, $idFournisseur]);
    }

    public function dejaSignale($idMessage, $idUtilisateur)
    {
        $requete = self::$pdo->prepare('SELECT COUNT(*) FROM signalement WHERE id_message = ? AND id_utilisateur = ?');
        $requete->execute([$idMessage, $idUtilisateur]);
        return $requete->fetchColumn() > 0;
    }

    public function signaler($idMessage, $idUtilisateur)
    {
        $requete = self::$pdo->prepare('INSERT INTO signalement (id_message, id_utilisateur) VALUES (?, ?)');
        $requete->execute([$idMessage, $idUtilisateur]);
    }

    public function aDejaUnAvis($idFournisseur, $idUtilisateur)
    {
        $requete = self::$pdo->prepare('SELECT COUNT(*) FROM avis WHERE id_fournisseur = ? AND id_utilisateur = ?');
        $requete->execute([$idFournisseur, $idUtilisateur]);
        return $requete->fetchColumn() > 0;
    }

    public function ajouterAvis($idFournisseur, $idUtilisateur, $positif, $commentaire)
    {
        $requete = self::$pdo->prepare(
            'INSERT INTO avis (positif, commentaire, date_avis, id_utilisateur, id_fournisseur) VALUES (?, ?, ?, ?, ?)'
        );
        $requete->execute([$positif, $commentaire, date('Y-m-d H:i:s'), $idUtilisateur, $idFournisseur]);
    }

    public function modifierAvis($idFournisseur, $idUtilisateur, $positif, $commentaire)
    {
        $requete = self::$pdo->prepare(
            'UPDATE avis SET positif = ?, commentaire = ?, date_avis = ? WHERE id_fournisseur = ? AND id_utilisateur = ?'
        );
        $requete->execute([$positif, $commentaire, date('Y-m-d H:i:s'), $idFournisseur, $idUtilisateur]);
    }
}
