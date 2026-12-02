# Tag 4 · Teil 2: Formulare – Daten vom Besucher empfangen 📨

⏱️ **Dauer:** ca. 1,5 Stunden

## Worum geht's?

Bisher spricht deine Seite nur **zum** Besucher. Mit Formularen kann der Besucher **antworten**: Er gibt etwas ein, klickt auf „Absenden“, und dein PHP-Programm auf dem Server bekommt die Daten.

```mermaid
sequenceDiagram
    actor Besucher
    participant F as 📝 Formular (Browser)
    participant P as 🧠 danke.php (Server)
    Besucher->>F: tippt Name + Nachricht
    Besucher->>F: klickt "Absenden"
    F->>P: POST: name=Lena&nachricht=Coole Seite!
    P->>P: $_POST["name"] lesen,<br/>prüfen, verarbeiten
    P-->>Besucher: "Danke, Lena!"
```

## GET und POST

Ein Formular kann seine Daten auf zwei Arten schicken:

| | `method="get"` | `method="post"` |
|---|---|---|
| Wo stehen die Daten? | sichtbar **in der URL**: `suche.php?begriff=mario` | unsichtbar im „Körper“ der Anfrage |
| In PHP lesen mit | `$_GET["begriff"]` | `$_POST["begriff"]` |
| Gut für | Suchen, Filter, Links zum Teilen | Formulare, die etwas **speichern** oder **ändern** |

## Ein Formular und sein PHP-Gegenstück

**`kontakt.html`** (oder `kontakt.php`):

```html
<form action="danke.php" method="post">
    <label for="name">Dein Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="lieblingsspiel">Dein Lieblingsspiel:</label>
    <input type="text" id="lieblingsspiel" name="lieblingsspiel">

    <button type="submit">Absenden</button>
</form>
```

**`danke.php`**:

```php
<?php
$name = $_POST["name"] ?? "";
$spiel = $_POST["lieblingsspiel"] ?? "";
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Danke!</title>
</head>
<body>
    <h1>Danke, <?php echo htmlspecialchars($name); ?>!</h1>
    <p>Dein Lieblingsspiel ist also <?php echo htmlspecialchars($spiel); ?>. Gute Wahl!</p>
</body>
</html>
```

Was bedeutet das alles?

| Code | Erklärung |
|---|---|
| `action="danke.php"` | An welche Datei werden die Daten geschickt? |
| `name="name"` | Unter **diesem Namen** kommt der Wert in PHP an. **Ohne `name`-Attribut wird ein Feld nicht übertragen!** |
| `$_POST["name"]` | Holt den Wert des Feldes mit `name="name"`. |
| `?? ""` | „Falls es das Feld nicht gibt, nimm einen leeren Text.“ Verhindert Fehlermeldungen. |
| `htmlspecialchars(…)` | **Sicherheit!** Macht gefährliche Zeichen wie `<` und `>` harmlos. Warum? Siehe Aufgabe 3. |

---

## 🟢 Basis

### Aufgabe 1: Dein erstes Formular mit Antwort

1. Baue das Beispiel oben nach (`kontakt.html` + `danke.php`). Wenn du an Tag 1 schon ein Kontaktformular gebaut hast, erweitere es: `action`, `method` und `name`-Attribute ergänzen.
2. Teste es über `http://localhost/fanseite/kontakt.html`.
3. Ändere `method="post"` testweise in `method="get"` (im Formular) und `$_POST` in `$_GET` (in PHP). Was siehst du jetzt in der Adresszeile nach dem Absenden? Stell danach wieder auf `post` zurück.

### Aufgabe 2: Eingaben prüfen

Was passiert, wenn jemand das Namensfeld leer lässt? (`required` im HTML verhindert das zwar – aber das kann man umgehen! Probier mal: `F12` → das `required` im HTML-Code löschen → absenden.)

Prüfe deshalb **in PHP**, ob ein Name eingegeben wurde:

