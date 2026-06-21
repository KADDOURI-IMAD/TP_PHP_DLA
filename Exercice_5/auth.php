<?php
session_start();

if (!isset($_SESSION["user_nom"])) {
    header("Location: login.php");
    exit();
}
?>
