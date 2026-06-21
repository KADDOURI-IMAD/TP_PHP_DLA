<?php
session_start();

$nom_cookie = $_COOKIE["nom_utilisateur"] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 3 - Formulaire</title>
</head>
<body>
    <h1>Exercice 3 - Formulaire utilisateur</h1>

    <?php if ($nom_cookie): ?>
        <p>Bienvenue à nouveau, <?= htmlspecialchars($nom_cookie) ?>.</p>
    <?php endif; ?>

    <form action="traitement.php" method="post">
        <label>Nom :</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Âge :</label><br>
        <input type="number" name="age" min="1" max="120" required><br><br>

        <label>Email :</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Envoyer</button>
    </form>

    <p><a href="welcome.php">Page suivante / session</a></p>
</body>
</html>
