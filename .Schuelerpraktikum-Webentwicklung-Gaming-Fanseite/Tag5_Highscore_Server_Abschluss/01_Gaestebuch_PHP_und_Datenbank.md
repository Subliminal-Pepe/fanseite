# Tag 5 · Teil 1: PHP trifft Datenbank – Das Gästebuch 📖

⏱️ **Dauer:** ca. 1,5–2 Stunden

## Rückblick (10 Minuten)

- Was macht `htmlspecialchars()` und warum ist es wichtig?
- Wie lautet der SQL-Befehl, um alle Einträge einer Tabelle anzuzeigen?
- Was war nochmal die Pointe im xkcd-Comic?

## Worum geht's?

Heute kommt alles zusammen! Dein PHP-Programm verbindet sich mit der Datenbank, **liest** Gästebuch-Einträge aus und **speichert** neue. So sieht der Weg der Daten aus:

```mermaid
sequenceDiagram
    actor B as Besucher
    participant G as 🧠 gaestebuch.php
    participant DB as 📚 MariaDB

    B->>G: ruft Seite auf (GET)
    G->>DB: SELECT * FROM gaestebuch ORDER BY erstellt_am DESC
    DB-->>G: alle Einträge
    G-->>B: HTML mit Einträgen + Formular

    B->>G: schickt Formular ab (POST: name, nachricht)
    G->>G: Eingaben prüfen
    G->>DB: INSERT INTO gaestebuch ... (Prepared Statement)
    DB-->>G: OK
    G-->>B: Seite mit neuem Eintrag
```

## Schritt 1: Die Verbindung – `db.php`

Damit du die Zugangsdaten nicht in jede Datei schreiben musst, kommen sie in eine eigene Datei:

```php
<?php
// db.php – Verbindung zur Datenbank
$host     = "localhost";
$datenbank = "fanseite";
$benutzer = "root";
$passwort = "";          // bei XAMPP standardmäßig leer

$pdo = new PDO(
    "mysql:host=$host;dbname=$datenbank;charset=utf8mb4",
    $benutzer,
    $passwort
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

**PDO** (*PHP Data Objects*) ist das Werkzeug, mit dem PHP mit Datenbanken spricht. `$pdo` ist jetzt deine „Telefonleitung“ zur Datenbank.

> ⚠️ Auf einem echten Server benutzt man **niemals** den Benutzer `root` ohne Passwort! Bei XAMPP auf deinem eigenen PC ist das okay, weil niemand sonst darauf zugreifen kann. Mehr dazu im Teil Server-Administration.

## Schritt 2: Daten lesen

```php
<?php
require "db.php";

$abfrage = $pdo->query("SELECT name, nachricht, erstellt_am FROM gaestebuch ORDER BY erstellt_am DESC");
$eintraege = $abfrage->fetchAll();

foreach ($eintraege as $eintrag) {
    echo "<div class='karte'>";
    echo "<strong>" . htmlspecialchars($eintrag["name"]) . "</strong> schrieb am " . $eintrag["erstellt_am"] . ":";
    echo "<p>" . htmlspecialchars($eintrag["nachricht"]) . "</p>";
    echo "</div>";
}
```

`fetchAll()` liefert ein **Array**, in dem jede Zeile wieder ein Array ist. Mit `$eintrag["name"]` greifst du auf eine Spalte zu.

## Schritt 3: Daten speichern – aber sicher! 🔐

Erinnerst du dich an die **SQL-Injection** (der xkcd-Comic mit „Little Bobby Tables“)? Wenn du Benutzereingaben **direkt** in einen SQL-Befehl einbaust, kann ein Angreifer eigenen SQL-Code einschmuggeln:

```php
// ❌ SO NIEMALS! Gefährlich!
$pdo->query("INSERT INTO gaestebuch (name, nachricht) VALUES ('$name', '$nachricht')");
```

Gibt jemand als Namen `x', 'y'); DROP TABLE gaestebuch; --` ein, könnte deine Tabelle weg sein.

Die Lösung heißt **Prepared Statement**: Du schickst den SQL-Befehl mit **Platzhaltern** (`?`) und die Werte **getrennt** hinterher. Die Datenbank behandelt die Werte dann garantiert nur als Daten, nie als Befehl.

```php
// ✅ So ist es richtig: Prepared Statement
$befehl = $pdo->prepare("INSERT INTO gaestebuch (name, nachricht) VALUES (?, ?)");
$befehl->execute([$name, $nachricht]);
```

```mermaid
flowchart LR
    subgraph falsch["❌ Unsicher"]
        A1["SQL + Eingabe<br/>zusammengeklebt"] --> DB1[("Datenbank<br/>führt ALLES aus")]
    end
    subgraph richtig["✅ Prepared Statement"]
        A2["SQL mit ?-Platzhaltern"] --> DB2[("Datenbank")]
        W2["Werte separat"] --> DB2
    end
```

