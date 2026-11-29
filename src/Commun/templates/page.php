<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> - Abonio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
<div class="container-fluid">
    <?php if (isset($_SESSION['role'])) : ?>
        <div class="row min-vh-100 flex-column flex-lg-row">
            <?php require __DIR__ . '/entete.php'; ?>
            <div class="col d-flex flex-column p-3 p-lg-4">
                <main class="flex-grow-1">
                    <?php if (isset($_SESSION['message'])) : ?>
                        <div class="alert alert-info"><?= e($_SESSION['message']) ?></div>
                        <?php unset($_SESSION['message']); ?>
                    <?php endif; ?>
                    <?= $contenu ?>
                </main>
                <?php require __DIR__ . '/pied.php'; ?>
            </div>
        </div>
    <?php else : ?>
        <div class="row min-vh-100">
            <section class="col-lg-6 bg-dark text-white d-flex flex-column justify-content-center p-4 p-lg-5">
                <p class="fs-3"><?php afficherLogo(); ?></p>
                <p class="h2 fw-bold">Tous vos abonnements, enfin au même endroit.</p>
                <ul class="d-none d-lg-block mt-3">
                    <li>Ajoutez et suivez vos abonnements</li>
                    <li>Visualisez ce qu'ils vous coûtent chaque mois</li>
                    <li>Anticipez les renouvellements et résiliez à temps</li>
                </ul>
            </section>
            <main class="col-lg-6 bg-white d-flex align-items-center justify-content-center p-4">
                <div class="col-12 col-md-8">
                    <?= $contenu ?>
                </div>
            </main>
        </div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
