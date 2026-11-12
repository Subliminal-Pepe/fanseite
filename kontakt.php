<?php
$titel = "Kontakt";
include "header.php";
?>
<br>

<form form_id="kontact_form">
    <label for="emails">email:</label>
    <input type="email" id="email" name="email" multiple pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
        placeholder="example@example.com" required> <br>
    <label for="name"> Name: </label>
    <input type="form" id="name" name="name"> <br>
    <label for="password">Password: </label>
    <input type="form" id="kontakt" name="password"> <br>

    <label for="form">Wie hast du uns gefunden:</label>

    <select name="how-did-you-find-us" id="kontact_form">
        <option value="google-search">Durch die Google suche</option>
        <option value="social Media">Socaial media</option>
        <option value="reddit">Reddit</option>
        <option value="none_of_the_above">Keine der Genanten</option>
        <button name="fulltext" value="1">Registrieren</button>
    </select>
</form>
</main>
<?php include "footer.php"; ?>