<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class CommunauteView extends Vue
{
    public function afficher($communautes, $fournisseur, $messages)
    {
        $this->debutContenu();
        ?>
        <h1 class="h3 fw-bold mb-3">Communauté</h1>
        <?php if (empty($communautes)) : ?>
            <div class="alert alert-info">Ajoutez un abonnement avec un fournisseur pour rejoindre sa communauté.</div>
        <?php else : ?>
            <div class="row g-3">
                <div class="col-xl-3">
                    <div class="card">
                        <div class="card-header fw-bold">Mes communautés</div>
                        <div class="list-group list-group-flush">
                            <?php foreach ($communautes as $c) : ?>
                                <a class="list-group-item list-group-item-action <?= $c['id'] == $fournisseur ? 'list-group-item-success' : '' ?>"
                                   href="index.php?module=communaute&amp;route=afficher&amp;fournisseur=<?= $c['id'] ?>"><?= e($c['nom']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="card card-body mb-3">
                        <h2 class="h5 fw-bold">Discussions</h2>
                        <?php foreach ($messages as $m) : ?>
                            <div class="border-bottom pb-2 mb-2">
                                <strong><?= e($m['pseudo']) ?></strong>
                                <small class="text-muted"><?= dateFr($m['date_envoi']) ?></small>
                                <p class="mb-2"><?= nl2br(e($m['contenu'])) ?></p>
                                <?php if ($m['signale']) : ?>
                                    <span class="badge text-bg-secondary">Signalé</span>
                                <?php elseif ($m['id_utilisateur'] != $_SESSION['id_utilisateur']) : ?>
                                    <form method="post" action="index.php?module=communaute&amp;route=signaler">
                                        <?= Csrf::champ() ?>
                                        <input type="hidden" name="fournisseur" value="<?= $fournisseur ?>">
                                        <input type="hidden" name="message" value="<?= $m['id'] ?>">
                                        <button class="btn btn-outline-secondary btn-sm">Signaler</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                        <?php if (empty($messages)) : ?>
                            <p class="text-muted">Aucun message pour le moment.</p>
                        <?php endif; ?>

                        <form method="post" action="index.php?module=communaute&amp;route=envoyer">
                            <?= Csrf::champ() ?>
                            <input type="hidden" name="fournisseur" value="<?= $fournisseur ?>">
                            <label class="form-label" for="contenu">Votre message</label>
                            <textarea class="form-control mb-2" id="contenu" name="contenu" rows="3" required></textarea>
                            <button class="btn btn-success">Envoyer</button>
                        </form>
                    </div>

                    <form class="card card-body" method="post" action="index.php?module=communaute&amp;route=avis">
                        <?= Csrf::champ() ?>
                        <input type="hidden" name="fournisseur" value="<?= $fournisseur ?>">
                        <h2 class="h5 fw-bold">Laisser un avis sur le fournisseur</h2>
                        <select class="form-select w-auto mb-2" name="positif">
                            <option value="1">Positif</option>
                            <option value="0">Négatif</option>
                        </select>
                        <textarea class="form-control mb-2" name="commentaire" rows="3" required></textarea>
                        <div><button class="btn btn-success">Publier mon avis</button></div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        <?php
        $this->afficherPage('Communauté');
    }
}
