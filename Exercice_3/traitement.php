<?php
session_start();

$erreurs = [];

$nom = trim($_POST["nom"] ?? "");
$age = trim($_POST["age"] ?? "");
$email = trim($_POST["email"] ?? "");

if (empty($nom)) {
    $erreurs[] = "Le nom est obligatoire.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'email est invalide.";
}

if (!filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 120]])) {
    $erreurs[] = "L'âge doit être entre 1 et 120.";
}

if (empty($erreurs)) {
    $_SESSION["nom"] = $nom;
    setcookie("nom_utilisateur", $nom, time() + 24 * 60 * 60, "/");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Traitement</title>
</head>
<body>
    <h1>Résultat</h1>

    <?php if (!empty($erreurs)): ?>
        <h2>Erreurs :</h2>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="formulaire.php">Retour</a>
    <?php else: ?>
        <p>Nom : <?= htmlspecialchars($nom) ?></p>
        <p>Âge : <?= htmlspecialchars($age) ?></p>
        <p>Email : <?= htmlspecialchars($email) ?></p>
        <p>Les données sont validées, sécurisées, enregistrées dans la session et le cookie.</p>
        <a href="welcome.php">Continuer</a>
    <?php endif; ?>
</body>
</html>
