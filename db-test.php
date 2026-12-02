<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "spezibank"; // <-- Hier MUSS der Name der Datenbank hin, nicht der Tabelle!

// Verbindung zur Datenbank herstellen
$conn = new mysqli($servername, $username, $password, $dbname);

// Verbindung überprüfen
if ($conn->connect_error) {
    die("❌ Verbindung fehlgeschlagen: " . $conn->connect_error);
}

echo "✅ Datenbank erfolgreich verbunden!<br>";

// Prüfen, ob die Datenbank erkannt wurde
$result = $conn->query("SELECT DATABASE()");
$row = $result->fetch_row();
echo "Verbundene Datenbank: " . htmlspecialchars($row[0]);

// Optional: Kurz testen, ob deine Tabelle 'spezis' da ist
$tableCheck = $conn->query("SHOW TABLES LIKE 'spezis'");
if ($tableCheck->num_rows > 0) {
    echo "<br>✅ Tabelle 'spezis' wurde gefunden!";
} else {
    echo "<br>⚠️ Tabelle 'spezis' wurde noch nicht in der Datenbank erstellt.";
}

$conn->close();

?>