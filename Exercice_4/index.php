<?php
require "config.php";

$message = "";

if (isset($_POST["ajouter"])) {
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $age = trim($_POST["age"]);

    if (!empty($nom) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, Age) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$nom, $email, $age]);
            $message = "Utilisateur ajouté.";
        } catch (PDOException $e) {
            $message = "Erreur : email existe déjà.";
        }
    }
}

if (isset($_POST["modifier_age"])) {
    $id = $_POST["id"];
    $age = $_POST["age_update"];

    $stmt = $pdo->prepare("UPDATE utilisateurs SET Age = ? WHERE id = ?");
    $stmt->execute([$age, $id]);
    $message = "Âge modifié.";
}

if (isset($_POST["supprimer"])) {
    $id = $_POST["id_delete"];

    $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Utilisateur supprimé.";
}

$utilisateurs = $pdo->query("SELECT * FROM utilisateurs")->fetchAll(PDO::FETCH_ASSOC);
$noms = $pdo->query("SELECT nom FROM utilisateurs")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 4 - PDO</title>
</head>
<body>
    <h1>Exercice 4 - Gestion utilisateurs avec PDO</h1>

    <?php if ($message): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>

    <h2>Ajouter un utilisateur</h2>
    <form method="post">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="number" name="age" placeholder="Age">
        <button type="submit" name="ajouter">Ajouter</button>
    </form>

    <h2>Tous les utilisateurs</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Age</th>
        </tr>
        <?php foreach ($utilisateurs as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u["id"]) ?></td>
                <td><?= htmlspecialchars($u["nom"]) ?></td>
                <td><?= htmlspecialchars($u["email"]) ?></td>
                <td><?= htmlspecialchars($u["Age"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Afficher seulement les noms</h2>
    <ul>
        <?php foreach ($noms as $n): ?>
            <li><?= htmlspecialchars($n["nom"]) ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Modifier l'âge d'un utilisateur</h2>
    <form method="post">
        <input type="number" name="id" placeholder="ID utilisateur" required>
        <input type="number" name="age_update" placeholder="Nouvel âge" required>
        <button type="submit" name="modifier_age">Modifier</button>
    </form>

    <h2>Supprimer un utilisateur</h2>
    <form method="post">
        <input type="number" name="id_delete" placeholder="ID utilisateur" required>
        <button type="submit" name="supprimer">Supprimer</button>
    </form>
</body>
</html>
