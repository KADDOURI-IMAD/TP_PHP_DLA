<?php
session_start();

$nom_session = $_SESSION["nom"] ?? null;
$nom_cookie = $_COOKIE["nom_utilisateur"] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bienvenue</title>
</head>
<body>
    <h1>Page suivante</h1>

    <?php if ($nom_session): ?>
        <p>Bienvenue <?= htmlspecialchars($nom_session) ?>, votre nom est stocké dans la session.</p>
    <?php else: ?>
        <p>Aucune session trouvée.</p>
    <?php endif; ?>

    <?php if ($nom_cookie): ?>
        <p>Cookie trouvé : Bonjour <?= htmlspecialchars($nom_cookie) ?>.</p>
    <?php else: ?>
        <p>Aucun cookie trouvé.</p>
    <?php endif; ?>

    <p><a href="formulaire.php">Retour au formulaire</a></p>
</body>
</html>
