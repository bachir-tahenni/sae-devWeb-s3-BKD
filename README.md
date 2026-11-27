# Abonio - Gestionnaire d'abonnements (SAE S3.01)

Squelette MVC du projet. Pas encore de CSS.

```
abonio/
|-- public/index.php      point d'entrée unique + routeur (liste blanche)
|-- config/config.php     identifiants de la base de données
|-- sql/abonio.sql        création de la base (sprint 1)
|-- src/
|   |-- connexion.php     connexion PDO ($pdo)
|   |-- Controleur/       un contrôleur par module
|   `-- Modele/           (vide pour l'instant)
`-- vues/
    |-- commun/           entete.php (avec la nav) et pied.php
    |-- accueil/  tableau_de_bord/  abonnement/  calendrier/
    `-- erreur404.php
```

## Installation

1. Installer PHP et MySQL/MariaDB (XAMPP, WAMP, MAMP, Laragon...).
2. Importer `sql/abonio.sql` dans MySQL (phpMyAdmin > Importer).
3. Adapter `config/config.php` si votre MySQL a un mot de passe.

## Lancer le site

Depuis le dossier du projet :

    php -S localhost:8000 -t public

Sous Windows avec XAMPP : double-cliquer sur `lancer-site.bat`.

Puis ouvrir http://localhost:8000

## Ajouter une page

1. Créer le contrôleur dans `src/Controleur/`
2. Créer la vue dans `vues/<module>/`
3. Ajouter le `require_once` et la route dans `public/index.php`
4. Ajouter le lien dans `vues/commun/entete.php`
