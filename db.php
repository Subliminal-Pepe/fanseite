<?php
// db.php – Verbindung zur Datenbank
$host     = "localhost";
$datenbank = "fanseite";
$benutzer = "root";
$passwort = "";          // bei XAMPP standardmäßig leer

$pdo = new PDO(
    "mysql:host=$host;dbname=$datenbank;charset=utf8mb4",
    $benutzer,
    $passwort
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);