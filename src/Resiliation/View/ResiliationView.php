<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class ResiliationView extends Vue
{
    public function suivi($abonnements, $selection)
    {
        $this->debutContenu();
        ?>
        <h1 class="h3 fw-bold mb-3">Résiliations</h1>
        <?php if (empty($abonnements)) : ?>
            <div class="alert alert-info">Vous n'avez pas encore d'abonnement.</div>
        <?php else : ?>
            <div class="row g-3">
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-header fw-bold">Sélectionner un abonnement</div>
                        <div class="list-group list-group-flush">
                            <?php foreach ($abonnements as $a) : ?>
                                <a class="list-group-item list-group-item-action <?= ($selection != null && $a['id'] == $selection['id']) ? 'list-group-item-success' : '' ?>"
                                   href="index.php?module=resiliation&amp;route=suivi&amp;id=<?= $a['id'] ?>"><?= e($a['nom']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php if ($selection != null) : ?>
                    <div class="col-xl-8">
                        <div class="card card-body">
                            <h2 class="h4 fw-bold"><?= e($selection['nom']) ?></h2>
                            <?php if ($selection['statut'] == 'resilie') : ?>
                                <p><span class="badge text-bg-secondary">Résilié</span></p>
                            <?php else : ?>
                                <p>Prochain renouvellement : <strong><?= dateFr($selection['prochaine']) ?></strong></p>
                                <form method="post" action="index.php?module=resiliation&amp;route=resilier">
                                    <?= Csrf::champ() ?>
                                    <input type="hidden" name="id" value="<?= $selection['id'] ?>">
                                    <button class="btn btn-success">J'ai résilié cet abonnement</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php
        $this->afficherPage('Résiliations');
    }
}
