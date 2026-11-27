<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titre ?? "Abonio", ENT_QUOTES, "UTF-8") ?> - Abonio</title>
</head>
<body>
  <header>
    <nav>
      <a href="index.php">Accueil</a> |
      <a href="index.php?module=tableau_de_bord&amp;action=afficher">Tableau de bord</a> |
      <a href="index.php?module=abonnement&amp;action=liste">Mes abonnements</a> |
      <a href="index.php?module=calendrier&amp;action=afficher">Calendrier</a>
    </nav>
  </header>

  <main>
