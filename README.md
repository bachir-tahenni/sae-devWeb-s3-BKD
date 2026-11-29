# Abonio - Gestionnaire d'abonnements (SAE S3.01)

Squelette MVC par modules, sur le modèle des TP de R3.01 (TP4 à TP6). Pas encore de CSS.

```
abonio/
|-- data/
|   |-- abonio.sql          script de création de la base (sprint 1)
|   `-- abonio.sqlite       base SQLite
|-- public/index.php        routeur central : lit seulement "module"
`-- src/
    |-- Commun/
    |   |-- BDD.php         connexion PDO SQLite partagée
    |   |-- Xss.php         fonction e()
    |   |-- Csrf.php        jeton CSRF
    |   |-- Vue.php         capture du contenu (ob_start)
    |   |-- Template.php    gabarit commun
    |   `-- templates/      page.php, entete.php, pied.php
    |-- Accueil/
    |-- TableauDeBord/
    |-- Abonnement/
    `-- Calendrier/         chaque module : XxxRouter.php + Model/ View/ Controller/
```

## Lancer le site

Il faut seulement PHP avec l'extension `pdo_sqlite` (incluse dans XAMPP). Depuis le dossier du projet :

    php -S localhost:8000 -t public

Sous Windows avec XAMPP : double-cliquer sur `lancer-site.bat`.

Puis ouvrir http://localhost:8000

## Recréer la base

    php -r '$p = new PDO("sqlite:data/abonio.sqlite"); $p->exec(file_get_contents("data/abonio.sql"));'

## Ajouter un module

1. Créer `src/Module/` avec `Model/`, `View/`, `Controller/` et `ModuleRouter.php`
2. La vue hérite de `Vue` : `debutContenu()` puis `afficherPage($titre)`
3. Le routeur du module lit `route` et appelle le contrôleur
4. Ajouter le cas `module=...` dans `public/index.php` et le lien dans `entete.php`
