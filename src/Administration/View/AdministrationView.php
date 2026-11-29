<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class AdministrationView extends Vue
{
    public function connexion($email, $erreur)
    {
        $this->debutContenu();
        ?>
        <h1 class="h4 fw-bold mb-3">Espace administrateur</h1>
        <?php if ($erreur != '') : ?>
            <div class="alert alert-danger"><?= e($erreur) ?></div>
        <?php endif; ?>
        <form method="post" action="index.php?module=administration&amp;route=connexion">
            <?= Csrf::champ() ?>
            <label class="form-label" for="email">Adresse e-mail</label>
            <input class="form-control mb-3" type="text" id="email" name="email" value="<?= e($email) ?>" required>
            <label class="form-label" for="mot_de_passe">Mot de passe</label>
            <input class="form-control mb-3" type="password" id="mot_de_passe" name="mot_de_passe" required>
            <button class="btn btn-primary w-100">Se connecter</button>
        </form>
        <hr>
        <p class="text-center small">
            <a class="link-secondary" href="index.php?module=authentification&amp;route=connexion">Retour à la connexion utilisateur</a></p>
        <?php
        $this->afficherPage('Espace administrateur');
    }

    public function moderation($messages, $avis)
    {
        $this->debutContenu();
        ?>
        <h1 class="h3 fw-bold mb-3">Modération</h1>

        <h2 class="h5 fw-bold">Messages signalés</h2>
        <div class="table-responsive mb-4">
            <table class="table bg-white align-middle">
                <thead class="table-light">
                <tr><th>Contenu</th><th>Auteur</th><th>Communauté</th><th>Date</th></tr>
                </thead>
                <tbody>
                <?php foreach ($messages as $m) : ?>
                    <tr>
                        <td><?= nl2br(e($m['contenu'])) ?></td>
                        <td><?= e($m['pseudo']) ?></td>
                        <td><?= e($m['fournisseur']) ?></td>
                        <td><?= dateFr($m['date_envoi']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($messages)) : ?>
                    <tr><td colspan="4">Aucun message signalé.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h2 class="h5 fw-bold">Tous les avis</h2>
        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <thead class="table-light">
                <tr><th>Avis</th><th>Type</th><th>Auteur</th><th>Fournisseur</th><th>Date</th></tr>
                </thead>
                <tbody>
                <?php foreach ($avis as $a) : ?>
                    <tr>
                        <td><?= nl2br(e($a['commentaire'])) ?></td>
                        <td><?= $a['positif'] == 1 ? 'Positif' : 'Négatif' ?></td>
                        <td><?= e($a['pseudo']) ?></td>
                        <td><?= e($a['fournisseur']) ?></td>
                        <td><?= dateFr($a['date_avis']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($avis)) : ?>
                    <tr><td colspan="5">Aucun avis.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
        $this->afficherPage('Modération');
    }

    public function catalogue($fournisseurs)
    {
        $this->debutContenu();
        ?>
        <h1 class="h3 fw-bold mb-3">Catalogue et visuels</h1>
        <div class="row g-3 mb-3">
            <div class="col-lg-6">
                <form class="card card-body h-100" method="post" enctype="multipart/form-data"
                      action="index.php?module=administration&amp;route=remplacer_logo">
                    <?= Csrf::champ() ?>
                    <h2 class="h5 fw-bold">Logo du site</h2>
                    <div class="border rounded text-center bg-dark text-white fs-3 py-3 mb-2"><?php afficherLogo(); ?></div>
                    <input class="form-control mb-2" type="file" name="logo" accept="image/png" required>
                    <button class="btn btn-outline-success">Remplacer le logo</button>
                </form>
            </div>
            <div class="col-lg-6">
                <form class="card card-body h-100" method="post"
                      action="index.php?module=administration&amp;route=ajouter_fournisseur">
                    <?= Csrf::champ() ?>
                    <h2 class="h5 fw-bold">Ajouter un fournisseur</h2>
                    <label class="form-label" for="nom">Nom</label>
                    <input class="form-control mb-3" id="nom" name="nom" required>
                    <button class="btn btn-success">+ Ajouter un fournisseur</button>
                </form>
            </div>
        </div>
        <table class="table bg-white">
            <thead class="table-light"><tr><th>Fournisseur</th></tr></thead>
            <tbody>
            <?php foreach ($fournisseurs as $f) : ?>
                <tr><td><?= e($f['nom']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php
        $this->afficherPage('Catalogue et visuels');
    }
}
