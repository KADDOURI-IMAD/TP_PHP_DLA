<?php
require "auth.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>
    <h1>Bienvenue <?= htmlspecialchars($_SESSION["user_nom"]) ?></h1>

    <p>Vous êtes connecté.</p>

    <ul>
        <li><a href="users.php">Voir la liste des utilisateurs</a></li>
        <li><a href="logout.php">Déconnexion</a></li>
    </ul>
</body>
</html>
