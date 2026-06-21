<?php
require "auth.php";
require "config.php";

$stmt = $pdo->query("SELECT nom, email, age FROM utilisateurs");
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste utilisateurs</title>
</head>
<body>
    <h1>Liste des utilisateurs</h1>
    <p>Connecté : <?= htmlspecialchars($_SESSION["user_nom"]) ?></p>

    <table border="1" cellpadding="8">
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Âge</th>
        </tr>
        <?php foreach ($utilisateurs as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u["nom"]) ?></td>
                <td><?= htmlspecialchars($u["email"]) ?></td>
                <td><?= htmlspecialchars($u["age"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="dashboard.php">Retour</a></p>
    <p><a href="logout.php">Déconnexion</a></p>
</body>
</html>
