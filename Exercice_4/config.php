<?php
$host = "localhost";
$user = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS gestion_utilisateurs CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $pdo->exec("USE gestion_utilisateurs");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS utilisateurs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL
        )
    ");

    $columns = $pdo->query("SHOW COLUMNS FROM utilisateurs LIKE 'Age'")->fetch();
    if (!$columns) {
        $pdo->exec("ALTER TABLE utilisateurs ADD COLUMN Age INT NULL");
    }

} catch (PDOException $e) {
    die("Erreur connexion : " . $e->getMessage());
}
?>