> 🔐 **Die zwei goldenen Sicherheitsregeln der Woche:**
> 1. In die Datenbank: **Prepared Statements** (gegen SQL-Injection)
> 2. Auf die Seite: **`htmlspecialchars()`** (gegen XSS)

📚 **Nachschlagen:** [PHP-Handbuch: PDO](https://www.php.net/manual/de/book.pdo.php) · [PHP-Handbuch: Prepared Statements](https://www.php.net/manual/de/pdo.prepared-statements.php)

---

## 🟢 Basis

### Aufgabe 1: Die Verbindung testen

1. Erstelle `db.php` (siehe oben).
2. Erstelle `test_db.php`:

   ```php
   <?php
   require "db.php";
   echo "Verbindung zur Datenbank klappt! 🎉";
   ```

3. Rufe `http://localhost/fanseite/test_db.php` auf.
4. **Fehler provozieren:** Stoppe MySQL im Control Panel und lade die Seite neu. Was steht da? Schreib dir die Fehlermeldung auf – so erkennst du das Problem in Zukunft sofort. Dann MySQL wieder starten.
5. Ändere testweise den Datenbanknamen in `db.php` in `fanseitee`. Welche Meldung kommt jetzt? (Danach zurückändern!)

### Aufgabe 2: Einträge anzeigen

Erstelle **`gaestebuch.php`** im Design deiner Fanseite (mit Kopf, Menü, Fuß – oder mit `include "kopf.php"` aus Tag 4) und zeige alle Einträge aus der Tabelle `gaestebuch` an – die neuesten zuerst. (Die Testeinträge von gestern sollten jetzt erscheinen!)

### Aufgabe 3: Neue Einträge speichern

Füge über den Einträgen ein Formular ein, das an **dieselbe Seite** geschickt wird. Hier ist ein Gerüst für den Anfang der Datei – ergänze die `???`:

```php
<?php
require "db.php";

$fehler = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $nachricht = trim($_POST["nachricht"] ?? "");

    if ($name === "" || $nachricht === "") {
        $fehler = "Bitte Name und Nachricht ausfüllen!";
    } else {
        $befehl = $pdo->prepare("INSERT INTO gaestebuch (name, nachricht) VALUES (???, ???)");
        $befehl->execute([???, ???]);

        // Seite neu laden, damit beim Drücken von F5 nicht doppelt gespeichert wird
        header("Location: gaestebuch.php");
        exit;
    }
}

// … hier danach: Einträge aus der Datenbank lesen (Aufgabe 2)
?>
```

Und im HTML-Teil:

```html
<?php if ($fehler !== ""): ?>
    <p class="fehler"><?php echo htmlspecialchars($fehler); ?></p>
<?php endif; ?>

<form method="post" action="gaestebuch.php">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" maxlength="50" required>

    <label for="nachricht">Nachricht:</label>
    <textarea id="nachricht" name="nachricht" rows="4" required></textarea>

    <button type="submit">Eintragen</button>
</form>
```

### Aufgabe 4: Teste die Sicherheit

Versuche, dein eigenes Gästebuch anzugreifen (nur hier auf `localhost`!):

1. Trage als Nachricht `<script>alert("XSS")</script>` ein. Erscheint ein Popup? (Sollte **nicht**!)
2. Trage als Namen `Robert'); DROP TABLE gaestebuch; --` ein. Ist die Tabelle noch da? (Sollte sie!)
3. Schau in phpMyAdmin nach, **wie** die Einträge in der Datenbank gespeichert wurden.

✅ **Geschafft, wenn:** Man im Gästebuch Einträge lesen und schreiben kann und beide Hacker-Versuche harmlos bleiben.

---

## 🟡 Aufbau I

### Aufgabe 5: Schönes Datum

Das Datum sieht aus wie `2026-10-09 10:15:00`. Das ist für Datenbanken praktisch, für Menschen nicht. Mach daraus `09.10.2026 um 10:15 Uhr`:

```php
date('d.m.Y \u\m H:i', strtotime($eintrag["erstellt_am"])) . " Uhr"
```

(Der Backslash `\` vor `u` und `m` sorgt dafür, dass diese Buchstaben als normaler Text ausgegeben werden – sonst würde PHP sie als Platzhalter für Mikrosekunden bzw. Monat verstehen.)

*Alternative:* Recherchiere die SQL-Funktion `DATE_FORMAT()` und lass die Datenbank formatieren.

### Aufgabe 6: Anzahl der Einträge

Zeige über dem Gästebuch an: „Es gibt bereits 12 Einträge.“ (Tipp: `count($eintraege)` in PHP **oder** `SELECT COUNT(*)` in SQL. Was ist besser, wenn es 1 Million Einträge gibt?)

### Aufgabe 7: Eingaben begrenzen

- Name maximal 50 Zeichen, Nachricht maximal 500 Zeichen – **in PHP** prüfen!
- Bei einem Fehler sollen die schon eingetippten Texte im Formular stehen bleiben.

---

## 🔴 Aufbau II

### Aufgabe 8: Blättern (Pagination)

Zeige nur 5 Einträge pro Seite und baue Links „« Neuere“ und „Ältere »“. *Tipps:* `LIMIT 5 OFFSET 10`, Seitennummer per GET (`gaestebuch.php?seite=3`). Achtung: Die Seitennummer kommt vom Benutzer → in eine Zahl umwandeln mit `(int)`!

### Aufgabe 9: Spam-Schutz

Ein Gästebuch im Internet wird schnell von Spam-Bots überflutet. Baue einen einfachen Schutz ein, z. B. eine Rechenaufgabe („Was ist 3 + 4?“) oder ein verstecktes Feld (*Honeypot*), das nur Bots ausfüllen. Recherchiere, wie diese Techniken funktionieren.

### Aufgabe 10: Moderation mit Login 🔐

Jedes öffentliche Gästebuch braucht eine Moderation: Unpassende Einträge müssen gelöscht werden können – aber **nur** von dir. Baue einen kleinen, geschützten Admin-Bereich.

**Schritt 1 – Benutzertabelle anlegen** (phpMyAdmin, Reiter *SQL*):

```sql
CREATE TABLE benutzer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE,
    passwort_hash VARCHAR(255) NOT NULL
);
```

**Schritt 2 – Passwort niemals im Klartext speichern!** Erzeuge in der XAMPP-Shell einen **Hash** deines Passworts:

```cmd
php -r "echo password_hash('MeinGeheimesPasswort', PASSWORD_DEFAULT);"
```

Die Ausgabe (beginnt mit `$2y$…`) trägst du zusammen mit einem Benutzernamen in die Tabelle `benutzer` ein.

**Schritt 3 – Login-Seite `login.php`:** Formular mit Name und Passwort. In PHP:

```php
<?php
session_start();
require "db.php";

$befehl = $pdo->prepare("SELECT id, passwort_hash FROM benutzer WHERE name = ?");
$befehl->execute([$_POST["name"] ?? ""]);
$benutzer = $befehl->fetch();

if ($benutzer && password_verify($_POST["passwort"] ?? "", $benutzer["passwort_hash"])) {
    session_regenerate_id(true);
    $_SESSION["admin_id"] = $benutzer["id"];
    header("Location: admin.php");
    exit;
}
// sonst: Fehlermeldung „Name oder Passwort falsch“ anzeigen
```

**Schritt 4 – `admin.php`:** Ganz oben prüfen, ob jemand eingeloggt ist – sonst sofort zurück zum Login:

```php
<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}
```

Darunter: alle Gästebuch-Einträge mit einem **Löschen**-Button. Gelöscht wird per **POST** (nicht per Link!) mit einem Prepared Statement: `DELETE FROM gaestebuch WHERE id = ?`.

**Schritt 5 – `logout.php`:** `session_start(); session_destroy();` und Weiterleitung zur Startseite.

**Fragen zum Weiterdenken:**

- Warum lautet die Fehlermeldung „Name **oder** Passwort falsch“ und nicht „Passwort falsch“?
- Warum löscht man per POST-Formular und nicht über einen Link wie `admin.php?loeschen=5`? (Stichwort: **CSRF** – recherchiere, wie ein *CSRF-Token* funktioniert, und baue eines ein, wenn du noch Zeit hast.)
- Was müsste man ergänzen, damit niemand Tausende Passwörter automatisch durchprobieren kann? (Stichwort: *Brute Force*)

---

## 🔎 Recherche

- **R5.1** Was steht in einem **Prepared Statement** an Stelle der Werte, und warum kann dadurch kein fremder SQL-Code mehr ausgeführt werden? Erkläre es in 3–4 Sätzen so, dass es jemand ohne IT-Kenntnisse versteht – z. B. mit einem Vergleich aus dem Alltag.
- **R5.2** Die **OWASP Top 10** sind eine Liste der häufigsten Sicherheitslücken in Webanwendungen. Welche zwei Lücken aus dieser Woche (XSS, SQL-Injection) findest du darin? Unter welchem Begriff?
- **R5.9** Warum speichert man Passwörter nur als **Hash**? Was ist ein *Salt*, und warum sind alte Verfahren wie MD5 dafür ungeeignet? Was passiert bei einem Datenleck, wenn Passwörter im Klartext gespeichert waren? *(Tipp: Schau auf haveibeenpwned.com nach, wie viele Datenlecks es schon gab – gib dort aber **keine** echten Passwörter ein.)*
