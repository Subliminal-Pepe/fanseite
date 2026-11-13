<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "spezibank"; // Falls mit Bindestrich, unbedingt in phpMyAdmin prüfen, wie sie dort exakt heißt!

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Verbindung fehlgeschlagen: " . $conn->connect_error);
}

echo "✅ Erfolgreich mit der Datenbank verbunden!<br>";
$result = $conn->query("SELECT DATABASE()");
$row = $result->fetch_row();
echo "Verbundene Datenbank: " . htmlspecialchars($row[0]);

$conn->close();
?>