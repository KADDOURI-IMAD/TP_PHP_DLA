<?php
function valider_url($url) {
    return filter_var($url, FILTER_VALIDATE_URL) &&
           preg_match('/^(http|https|ftp):\/\//i', $url);
}

function valider_age($age) {
    return preg_match('/^([1-9][0-9]?|0)$/', $age);
}

$chaine_html = "<h1> Bonjour mes amis</h1>";

$chaine1 = "pomme";
$chaine2 = "Banane";
$comparaison = strnatcasecmp($chaine1, $chaine2);

$url1 = "http://example.com";
$url2 = "ftp://example.com/fichier.txt";
$url3 = "abc.com";

$age1 = "25";
$age2 = "120";

$texte = "Bonjour, le langage PHP est \n populaire \n pour le développement web";
$methode1 = nl2br($texte);
$methode2 = preg_replace('/\n/', '<br />', $texte);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 1</title>
</head>
<body>
    <h1>Exercice 1</h1>

    <h2>1. Afficher HTML sans interprétation</h2>
    <p><?php echo htmlspecialchars($chaine_html); ?></p>

    <h2>2. Comparaison ordre alphabétique naturel</h2>
    <?php
    if ($comparaison < 0) {
        echo "<p>$chaine1 vient avant $chaine2</p>";
    } elseif ($comparaison > 0) {
        echo "<p>$chaine2 vient avant $chaine1</p>";
    } else {
        echo "<p>Les deux chaînes sont identiques.</p>";
    }
    ?>

    <h2>3. Validation URL HTTP / FTP</h2>
    <p><?php echo $url1 . " : " . (valider_url($url1) ? "Valide" : "Non valide"); ?></p>
    <p><?php echo $url2 . " : " . (valider_url($url2) ? "Valide" : "Non valide"); ?></p>
    <p><?php echo $url3 . " : " . (valider_url($url3) ? "Valide" : "Non valide"); ?></p>

    <h2>4. Validation âge inférieur à 100</h2>
    <p>Age <?php echo $age1; ?> : <?php echo valider_age($age1) ? "Valide" : "Non valide"; ?></p>
    <p>Age <?php echo $age2; ?> : <?php echo valider_age($age2) ? "Valide" : "Non valide"; ?></p>

    <h2>5. Remplacer \\n par &lt;br /&gt;</h2>
    <h3>Méthode fonction nl2br</h3>
    <p><?php echo $methode1; ?></p>

    <h3>Méthode expression régulière</h3>
    <p><?php echo $methode2; ?></p>
</body>
</html>