```php
<?php
$name = trim($_POST["name"] ?? "");   // trim entfernt Leerzeichen am Anfang/Ende

if ($name === "") {
    echo "<p>Bitte gib einen Namen ein! <a href='kontakt.html'>Zurück</a></p>";
} else {
    echo "<h1>Danke, " . htmlspecialchars($name) . "!</h1>";
}
?>
```

> 💡 **Merke dir diese Regel für immer:** Prüfe Eingaben **immer auf dem Server**. Alles, was im Browser passiert, kann der Besucher manipulieren.

### Aufgabe 3: Sicherheitstest – warum `htmlspecialchars`?

1. Entferne in `danke.php` **vorübergehend** das `htmlspecialchars(…)` um `$name`.
2. Gib als Namen ein: `<b>Hallo</b>` → Was passiert?
	-> Es wird im code übernommen
3. Gib als Namen ein: `<script>alert("Gehackt!")</script>` → Was passiert?
	Wird auch einfach Übernommen.
4. Bau das `htmlspecialchars` wieder ein und probiere es erneut. Was ist der Unterschied? Schau in den Seitenquelltext (`Strg + U`)!
	Der Befehl wird einfach als Name Genomen ohne ihm irgend eine Wichtigkeit zu geben.

**Was hast du gerade gemacht?** Das nennt man **Cross-Site-Scripting (XSS)**. Stell dir vor, so etwas steht in einem Gästebuch, das **alle** Besucher sehen – dann würde der Code bei jedem Besucher ausgeführt. Echte Angreifer würden statt `alert` z. B. Login-Daten stehlen.

> ⚠️ **Regel:** Alles, was ein Besucher eingegeben hat, wird vor der Ausgabe mit `htmlspecialchars()` behandelt. Immer!

✅ **Geschafft, wenn:** Dein Formular Daten an PHP schickt, PHP sie (sicher!) anzeigt und leere Eingaben abfängt.

---

## 🟡 Aufbau I

### Aufgabe 4: Formular und Antwort in einer Datei

Profis bauen Formular und Verarbeitung oft in **eine** Datei. Die Datei schickt die Daten an sich selbst und prüft, ob sie gerade per POST aufgerufen wurde:

```php
<?php
$fehler = "";
$erfolg = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Formular wurde abgeschickt → prüfen
    // … $fehler setzen oder $erfolg = true
}
?>
<!-- Danach: HTML mit Formular. Bei Erfolg Danke-Text statt Formular zeigen.
     Bei Fehler die Fehlermeldung über dem Formular anzeigen. -->
```

Baue `kontakt.php` so um.

### Aufgabe 5: Mehr Prüfungen

- Der Name muss mindestens 2 und höchstens 30 Zeichen lang sein (`mb_strlen()`).
- Die Nachricht darf höchstens 500 Zeichen haben.
- Bei einem Fehler bleiben die bereits eingegebenen Werte im Formular stehen (Tipp: `value="<?php echo htmlspecialchars($name); ?>"`).

---

## 🔴 Aufbau II

### Aufgabe 6: Ein Mini-Rechner

Baue `rechner.php` mit zwei Zahlenfeldern und einem Dropdown für die Rechenart (+, −, ×, ÷). PHP rechnet das Ergebnis aus. Was passiert bei einer Division durch 0? Fang das ab!

### Aufgabe 7: Spiele-Suche mit GET

Nimm dein Spiele-Array aus `spiele.php` und baue ein Suchfeld (`method="get"`). Es sollen nur Spiele angezeigt werden, die den Suchbegriff enthalten. *Tipp:* `stripos()` oder `str_contains()` + `mb_strtolower()`.
Warum ist hier `GET` besser als `POST`? (Tipp: Kopier mal die URL nach einer Suche und öffne sie in einem neuen Tab.)

---

## 🔎 Recherche

- **R4.4** Was ist **Cross-Site-Scripting (XSS)**? Finde ein echtes Beispiel, bei dem eine bekannte Website davon betroffen war (Stichwort z. B. „Samy worm MySpace“).
- **R4.5** Warum sollte man Login-Formulare **nie** mit `GET` abschicken?
