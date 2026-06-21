<?php
$notes = [
    "Ali" => 14,
    "Sara" => 17,
    "Youssef" => 12,
    "Nora" => 19
];

$notes_croissantes = $notes;
asort($notes_croissantes);

$notes_decroissantes = $notes;
arsort($notes_decroissantes);

$notes_par_nom = $notes;
ksort($notes_par_nom);

$personnes_indice = [
    "El Amrani" => ["Ali", "Fès", 20],
    "Bennani" => ["Sara", "Rabat", 22],
    "Alaoui" => ["Nora", "Casablanca", 21]
];

$personnes_assoc = [
    "El Amrani" => ["prenom" => "Ali", "ville" => "Fès", "age" => 20],
    "Bennani" => ["prenom" => "Sara", "ville" => "Rabat", "age" => 22],
    "Alaoui" => ["prenom" => "Nora", "ville" => "Casablanca", "age" => 21]
];

function afficher_notes($tableau) {
    echo "<ul>";
    foreach ($tableau as $nom => $note) {
        echo "<li>$nom : $note</li>";
    }
    echo "</ul>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 2</title>
</head>
<body>
    <h1>Exercice 2</h1>

    <h2>1. Tableau associatif notes</h2>

    <h3>Tri par notes croissantes</h3>
    <?php afficher_notes($notes_croissantes); ?>

    <h3>Tri par notes décroissantes</h3>
    <?php afficher_notes($notes_decroissantes); ?>

    <h3>Tri par nom alphabétique</h3>
    <?php afficher_notes($notes_par_nom); ?>

    <h2>2. Tableau multidimensionnel indicé</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Ville</th>
            <th>Âge</th>
        </tr>
        <?php foreach ($personnes_indice as $nom => $infos): ?>
            <tr>
                <td><?= $nom ?></td>
                <td><?= $infos[0] ?></td>
                <td><?= $infos[1] ?></td>
                <td><?= $infos[2] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>3. Tableau multidimensionnel associatif</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Ville</th>
            <th>Âge</th>
        </tr>
        <?php foreach ($personnes_assoc as $nom => $infos): ?>
            <tr>
                <td><?= $nom ?></td>
                <td><?= $infos["prenom"] ?></td>
                <td><?= $infos["ville"] ?></td>
                <td><?= $infos["age"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
