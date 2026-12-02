<?php
// Verbindung zur MariaDB-Datenbank im Docker-Netzwerk
$pdo = new PDO(
    'mysql:host=database;dbname=website;charset=utf8mb4',
    'website',
    'vRcDGwzPxA9AuVtZ35nsDAr3DE*!2MdH1nW$pGB38XG9btjYJJwNj3j@%2WmP7U5',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);
?>