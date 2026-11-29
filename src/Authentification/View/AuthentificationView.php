<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class AuthentificationView extends Vue
{
    public function connexion($email, $erreur)
    {
        $this->debutContenu();
        ?>
        <div class="btn-group w-100 mb-4">
            <a class="btn btn-success" href="index.php?module=authentification&amp;route=connexion">Connexion</a>
            <a class="btn btn-outline-success" href="index.php?module=authentification&amp;route=inscription">Inscription</a>
        </div>
        <h1 class="h4 fw-bold mb-3">Me connecter</h1>
        <?php if ($erreur != '') : ?>
            <div class="alert alert-danger"><?= e($erreur) ?></div>
        <?php endif; ?>
        <form method="post" action="index.php?module=authentification&amp;route=connexion">
            <?= Csrf::champ() ?>
            <label class="form-label" for="email">Adresse e-mail</label>
            <input class="form-control mb-3" type="text" id="email" name="email" value="<?= e($email) ?>" required>
            <label class="form-label" for="mot_de_passe">Mot de passe</label>
            <input class="form-control mb-3" type="password" id="mot_de_passe" name="mot_de_passe" required>
            <button class="btn btn-success w-100">Se connecter</button>
        </form>
        <hr>
        <p class="text-center small">
            <a class="link-secondary" href="index.php?module=administration&amp;route=connexion">Espace administrateur</a></p>
        <?php
        $this->afficherPage('Connexion');
    }

    public function inscription($pseudo, $email, $erreurs)
    {
        $this->debutContenu();
        ?>
        <div class="btn-group w-100 mb-4">
            <a class="btn btn-outline-success" href="index.php?module=authentification&amp;route=connexion">Connexion</a>
            <a class="btn btn-success" href="index.php?module=authentification&amp;route=inscription">Inscription</a>
        </div>
        <h1 class="h4 fw-bold mb-3">Créer mon compte</h1>
        <?php foreach ($erreurs as $erreur) : ?>
            <div class="alert alert-danger py-2"><?= e($erreur) ?></div>
        <?php endforeach; ?>
        <form method="post" action="index.php?module=authentification&amp;route=inscription">
            <?= Csrf::champ() ?>
            <label class="form-label" for="pseudo">Pseudo</label>
            <input class="form-control mb-3" type="text" id="pseudo" name="pseudo" value="<?= e($pseudo) ?>" required>
            <label class="form-label" for="email">Adresse e-mail</label>
            <input class="form-control mb-3" type="text" id="email" name="email" value="<?= e($email) ?>" required>
            <label class="form-label" for="mot_de_passe">Mot de passe</label>
            <input class="form-control mb-3" type="password" id="mot_de_passe" name="mot_de_passe" required>
            <button class="btn btn-success w-100">Créer mon compte</button>
        </form>
        <?php
        $this->afficherPage('Inscription');
    }
}
