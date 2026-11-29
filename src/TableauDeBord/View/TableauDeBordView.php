<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class TableauDeBordView extends Vue
{
    public function afficher($categories, $categorie, $coutMensuel, $repartition, $plusCouteux)
    {
        $this->debutContenu();
        ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h3 fw-bold mb-0">Tableau de bord</h1>
            <form class="d-flex flex-wrap gap-2" method="get" action="index.php">
                <input type="hidden" name="module" value="tableau_de_bord">
                <input type="hidden" name="route" value="afficher">
                <select class="form-select w-auto" name="categorie">
                    <option value="0">Toutes les catégories</option>
                    <?php foreach ($categories as $c) : ?>
                        <option value="<?= $c['id'] ?>" <?= $categorie == $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-outline-success">Filtrer</button>
            </form>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-xl-3">
                <div class="card card-body bg-success-subtle">
                    <div class="small">Coût mensuel estimé</div>
                    <div class="fs-3 fw-bold"><?= euros($coutMensuel) ?></div>
                </div>
            </div>
        </div>

        <?php if (empty($plusCouteux)) : ?>
            <div class="alert alert-info">Aucun abonnement actif pour le moment.</div>
        <?php else : ?>
            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="card card-body h-100">
                        <h2 class="h5 fw-bold">Répartition par catégorie</h2>
                        <?php foreach ($repartition as $nom => $montant) : ?>
                            <?php $pourcentage = $coutMensuel > 0 ? round($montant / $coutMensuel * 100) : 0; ?>
                            <div class="d-flex justify-content-between small">
                                <span><?= e($nom) ?></span>
                                <strong><?= euros($montant) ?></strong>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-<?= COULEURS_CATEGORIES[$nom] ?? 'secondary' ?>"
                                     style="width: <?= $pourcentage ?>%"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-body h-100">
                        <h2 class="h5 fw-bold">Abonnements les plus coûteux</h2>
                        <ol class="list-group list-group-numbered">
                            <?php foreach ($plusCouteux as $a) : ?>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span class="me-auto ms-2"><?= e($a['nom']) ?></span>
                                    <strong><?= euros($a['cout_mensuel']) ?> / mois</strong>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php
        $this->afficherPage('Tableau de bord');
    }
}
