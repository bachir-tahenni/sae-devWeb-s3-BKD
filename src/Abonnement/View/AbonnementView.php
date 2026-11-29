<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class AbonnementView extends Vue
{
    public function liste($abonnements)
    {
        $this->debutContenu();
        ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h3 fw-bold mb-0">Mes abonnements</h1>
            <a class="btn btn-success" href="index.php?module=abonnement&amp;route=formulaire">+ Ajouter un abonnement</a>
        </div>

        <?php if (empty($abonnements)) : ?>
            <div class="alert alert-info">Aucun abonnement à afficher.</div>
        <?php else : ?>
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Abonnement</th>
                            <th class="d-none d-lg-table-cell">Catégorie</th>
                            <th>Prix</th>
                            <th class="d-none d-lg-table-cell">Fréquence</th>
                            <th class="d-none d-lg-table-cell">Prochain renouvellement</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($abonnements as $a) : ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= e($a['nom']) ?></div>
                                    <div class="small text-muted"><?= e($a['fournisseur'] ?? '') ?></div>
                                    <div class="small d-lg-none">
                                        <?= e($a['categorie']) ?> -
                                        <?= $a['statut'] == 'resilie' ? 'Résilié' : dateFr($a['prochaine']) ?>
                                    </div>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <span class="badge text-bg-<?= COULEURS_CATEGORIES[$a['categorie']] ?? 'secondary' ?>">
                                        <?= e($a['categorie']) ?></span>
                                </td>
                                <td class="text-nowrap"><?= euros($a['prix']) ?></td>
                                <td class="d-none d-lg-table-cell"><?= $a['frequence'] == 'annuel' ? 'Annuel' : 'Mensuel' ?></td>
                                <td class="d-none d-lg-table-cell">
                                    <?= $a['statut'] == 'resilie' ? 'Résilié' : dateFr($a['prochaine']) ?>
                                </td>
                                <td>
                                    <a class="btn btn-outline-success btn-sm mb-1"
                                       href="index.php?module=abonnement&amp;route=formulaire&amp;id=<?= $a['id'] ?>">Modifier</a>
                                    <a class="btn btn-outline-secondary btn-sm mb-1"
                                       href="index.php?module=resiliation&amp;route=suivi&amp;id=<?= $a['id'] ?>">Sélectionner</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
        <?php
        $this->afficherPage('Mes abonnements');
    }

    public function formulaire($id, $valeurs, $erreurs, $categories, $fournisseurs)
    {
        if ($id > 0) {
            $titre = 'Modifier un abonnement';
        } else {
            $titre = 'Ajouter un abonnement';
        }

        $this->debutContenu();
        ?>
        <h1 class="h3 fw-bold mb-3"><?= $titre ?></h1>

        <?php foreach ($erreurs as $erreur) : ?>
            <div class="alert alert-danger py-2"><?= e($erreur) ?></div>
        <?php endforeach; ?>

        <form class="card card-body col-xl-8" method="post"
              action="index.php?module=abonnement&amp;route=formulaire&amp;id=<?= $id ?>">
            <?= Csrf::champ() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="id_fournisseur">Fournisseur</label>
                    <select class="form-select" id="id_fournisseur" name="id_fournisseur">
                        <option value="0">Autre / aucun</option>
                        <?php foreach ($fournisseurs as $f) : ?>
                            <option value="<?= $f['id'] ?>" <?= $valeurs['id_fournisseur'] == $f['id'] ? 'selected' : '' ?>>
                                <?= e($f['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="nom">Nom de l'abonnement</label>
                    <input class="form-control" id="nom" name="nom" value="<?= e($valeurs['nom']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="prix">Prix (€)</label>
                    <input class="form-control" id="prix" name="prix" value="<?= e($valeurs['prix']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="frequence">Fréquence de paiement</label>
                    <select class="form-select" id="frequence" name="frequence">
                        <option value="mensuel">Mensuelle</option>
                        <option value="annuel" <?= $valeurs['frequence'] == 'annuel' ? 'selected' : '' ?>>Annuelle</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="id_categorie">Catégorie</label>
                    <select class="form-select" id="id_categorie" name="id_categorie" required>
                        <option value="">Choisir une catégorie</option>
                        <?php foreach ($categories as $c) : ?>
                            <option value="<?= $c['id'] ?>" <?= $valeurs['id_categorie'] == $c['id'] ? 'selected' : '' ?>>
                                <?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="date_renouvellement">Date de renouvellement</label>
                    <input class="form-control" type="date" id="date_renouvellement" name="date_renouvellement"
                           value="<?= e($valeurs['date_renouvellement']) ?>" required>
                </div>
                <div class="col-12 text-end">
                    <button class="btn btn-success">Enregistrer l'abonnement</button>
                </div>
            </div>
        </form>
        <?php
        $this->afficherPage($titre);
    }
}
