# 🧠 Spickzettel PHP

> PHP läuft nur über `http://localhost/…` – Apache muss laufen!

## Grundlagen

```php
<?php
$name = "Lena";            // Variablen immer mit $
$punkte = 5;
echo "Hallo $name!";       // Variable in "doppelten" Anführungszeichen
echo 'Hallo ' . $name;     // Texte verbinden mit .
// Kommentar
?>
```

In HTML eingebettet:

```php
<p>Heute ist <?php echo date("d.m.Y"); ?></p>
```

## Bedingungen & Schleifen

```php
if ($punkte >= 5) { … } elseif ($punkte > 0) { … } else { … }

for ($i = 1; $i <= 10; $i++) { … }

$spiele = ["Minecraft", "Zelda"];
foreach ($spiele as $spiel) {
    echo "<li>$spiel</li>";
}
```

Alternative Schreibweise in HTML:

```php
<?php foreach ($spiele as $spiel): ?>
    <li><?php echo htmlspecialchars($spiel); ?></li>
<?php endforeach; ?>

<?php if ($fehler !== ""): ?>
    <p class="fehler"><?php echo $fehler; ?></p>
<?php endif; ?>
```

## Arrays

```php
$liste = ["a", "b", "c"];
$liste[] = "d";              // anhängen
count($liste);               // Anzahl
$spieler = ["name" => "Lena", "punkte" => 5];   // assoziatives Array
echo $spieler["name"];
```

## Nützliche Funktionen

| Funktion | Wofür |
|---|---|
| `date("d.m.Y H:i")` | Datum/Uhrzeit |
| `trim($s)` | Leerzeichen am Rand entfernen |
| `mb_strlen($s)` | Länge eines Textes (mit Umlauten korrekt) |
| `htmlspecialchars($s)` | **Ausgabe absichern (gegen XSS)** |
| `(int) $x` | in Ganzzahl umwandeln |
| `str_repeat("⭐", 3)` | Text wiederholen |
| `include "datei.php";` | Datei einbinden |
| `require "db.php";` | wie include, aber Abbruch bei Fehler |
| `header("Location: seite.php"); exit;` | Weiterleiten |

## Formulare

```php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
}
$suche = $_GET["suche"] ?? "";
```

## Datenbank mit PDO

```php
// Verbinden (db.php)
$pdo = new PDO("mysql:host=localhost;dbname=fanseite;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Lesen
$zeilen = $pdo->query("SELECT * FROM highscores ORDER BY punkte DESC")->fetchAll();
foreach ($zeilen as $z) { echo $z["name"]; }

// Schreiben – IMMER mit Prepared Statement!
$stmt = $pdo->prepare("INSERT INTO highscores (name, punkte) VALUES (?, ?)");
$stmt->execute([$name, $punkte]);
$neueId = $pdo->lastInsertId();

// Lesen mit Benutzereingabe – auch Prepared Statement!
$stmt = $pdo->prepare("SELECT * FROM highscores WHERE name = ?");
$stmt->execute([$name]);
$zeilen = $stmt->fetchAll();
```

## 🔐 Die zwei goldenen Regeln

1. **Rein in die DB:** Prepared Statements (`prepare` + `execute`) → gegen SQL-Injection
2. **Raus auf die Seite:** `htmlspecialchars()` → gegen XSS

📚 Mehr: [PHP-Handbuch](https://www.php.net/manual/de/) · [SELFHTML PHP](https://wiki.selfhtml.org/wiki/PHP)
