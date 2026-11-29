<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/../../Commun/Outils.php';

class AbonnementModele extends BDD
{
    public function liste($idUtilisateur)
    {
        $requete = self::$pdo->prepare(
            'SELECT abonnement.*, categorie.nom AS categorie, fournisseur.nom AS fournisseur
             FROM abonnement
             JOIN categorie ON categorie.id = abonnement.id_categorie
             LEFT JOIN fournisseur ON fournisseur.id = abonnement.id_fournisseur
             WHERE abonnement.id_utilisateur = ?'
        );
        $requete->execute([$idUtilisateur]);
        $abonnements = $requete->fetchAll(PDO::FETCH_ASSOC);

        foreach ($abonnements as $i => $abonnement) {
            $abonnements[$i]['prochaine'] = prochaineDate($abonnement['date_renouvellement'], $abonnement['frequence']);
            if ($abonnement['frequence'] == 'annuel') {
                $abonnements[$i]['cout_mensuel'] = $abonnement['prix'] / 12;
            } else {
                $abonnements[$i]['cout_mensuel'] = $abonnement['prix'];
            }
        }
        usort($abonnements, 'comparerDates');
        return $abonnements;
    }

    public function listeActifs($idUtilisateur, $idCategorie = 0)
    {
        $resultat = [];
        foreach ($this->liste($idUtilisateur) as $abonnement) {
            if ($abonnement['statut'] != 'resilie' && ($idCategorie == 0 || $abonnement['id_categorie'] == $idCategorie)) {
                $resultat[] = $abonnement;
            }
        }
        return $resultat;
    }

    public function trouver($id, $idUtilisateur)
    {
        foreach ($this->liste($idUtilisateur) as $abonnement) {
            if ($abonnement['id'] == $id) {
                return $abonnement;
            }
        }
        return null;
    }

    public function ajouter($idUtilisateur, $valeurs)
    {
        $requete = self::$pdo->prepare(
            'INSERT INTO abonnement (nom, prix, frequence, date_renouvellement, id_categorie, id_fournisseur, id_utilisateur)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([
            $valeurs['nom'],
            $valeurs['prix'],
            $valeurs['frequence'],
            $valeurs['date_renouvellement'],
            $valeurs['id_categorie'],
            $valeurs['id_fournisseur'] ?: null,
            $idUtilisateur
        ]);
    }

    public function modifier($id, $idUtilisateur, $valeurs)
    {
        $requete = self::$pdo->prepare(
            'UPDATE abonnement SET nom = ?, prix = ?, frequence = ?, date_renouvellement = ?,
                    id_categorie = ?, id_fournisseur = ?
             WHERE id = ? AND id_utilisateur = ?'
        );
        $requete->execute([
            $valeurs['nom'],
            $valeurs['prix'],
            $valeurs['frequence'],
            $valeurs['date_renouvellement'],
            $valeurs['id_categorie'],
            $valeurs['id_fournisseur'] ?: null,
            $id,
            $idUtilisateur
        ]);
    }

    public function resilier($id, $idUtilisateur)
    {
        $requete = self::$pdo->prepare("UPDATE abonnement SET statut = 'resilie' WHERE id = ? AND id_utilisateur = ?");
        $requete->execute([$id, $idUtilisateur]);
    }

    public function categories()
    {
        $requete = self::$pdo->query('SELECT * FROM categorie ORDER BY nom');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function fournisseurs()
    {
        $requete = self::$pdo->query('SELECT * FROM fournisseur ORDER BY nom');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function categorieExiste($id)
    {
        $requete = self::$pdo->prepare('SELECT COUNT(*) FROM categorie WHERE id = ?');
        $requete->execute([$id]);
        return $requete->fetchColumn() > 0;
    }

    public function fournisseurExiste($id)
    {
        $requete = self::$pdo->prepare('SELECT COUNT(*) FROM fournisseur WHERE id = ?');
        $requete->execute([$id]);
        return $requete->fetchColumn() > 0;
    }
}
