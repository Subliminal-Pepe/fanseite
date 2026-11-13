<?php
$titel = "Kontakt";
include "extras.php";

$fehler = "";
$erfolg = false;
$minValue = 1;
$Maximum = 30;

$name = "";
$spezi = "";
$email = "";
$password = "";
$gefunden = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Eingaben übernehmen
    $name = trim($_POST["name"] ??"");
    $spezi = trim($_POST["lieblings-spezi"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $gefunden = $_POST["how-did-you-find-us"] ?? "";

    // Validierung
    if ($name === "" || $email === "" || $password === "" || $gefunden === "") {
        $fehler = "Bitte fülle alle Pflichtfelder aus!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fehler = "Bitte gib eine gültige E-Mail-Adresse ein!";
    } elseif (strlen($password) < 8) {
        $fehler = "Das Passwort muss mindestens 8 Zeichen lang sein!";
    } elseif (!in_array($gefunden, [
        "google-search",
        "social Media",
        "reddit",
        "none_of_the_above"
    ], true)) {
        $fehler = "Bitte wähle eine gültige Antwort aus!";
    } else {
        $erfolg = true;
    }
}
?>

<?php if ($erfolg): ?>

    <h1>Danke, <?php echo htmlspecialchars($name); ?>!</h1>

    <p>
        Deine Lieblings-Spezi ist:
        <?php echo htmlspecialchars($spezi !== "" ? $spezi : "Keine Angabe"); ?>.
        Gute Wahl!
    </p>

<?php else: ?>

    <?php if ($fehler !== ""): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($fehler); ?>
        </p>
    <?php endif; ?>

    <form action="" method="post">

        <label for="name">Dein Name:</label>
        <input type="text" id="name" name="name" minlength="" maxlength="30"
            value="<?php echo htmlspecialchars($name); ?>">

        <br>

        <label for="lieblings-spezi">Was ist deine Lieblings-Spezi?</label>
        <input type="text" id="lieblings-spezi" name="lieblings-spezi"
            value="<?php echo htmlspecialchars($spezi); ?>">

        <br>

        <label for="email">E-Mail:</label>
        <input type="email" id="email" name="email"
            value="<?php echo htmlspecialchars($email); ?>">

        <br>

        <label for="password">Passwort:</label>
        <input type="password" id="password" name="password">

        <br>

        <label for="kontact_form">Wie hast du uns gefunden?</label>

        <select name="how-did-you-find-us" id="kontact_form">
            <option value="">Bitte auswählen</option>

            <option value="google-search">Durch die Google-Suche</option>
            <option value="social Media">Social Media</option>
            <option value="reddit">Reddit</option>
            <option value="none_of_the_above">Keine der Genannten</option>
        </select>

        <br>

        <button type="submit">Absenden</button>

    </form>

<?php endif; ?>

<?php include "footer.php"; ?>