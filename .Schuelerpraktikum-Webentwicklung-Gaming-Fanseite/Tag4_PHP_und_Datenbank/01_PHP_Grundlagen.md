# Tag 4 · Teil 1: PHP – Programme auf dem Server 🧠

⏱️ **Dauer:** ca. 2 Stunden

## Rückblick (10 Minuten)

- Was ist ein Array? Was ist ein Objekt?
- Wo läuft JavaScript – auf dem Server oder im Browser?

## Worum geht's?

JavaScript läuft **im Browser** des Besuchers. Das hat einen Haken: Alles, was dort passiert, kann der Besucher sehen und verändern (du hast gestern selbst ausprobiert, wie leicht man schummeln kann). Und JavaScript im Browser kann keine Daten für **alle** Besucher speichern.

Dafür gibt es Programme, die **auf dem Server** laufen. Eine der bekanntesten Sprachen dafür ist **PHP**. Ein großer Teil aller Websites weltweit nutzt PHP – zum Beispiel alle Seiten, die mit WordPress gebaut sind.

### Der große Unterschied

```mermaid
sequenceDiagram
    participant B as 🌐 Browser
    participant A as 🖥️ Apache
    participant P as 🧠 PHP

    Note over B,A: Bei .html-Dateien
    B->>A: GET /index.html
    A-->>B: Datei genau so, wie sie ist

    Note over B,P: Bei .php-Dateien
    B->>A: GET /hallo.php
    A->>P: Bitte ausführen!
    P->>P: Code läuft,<br/>erzeugt HTML
    P-->>A: fertiges HTML
    A-->>B: nur das Ergebnis<br/>(der PHP-Code bleibt geheim!)
```

> 💡 Der Besucher bekommt **nie** deinen PHP-Code zu sehen, sondern nur das HTML, das PHP erzeugt hat. Das kannst du gleich selbst überprüfen!

> ⚠️ **Ganz wichtig:** PHP-Dateien funktionieren **nur** über `http://localhost/…` – nicht per Doppelklick im Explorer! Apache muss laufen.

## So sieht PHP aus

PHP-Code steht in einer Datei mit der Endung **`.php`** zwischen `<?php` und `?>`. Er kann mitten in HTML stehen:

```php
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Mein erstes PHP</title>
</head>
<body>
    <h1>Hallo!</h1>
    <p>Heute ist der <?php echo date("d.m.Y"); ?>.</p>
    <p>Es ist <?php echo date("H:i"); ?> Uhr.</p>
</body>
</html>
```

### PHP im Vergleich zu JavaScript

Du kennst das meiste schon von gestern! Die wichtigsten Unterschiede:

| | JavaScript | PHP |
|---|---|---|
| Variable | `let punkte = 5;` | `$punkte = 5;` ← immer mit **`$`** |
| Ausgabe | `console.log(…)` | `echo …;` (landet im HTML) |
| Texte verbinden | `"Hallo " + name` | `"Hallo " . $name` ← mit **Punkt** |
| Variable im Text | `` `Hallo ${name}` `` | `"Hallo $name"` (nur in **doppelten** Anführungszeichen) |
| Array | `["a", "b"]` | `["a", "b"]` |
| Schleife über Array | `for (const x of liste)` | `foreach ($liste as $x)` |
| if / else | gleich | gleich |
| Funktion | `function f(a) { … }` | `function f($a) { … }` |

```php
<?php
$spieler = "Steve";
$leben = 3;

echo "<p>Willkommen, $spieler!</p>";

if ($leben > 0) {
    echo "<p>Du hast noch $leben Leben.</p>";
} else {
    echo "<p>Game Over!</p>";
}

$items = ["Schwert", "Schild", "Trank"];
echo "<ul>";
foreach ($items as $item) {
    echo "<li>$item</li>";
}
echo "</ul>";
?>
```

