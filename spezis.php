
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Meine Spiele</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Meine Spezis</h1>

    <?php
    // Array mit mindestens 5 Spielen
    $spiele = [
        "Sinalco",
        "Bluna",
        "Afri Cola",
        "Frucade",
        "Oettinger",
        "Paderborner"
    ];
    ?>

    <ul>
        <?php
        foreach ($spiele as $spiel) {
            echo "<li>$spiel</li>";
        }
        ?>
    </ul>

</body>
<?php include "footer.php"; ?>
