
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Mein erstes PHP</title>
</head>
<body>
    <?php
    // Set timezone
    date_default_timezone_set('Europe/Berlin');

    // Get current hour
    $currentHour = (int) date("H");

    // Determine greeting
    if ($currentHour >= 5 && $currentHour < 12) {
        $greeting = "Morgen";
    } elseif ($currentHour >= 12 && $currentHour < 17) {
        $greeting = "Nachmittag";
    } elseif ($currentHour >= 17 && $currentHour < 21) {
        $greeting = "Abend";
    } else {
        $greeting = "Nacht";
    }
    ?>

    <h1>Guten <?php echo $greeting; ?>!</h1>

    <p>Heute ist der <?php echo date("d.m.Y"); ?>.</p>
    <p>Es ist <?php echo date("H:i"); ?> Uhr.</p>
</body>
</html>