📚 **Nachschlagen:** [PHP-Handbuch (deutsch)](https://www.php.net/manual/de/) · [SELFHTML: PHP](https://wiki.selfhtml.org/wiki/PHP) · [W3Schools: PHP Tutorial](https://www.w3schools.com/php/) · [Spickzettel PHP](../Spickzettel/PHP.md)

---

## 🟢 Basis

### Aufgabe 1: Hallo PHP!

1. Erstelle im Ordner `fanseite` die Datei **`hallo.php`** mit dem Beispiel von oben (Datum und Uhrzeit).
2. Rufe sie auf: `http://localhost/fanseite/hallo.php`
3. Lade die Seite ein paar Mal neu. Was verändert sich?
4. **Prüfe selbst:** Klick mit der rechten Maustaste auf die Seite → *Seitenquelltext anzeigen* (oder `Strg + U`). Siehst du dort deinen PHP-Code? Was siehst du stattdessen?
5. Öffne `hallo.php` zum Vergleich mal per **Doppelklick im Explorer**. Was passiert? Warum?

### Aufgabe 2: Die passende Begrüßung

Erweitere `hallo.php`: Je nach Uhrzeit soll eine andere Begrüßung erscheinen.

| Uhrzeit | Begrüßung |
|---|---|
| 5–10 Uhr | Guten Morgen! ☀️ |
| 11–17 Uhr | Guten Tag! 👋 |
| 18–22 Uhr | Guten Abend! 🌆 |
| sonst | Gute Nacht! 🌙 |

*Tipp:* `$stunde = (int) date("H");` gibt dir die aktuelle Stunde als Zahl.

### Aufgabe 3: Fehler verstehen

Baue absichtlich Fehler ein und beobachte die Meldungen. Notiere im Lerntagebuch, was PHP jeweils sagt:

1. Lösche das `;` am Ende einer Zeile.
2. Vergiss das `$` bei einer Variable.
3. Gib eine Variable aus, die es gar nicht gibt: `echo $gibtsnicht;`

> 💡 Siehst du gar keine Fehlermeldung, sondern nur eine weiße Seite? Dann schau in die Logdatei: `C:\xampp\apache\logs\error.log` (oder im Control Panel: Apache → *Logs* → *PHP (php_error_log)*). Lies immer die **letzten** Zeilen.

### Aufgabe 4: Eine Liste mit PHP erzeugen

Lege die Datei **`spiele.php`** an. Speichere in einem PHP-Array mindestens 5 Spiele und gib sie mit einer `foreach`-Schleife als HTML-Liste aus. Binde deine `style.css` ein, damit es zu deiner Seite passt.

✅ **Geschafft, wenn:** `hallo.php` je nach Uhrzeit richtig grüßt und `spiele.php` eine Liste aus einem Array erzeugt.

---

## 🟡 Aufbau I

### Aufgabe 5: Nie wieder Kopf und Fuß kopieren – `include`

Bestimmt hast du Kopf (`<header>` mit Menü) und Fuß (`<footer>`) in jede Seite kopiert. Wenn du einen neuen Menüpunkt willst, musst du **jede** Seite ändern. Mit PHP geht das eleganter:

1. Lege **`kopf.php`** an – mit allem vom `<!DOCTYPE html>` bis einschließlich `</header>`.
2. Lege **`fuss.php`** an – mit `<footer>…</footer>`, `</body>` und `</html>`.
3. Benenne `index.html` um in `index.php` und ersetze Kopf und Fuß durch:

   ```php
   <?php include "kopf.php"; ?>

   <main>
       … dein Inhalt …
   </main>

   <?php include "fuss.php"; ?>
   ```

4. Passe die Links im Menü an (`index.php` statt `index.html`).
5. Mach das Gleiche für die anderen Seiten.

```mermaid
flowchart LR
    kopf["kopf.php"] --> i["index.php"]
    kopf --> t["top-spiele.php"]
    kopf --> q["quiz.php"]
    fuss["fuss.php"] --> i
    fuss --> t
    fuss --> q
```

### Aufgabe 6: Der Seitentitel

Jede Seite soll trotzdem einen eigenen `<title>` haben. Lege **vor** dem `include` eine Variable an und benutze sie in `kopf.php`:

```php
<?php
$titel = "Top 5";
include "kopf.php";
?>
```

```php
<!-- in kopf.php -->
<title><?php echo $titel; ?> – Meine Fanseite</title>
```

### Aufgabe 7: Jahr automatisch

Im Footer soll das Copyright-Jahr immer automatisch aktuell sein: `&copy; <?php echo date("Y"); ?>`

---

## 🔴 Aufbau II

### Aufgabe 8: Der aktive Menüpunkt – automatisch

Erinnerst du dich an die Klasse `aktiv` von Tag 2? Lass PHP selbst herausfinden, welche Seite gerade aufgerufen ist, und den passenden Link markieren.
*Tipp:* `basename($_SERVER["PHP_SELF"])` gibt dir den Dateinamen der aktuellen Seite.

### Aufgabe 9: Eigene Funktion

Schreibe eine PHP-Funktion `sterne($anzahl)`, die so viele ⭐ zurückgibt, wie angegeben (z. B. für Bewertungen). Nutze sie in deiner Top-5-Tabelle. *Tipp:* `str_repeat()`.

---

## 🔎 Recherche

- **R4.1** Wofür stand die Abkürzung **PHP** ursprünglich, und wofür steht sie heute? (Achtung, die heutige Antwort ist ein Wortspiel!)
- **R4.2** Wie viel Prozent aller Websites nutzen PHP ungefähr? Nenne **drei** bekannte Websites oder Programme, die mit PHP gebaut sind. *(Tipp: w3techs.com)*
- **R4.3** Nenne **zwei andere** Programmiersprachen, mit denen man ebenfalls Server-Programme für Websites schreiben kann.
