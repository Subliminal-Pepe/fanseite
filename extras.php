<?php
$titel = "Extras";
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="script.js" defer></script>
    <link rel="stylesheet" href="style.css">

    <link rel="icon" type="image/x-icon" href="/imgs/favicon.svg">

    <title><?php echo htmlspecialchars($titel); ?> – Spezifische Website</title>
</head>

<body>

    <header>
        <section>
            <h1><?php echo htmlspecialchars($titel); ?></h1>
        </section>

        <nav>
            <a href="rechner.php"
                class="<?= basename($_SERVER["PHP_SELF"]) == "rechner.php" ? "active" : "" ?>">
                Taschenrechner
            </a>

            <a href="kontakt.php"
                class="<?= basename($_SERVER["PHP_SELF"]) == "kontakt.php" ? "active" : "" ?>">
                Kontakt
            </a>

            <a href="hallo.php"
                class="<?= basename($_SERVER["PHP_SELF"]) == "hallo.php" ? "active" : "" ?>">
                Hallo
            </a>
        </nav>
    </header>

    <main>
        <h1>Hier ist die Tür!</h1>

        <button class="leave-now" id="leave-now" onclick="window.location.href='home.php'">
            Home
        </button>

    <?php include "footer.php"; ?>