<?php
// db.php – Verbindung zur Datenbank
$host     = "localhost";
$datenbank = "Spezibank";
$benutzer = "root";
$passwort = "";          // bei XAMPP standardmäßig leer

$pdo = new PDO(
    "mysql:host=$host;dbname=$datenbank;charset=utf8mb4",
    $benutzer,
    $passwort
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);?>

<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <!-- <script src="trink.js"></script> -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/gsap@3.13/dist/gsap.min.js"></script> -->
    <script src="script.js"></script>
    <link rel="icon" type="image/x-icon" href="/imgs/favicon.svg">
    <title><?php echo $titel; ?> – Spezifische website</title>
</head>

<body>
    <header>
        <section class="hero">
            <h1 class="hero-titel">Willkomen auf einer Spezifischen Website </h1>
        </section>
        <nav>
            <a href="index.php" class="<?= basename($_SERVER["PHP_SELF"]) == "index.php" ? "active" : "" ?>">
                Willkomen
            </a>

            <a href="TRINK.php" class="<?= basename($_SERVER["PHP_SELF"]) == "TRINK.php" ? "active" : "" ?>">
                Trink Spezi
            </a>

            <a href="home.php" class="<?= basename($_SERVER["PHP_SELF"]) == "home.php" ? "active" : "" ?>">
                Home
            </a>

            <a href="top_spezis.php" class="<?= basename($_SERVER["PHP_SELF"]) == "top_spezis.php" ? "active" : "" ?>">
                Top Spezis
            </a>

            <a href="geschichte.php" class="<?= basename($_SERVER["PHP_SELF"]) == "geschichte.php" ? "active" : "" ?>">
                Die Geschichte
            </a>

            <a href="extras.php" class="<?= basename($_SERVER["PHP_SELF"]) == "extras.php" ? "active" : "" ?>">
                Extras
            </a>

        </nav>