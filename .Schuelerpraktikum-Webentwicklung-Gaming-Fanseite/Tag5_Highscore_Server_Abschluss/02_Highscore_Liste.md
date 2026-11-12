# Tag 5 · Teil 2: Die Highscore-Liste 🏆

⏱️ **Dauer:** ca. 1,5 Stunden

## Worum geht's?

Dein Quiz (JavaScript, im Browser) und deine Datenbank (PHP, auf dem Server) wissen bisher nichts voneinander. Jetzt verbindest du sie: Nach dem Quiz gibt der Spieler seinen Namen ein, die Punkte werden an PHP geschickt, in der Datenbank gespeichert – und alle sehen die **Bestenliste**.

```mermaid
flowchart LR
    subgraph Browser
        Q["quiz.html + quiz.js<br/>Quiz spielen"] --> F["Ergebnis-Formular<br/>Name + Punkte (versteckt)"]
    end
    subgraph Server
        H["highscore.php"] --> DB[("Tabelle<br/>highscores")]
        DB --> H
    end
    F -- "POST name, punkte" --> H
    H -- "HTML: Top 10" --> Liste["🏆 Bestenliste"]
```

---

## 🟢 Basis

### Aufgabe 1: Das Ergebnis-Formular im Quiz

Erweitere in `quiz.html` den Ergebnis-Bereich um ein Formular. Die Punkte stehen in einem **versteckten Feld** (`type="hidden"`), das JavaScript am Ende füllt:

```html
<section class="karte" id="ergebnis" hidden>
    <h2>Geschafft! 🎉</h2>
    <p>Du hast <strong id="endpunkte">0</strong> Punkte erreicht.</p>

    <form action="highscore.php" method="post">
        <label for="spielername">Dein Name für die Bestenliste:</label>
        <input type="text" id="spielername" name="name" maxlength="30" required>
        <input type="hidden" id="punkte-feld" name="punkte" value="0">
        <button type="submit">Eintragen</button>
    </form>

    <button id="nochmal">Nochmal spielen</button>
</section>
```

Ergänze in `quiz.js` in der Funktion `zeigeErgebnis()` eine Zeile, die den Wert des versteckten Feldes auf die erreichten Punkte setzt:

```js
document.getElementById("punkte-feld").value = ???;
```

### Aufgabe 2: `highscore.php` – speichern und anzeigen

Erstelle `highscore.php` im Design deiner Seite. Sie soll:

1. **Wenn per POST aufgerufen:** Name und Punkte prüfen und mit einem **Prepared Statement** in die Tabelle `highscores` schreiben, danach auf sich selbst weiterleiten (wie beim Gästebuch).
2. **Immer:** Die **Top 10** aus der Datenbank lesen und als Tabelle anzeigen (Platz, Name, Punkte, Datum).

Gerüst:

```php
<?php
require "db.php";

$anzahlFragen = 5;   // so viele Fragen hat dein Quiz → mehr Punkte sind unmöglich!

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $punkte = (int) ($_POST["punkte"] ?? 0);    // (int) macht garantiert eine Zahl daraus

    // ??? Prüfen: Name nicht leer, höchstens 30 Zeichen,
    //     Punkte zwischen 0 und $anzahlFragen
    // ??? Wenn alles okay: INSERT mit Prepared Statement
    // ??? Weiterleiten: header("Location: highscore.php"); exit;
}

$abfrage = $pdo->query("SELECT name, punkte, erstellt_am FROM highscores ORDER BY ??? LIMIT 10");
$bestenliste = $abfrage->fetchAll();
?>
```

Für den **Platz** brauchst du einen Zähler in der Schleife:

```php
<?php $platz = 1; ?>
<?php foreach ($bestenliste as $zeile): ?>
    <tr>
        <td><?php echo $platz; ?></td>
        <td><?php echo htmlspecialchars($zeile["name"]); ?></td>
        <td><?php echo $zeile["punkte"]; ?></td>
        <td><?php echo $zeile["erstellt_am"]; ?></td>
    </tr>
    <?php $platz++; ?>
<?php endforeach; ?>
```

### Aufgabe 3: Ins Menü damit

Füge „Highscores“ und „Gästebuch“ in das Menü **aller** Seiten ein. Spiel dein Quiz ein paarmal durch und prüfe, ob die Liste richtig sortiert ist.

> 💡 Bei Punktgleichstand: Wer **zuerst** da war, soll weiter oben stehen. Wie musst du das `ORDER BY` erweitern? (Tipp: Man kann nach **mehreren** Spalten sortieren, getrennt durch Komma.)

✅ **Geschafft, wenn:** Nach dem Quiz der Name eingetragen werden kann und die Top 10 korrekt sortiert erscheinen.

---

## 🟡 Aufbau I

### Aufgabe 4: Medaillen 🥇🥈🥉

Die Plätze 1 bis 3 sollen statt einer Zahl eine Medaille bekommen und farblich hervorgehoben werden.

### Aufgabe 5: „Das bist du!“

Nach dem Eintragen soll der eigene Eintrag in der Liste markiert sein.
*Tipp:* Nach dem `INSERT` liefert `$pdo->lastInsertId()` die `id` des neuen Eintrags. Gib sie bei der Weiterleitung mit (`highscore.php?neu=17`) und vergleiche sie in der Schleife mit der `id` jeder Zeile (dafür musst du `id` im `SELECT` mit abfragen).

### Aufgabe 6: Statistik

Zeige unter der Bestenliste: Anzahl aller Spiele, Durchschnittspunktzahl (auf eine Nachkommastelle gerundet) und wie oft die volle Punktzahl erreicht wurde – mit SQL-Funktionen (`COUNT`, `AVG`, `ROUND`).

---

## 🔴 Aufbau II

### Aufgabe 7: Schummeln verhindern

Erinnerst du dich an Recherche R3.4? Öffne `F12`, ändere vor dem Absenden den Wert im versteckten Feld auf `5` … Deine Prüfung „höchstens `$anzahlFragen`“ hilft nur gegen **unmögliche** Werte – aber nicht dagegen, dass jemand sich einfach die volle Punktzahl gibt.

**Die echte Lösung:** Der Server darf die Punkte nicht vom Browser **glauben**, sondern muss sie selbst **ausrechnen**. Baue es so um:

- Die richtigen Antworten stehen **nur in PHP**, nicht in `quiz.js`.
- Der Browser schickt die **gewählten Antworten** (z. B. als `antworten=1,0,3,2,1`) statt der Punkte.
- PHP vergleicht und berechnet die Punkte selbst.

Überlege: Wie bekommt JavaScript dann die Fragen, ohne die Lösungen zu kennen? (Ideen: Fragen aus einer PHP-Datei als JSON laden – recherchiere `fetch()` und `json_encode()`.)

### Aufgabe 8: Ohne Neuladen speichern

Recherchiere die JavaScript-Funktion `fetch()`. Schicke Name und Punkte damit im Hintergrund an eine PHP-Datei `highscore_api.php`, die als Antwort die aktuelle Top 10 als **JSON** zurückgibt. JavaScript zeigt die Liste dann direkt auf der Quiz-Seite an – ganz ohne Seitenwechsel.

---

## 🔎 Recherche

- **R5.3** Was bedeutet der Grundsatz **„Never trust the client“**? Erkläre ihn am Beispiel deines Quiz.
- **R5.4** Was ist **JSON**? Wie sieht ein Highscore-Eintrag als JSON aus?
