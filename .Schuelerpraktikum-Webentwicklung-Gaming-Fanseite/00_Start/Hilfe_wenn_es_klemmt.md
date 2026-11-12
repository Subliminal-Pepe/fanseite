# 🆘 Hilfe, wenn es klemmt

Bevor du fragst, geh diese Checkliste durch. In 80 % der Fälle findest du den Fehler damit selbst!

```mermaid
flowchart TD
    A["😩 Es funktioniert nicht!"] --> B{"Habe ich<br/>gespeichert?<br/>(Strg + S)"}
    B -- Nein --> B1["Speichern, dann<br/>Browser neu laden (F5)"]
    B -- Ja --> C{"Rufe ich die Seite über<br/>http://localhost/... auf?"}
    C -- "Nein, über<br/>C:\..." --> C1["PHP läuft nur über<br/>http://localhost/ !"]
    C -- Ja --> D{"Laufen Apache<br/>(und MySQL) im<br/>XAMPP Control Panel?"}
    D -- Nein --> D1["Im Control Panel<br/>auf 'Start' klicken"]
    D -- Ja --> E{"Gibt es eine<br/>Fehlermeldung?"}
    E -- Ja --> E1["Zeilennummer lesen,<br/>dort UND eine Zeile<br/>darüber nachsehen"]
    E -- Nein --> F["Browser-Konsole öffnen<br/>(F12 → Konsole)"]
    F --> G{"Immer noch<br/>unklar?"}
    G -- Ja --> H["🙋 Betreuer/in fragen!"]
```

## Die häufigsten Fehler

### HTML / CSS

| Problem | Lösung |
|---|---|
| Änderungen sind im Browser nicht zu sehen | Gespeichert? `F5` gedrückt? Notfalls `Strg + F5` (lädt ohne Zwischenspeicher neu). |
| Ganze Seite sieht komisch aus | Ein Tag wurde nicht geschlossen, z. B. `<div>` ohne `</div>`. |
| CSS wirkt gar nicht | Stimmt der Pfad im `<link href="style.css">`? Liegt die Datei im selben Ordner? |
| Bild wird nicht angezeigt | Dateiname genau gleich (auch Groß-/Kleinschreibung)? Endung `.jpg` oder `.png`? |
| Eine CSS-Regel wirkt nicht | Fehlt ein `;` oder eine `}` in der Zeile davor? |

### JavaScript

| Problem | Lösung |
|---|---|
| Nichts passiert | `F12` → Reiter **Konsole**. Rote Meldungen zeigen den Fehler und die Zeile. |
| `Uncaught ReferenceError: xyz is not defined` | Tippfehler im Namen? JavaScript unterscheidet `punkte` und `Punkte`! |
| `Cannot read properties of null` | `document.getElementById("...")` findet das Element nicht. Stimmt die `id` im HTML? Steht das `<script>` am Ende des `<body>`? |

### PHP

| Problem | Lösung |
|---|---|
| Browser zeigt PHP-Code statt Ergebnis / bietet Download an | Du hast die Datei direkt geöffnet. Nutze `http://localhost/fanseite/datei.php`. |
| Weiße, leere Seite | Fehlerausgabe einschalten (siehe Tag 4) oder ins Apache-Fehlerlog schauen: `xampp\apache\logs\error.log`. |
| `Parse error: syntax error, unexpected ...` | Meistens fehlt ein `;` am Ende der Zeile **davor**. |
| `Undefined variable $xyz` | Variable vorher nicht festgelegt oder Tippfehler. Das `$` nicht vergessen! |

### Datenbank

| Problem | Lösung |
|---|---|
| `Connection refused` / `No connection could be made` | MySQL im XAMPP Control Panel gestartet? |
| `Unknown database` | Datenbank in phpMyAdmin angelegt? Name richtig geschrieben? |
| `Table doesn't exist` | Tabelle angelegt? In der richtigen Datenbank? |
| `You have an error in your SQL syntax` | Anführungszeichen und Kommas prüfen. Teste den SQL-Befehl zuerst in phpMyAdmin im Reiter „SQL“. |

### XAMPP

| Problem | Lösung |
|---|---|
| Apache startet nicht, Port 80 belegt | Siehe [Tag 1, Abschnitt „Port 80 ist belegt“](../Tag1_Einrichtung_und_HTML/01_XAMPP_installieren.md#port-80-ist-belegt). |
| MySQL startet nicht, Port 3306 belegt | Läuft schon ein anderer Datenbankserver? Betreuer/in fragen. |
| Rote Fehlermeldungen im Control Panel | Den Text genau lesen und im Lerntagebuch notieren – dann fragen. |

## Gut fragen

Wenn du jemanden um Hilfe bittest, sag:

1. **Was** du machen wolltest („Ich wollte, dass der Button die Punkte anzeigt.“)
2. **Was passiert** („Es passiert gar nichts.“)
3. **Was du schon probiert hast** („Ich habe gespeichert und die Konsole geöffnet, da steht …“)

So bekommst du viel schneller eine gute Antwort – das gilt übrigens auch für Foren, Kolleginnen und Kollegen im Job und KI-Assistenten. In Firmen schreibt man Fehlerberichte (*Tickets*) übrigens genau nach diesem Muster.
