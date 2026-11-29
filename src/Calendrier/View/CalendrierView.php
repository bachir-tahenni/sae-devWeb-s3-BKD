<?php
require_once __DIR__ . '/../../Commun/Vue.php';

class CalendrierView extends Vue
{
    public function afficher($mois, $annee, $jours, $abonnements)
    {
        $moisPrecedent = $mois - 1;
        $anneePrecedente = $annee;
        if ($moisPrecedent == 0) {
            $moisPrecedent = 12;
            $anneePrecedente = $annee - 1;
        }
        $moisSuivant = $mois + 1;
        $anneeSuivante = $annee;
        if ($moisSuivant == 13) {
            $moisSuivant = 1;
            $anneeSuivante = $annee + 1;
        }

        $premierJour = (int) date('N', mktime(0, 0, 0, $mois, 1, $annee));
        $nombreJours = (int) date('t', mktime(0, 0, 0, $mois, 1, $annee));

        $this->debutContenu();
        ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h3 fw-bold mb-0">Calendrier des renouvellements</h1>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-outline-success"
                   href="index.php?module=calendrier&amp;route=afficher&amp;mois=<?= $moisPrecedent ?>&amp;annee=<?= $anneePrecedente ?>">&lsaquo;</a>
                <strong><?= MOIS[$mois] ?> <?= $annee ?></strong>
                <a class="btn btn-outline-success"
                   href="index.php?module=calendrier&amp;route=afficher&amp;mois=<?= $moisSuivant ?>&amp;annee=<?= $anneeSuivante ?>">&rsaquo;</a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-9">
                <div class="table-responsive">
                    <table class="table table-bordered bg-white" style="table-layout: fixed">
                        <thead>
                        <tr class="text-center">
                            <th>Lun</th><th>Mar</th><th>Mer</th><th>Jeu</th><th>Ven</th><th>Sam</th><th>Dim</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <?php for ($i = 1; $i < $premierJour; $i++) : ?>
                                <td></td>
                            <?php endfor; ?>

                            <?php for ($jour = 1; $jour <= $nombreJours; $jour++) : ?>
                                <td>
                                    <div><?= $jour ?></div>
                                    <?php if (isset($jours[$jour])) : ?>
                                        <?php foreach ($jours[$jour] as $a) : ?>
                                            <a class="badge d-block text-truncate text-decoration-none mb-1 text-bg-<?= COULEURS_CATEGORIES[$a['categorie']] ?? 'secondary' ?>"
                                               href="index.php?module=resiliation&amp;route=suivi&amp;id=<?= $a['id'] ?>"
                                               title="<?= e($a['nom']) ?> - <?= euros($a['prix']) ?>"><?= e($a['nom']) ?></a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                                <?php if (($jour + $premierJour - 1) % 7 == 0) : ?>
                                    </tr><tr>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php $reste = ($premierJour - 1 + $nombreJours) % 7; ?>
                            <?php if ($reste != 0) : ?>
                                <?php for ($i = $reste; $i < 7; $i++) : ?>
                                    <td></td>
                                <?php endfor; ?>
                            <?php endif; ?>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-xl-3">
                <div class="card">
                    <div class="card-header fw-bold">Prochaines échéances</div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($abonnements as $a) : ?>
                            <a class="list-group-item list-group-item-action"
                               href="index.php?module=resiliation&amp;route=suivi&amp;id=<?= $a['id'] ?>">
                                <strong><?= e($a['nom']) ?></strong>
                                <div class="small"><?= dateFr($a['prochaine']) ?> - <?= euros($a['prix']) ?></div>
                            </a>
                        <?php endforeach; ?>
                        <?php if (empty($abonnements)) : ?>
                            <div class="list-group-item text-muted">Aucune échéance.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $this->afficherPage('Calendrier');
    }
}
