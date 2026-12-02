# Tag 4 · Teil 3: Datenbanken mit MariaDB & SQL 📚

⏱️ **Dauer:** ca. 2,5 Stunden

## Worum geht's?

Dein Formular von eben vergisst alles, sobald die Seite neu geladen wird. Für ein Gästebuch oder eine Highscore-Liste müssen die Daten aber **dauerhaft** gespeichert werden – und zwar so, dass **alle Besucher** sie sehen. Dafür gibt es **Datenbanken**.

In XAMPP steckt das Datenbanksystem **MariaDB** (im Control Panel heißt es noch „MySQL“, weil MariaDB daraus entstanden ist und fast genauso funktioniert).

## Wie ist eine Datenbank aufgebaut?

Stell dir eine Datenbank wie eine **Excel-Datei** vor:

| Datenbank-Begriff | In Excel | Beispiel |
|---|---|---|
| **Datenbank** | die ganze Datei | `fanseite` |
| **Tabelle** | ein Tabellenblatt | `gaestebuch`, `highscores` |
| **Spalte** (Feld) | eine Spalte | `name`, `punkte` |
| **Zeile** (Datensatz) | eine Zeile | Lena, 5 Punkte, 06.10.2026 |
| **Primärschlüssel** | eine eindeutige Zeilennummer | `id` |

Die Tabelle `highscores` könnte so aussehen:

| id | name | punkte | erstellt_am |
|---|---|---|---|
| 1 | Lena | 5 | 2026-10-08 10:15:00 |
| 2 | Tim | 3 | 2026-10-08 10:22:41 |
| 3 | MegaGamer99 | 5 | 2026-10-08 11:03:12 |

Unsere beiden Tabellen als Diagramm:

```mermaid
erDiagram
    GAESTEBUCH {
        INT id PK "eindeutige Nummer, zählt automatisch hoch"
        VARCHAR(50) name "Name des Besuchers"
        TEXT nachricht "die Nachricht"
        DATETIME erstellt_am "wann geschrieben"
    }
    HIGHSCORES {
        INT id PK "eindeutige Nummer"
        VARCHAR(30) name "Spielername"
        INT punkte "erreichte Punkte"
        DATETIME erstellt_am "wann gespielt"
    }
```

### Datentypen – was darf in eine Spalte?

| Typ | Bedeutung | Beispiel |
|---|---|---|
| `INT` | ganze Zahl | `42` |
| `VARCHAR(50)` | kurzer Text, hier max. 50 Zeichen | `'Lena'` |
| `TEXT` | langer Text | eine Gästebuch-Nachricht |
| `DATETIME` | Datum + Uhrzeit | `'2026-10-08 10:15:00'` |
| `BOOLEAN` | wahr/falsch | `1` oder `0` |

## SQL – die Sprache der Datenbanken

Mit Datenbanken spricht man in **SQL** (*Structured Query Language*). Die vier wichtigsten Befehle kann man sich mit **CRUD** merken:

| CRUD | SQL-Befehl | Beispiel |
|---|---|---|
| **C**reate – anlegen | `INSERT` | `INSERT INTO highscores (name, punkte) VALUES ('Lena', 5);` |
| **R**ead – lesen | `SELECT` | `SELECT * FROM highscores;` |
| **U**pdate – ändern | `UPDATE` | `UPDATE highscores SET punkte = 6 WHERE id = 1;` |
| **D**elete – löschen | `DELETE` | `DELETE FROM highscores WHERE id = 2;` |

Und so verfeinerst du ein `SELECT`:

```sql
SELECT name, punkte            -- nur diese Spalten
FROM highscores                -- aus dieser Tabelle
WHERE punkte >= 3              -- nur Zeilen, die diese Bedingung erfüllen
ORDER BY punkte DESC           -- sortiert, DESC = absteigend (größte zuerst)
LIMIT 10;                      -- höchstens 10 Zeilen
```

> ⚠️ **Vorsicht bei `UPDATE` und `DELETE`!** Vergisst du das `WHERE`, werden **alle** Zeilen geändert bzw. gelöscht. Ohne Nachfrage. Ohne Papierkorb.

📚 **Nachschlagen:** [SELFHTML: Datenbanken](https://wiki.selfhtml.org/wiki/Datenbank) · [W3Schools: SQL Tutorial](https://www.w3schools.com/sql/) (mit „Try it yourself“) · [MariaDB Knowledge Base](https://mariadb.com/kb/en/sql-statements/) · [Spickzettel SQL](../Spickzettel/SQL.md)

---

## 🟢 Basis

### Aufgabe 1: phpMyAdmin kennenlernen

1. Stelle sicher, dass im XAMPP Control Panel **MySQL** läuft (grün).
2. Öffne `http://localhost/phpmyadmin`.
3. Schau dich um: Links siehst du alle Datenbanken, die es schon gibt. Klick dich durch, aber **lösche oder ändere nichts** an den vorhandenen Datenbanken (`mysql`, `information_schema`, `performance_schema`, `phpmyadmin` … – die braucht MariaDB selbst!).

### Aufgabe 2: Deine Datenbank anlegen

1. Klick oben auf den Reiter **„Datenbanken“**.
2. Name: **`fanseite`**, Kollation: **`utf8mb4_general_ci`** (damit auch Umlaute und Emojis funktionieren).
3. Klick auf **„Anlegen“**.

### Aufgabe 3: Die Tabelle `gaestebuch` per Klick anlegen

1. Wähle links die Datenbank `fanseite` aus.
2. Tabelle erstellen: Name `gaestebuch`, **4** Spalten → *OK*.
3. Fülle die Spalten so aus:

| Name          | Typ      | Länge/Werte | Standard          | Index   | A_I |
| ------------- | -------- | ----------- | ----------------- | ------- | --- |
| `id`          | INT      |             |                   | PRIMARY | ☑️  |
| `name`        | VARCHAR  | 50          |                   |         |     |
| `nachricht`   | TEXT     |             |                   |         |     |
| `erstellt_am` | DATETIME |             | CURRENT_TIMESTAMP |         |     |

   - **A_I** heißt *Auto Increment*: Die Datenbank zählt die `id` bei jedem neuen Eintrag automatisch hoch.
   - **Standard CURRENT_TIMESTAMP**: Wenn kein Datum angegeben wird, trägt die Datenbank automatisch „jetzt“ ein.
4. Klick auf **„Speichern“**.

### Aufgabe 4: Die Tabelle `highscores` per SQL anlegen

Diesmal wie ein Profi – mit einem SQL-Befehl! Klick (bei ausgewählter Datenbank `fanseite`) auf den Reiter **„SQL“**, füge diesen Befehl ein und klick auf **„OK“**:

```sql
CREATE TABLE highscores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    punkte INT NOT NULL,
    erstellt_am DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

Vergleiche: Was entspricht im SQL-Befehl den Einstellungen, die du in Aufgabe 3 angeklickt hast?

### Aufgabe 5: SQL-Training

Führe im Reiter **„SQL“** diese Aufgaben aus. Schreibe jeden Befehl, der funktioniert hat, ins Lerntagebuch.

1. Trage **5 Highscores** ein (erfinde Namen und Punkte zwischen 0 und 10):

   ```sql
   INSERT INTO highscores (name, punkte) VALUES ('Lena', 5);
   ```

   *Tipp:* Mehrere auf einmal geht so: `VALUES ('Lena', 5), ('Tim', 3), ('Ali', 8);`
2. Zeige **alle** Highscores an.
3. Zeige nur die Spalten `name` und `punkte` an.
4. Zeige alle Highscores **sortiert** nach Punkten – höchste zuerst.
5. Zeige nur die **Top 3**.
6. Zeige nur Spieler mit **mindestens 5** Punkten.
7. Ändere die Punktzahl eines Spielers (mit `WHERE id = …`!).
8. Lösche einen Eintrag (mit `WHERE id = …`!).
9. Trage **3 Einträge** in das Gästebuch ein und zeige sie an. Warum musst du `id` und `erstellt_am` nicht angeben?

✅ **Geschafft, wenn:** Es die Datenbank `fanseite` mit den Tabellen `gaestebuch` und `highscores` gibt, in beiden Testdaten stehen und du `SELECT`, `INSERT`, `UPDATE` und `DELETE` ausprobiert hast.

---

## 🟡 Aufbau I

### Aufgabe 6: SQL Island

Spiele **SQL Island** – ein Adventure-Spiel, in dem du nur mit SQL-Befehlen von einer Insel entkommst. Auf Deutsch, entwickelt an der TU Kaiserslautern:
**<https://sql-island.informatik.uni-kl.de/>**

Wie weit kommst du? Notiere die schwierigste Stelle im Lerntagebuch.

### Aufgabe 7: Rechnen mit SQL

Datenbanken können auch rechnen. Finde heraus (mit je **einem** SQL-Befehl):

1. Wie viele Einträge hat die Highscore-Tabelle? (`COUNT(*)`)
2. Was ist die **höchste** Punktzahl? (`MAX(…)`)
3. Was ist der **Durchschnitt** aller Punkte? (`AVG(…)`)
4. Bonus: Wie oft hat **jeder Spieler** gespielt? (Recherchiere `GROUP BY`.)

---

## 🔴 Aufbau II

### Aufgabe 8: Die Datenbank von der Kommandozeile

Server-Administratoren benutzen oft gar keine grafische Oberfläche. Probiere es selbst:

1. Klick im XAMPP Control Panel auf **„Shell“**. Es öffnet sich eine Kommandozeile.
2. Melde dich an der Datenbank an:

   ```cmd
   mysql -u root
   ```

3. Jetzt kannst du SQL direkt eintippen (jeder Befehl endet mit `;`):

   ```sql
   SHOW DATABASES;
   USE fanseite;
   SHOW TABLES;
   SELECT * FROM highscores;
   DESCRIBE highscores;
   exit
   ```

### Aufgabe 9: Eine eigene Tabelle entwerfen

Entwirf eine Tabelle `spiele` für deine Top-5-Liste (Name, Genre, Erscheinungsjahr, Bewertung …). Überlege dir passende Datentypen, lege sie per SQL an und fülle sie. Zeichne sie zuerst als Mermaid-ER-Diagramm in dein Lerntagebuch (Vorlage: siehe oben).

---

## 🔎 Recherche

- **R4.6** Warum gibt es **MySQL und MariaDB**? Wer hat beide entwickelt, und wonach sind sie benannt? (Tipp: Die Namen haben mit den Töchtern des Entwicklers zu tun.)
- **R4.7** Wo begegnen dir im Alltag Datenbanken? Nenne **fünf** Beispiele (Apps, Websites, Geschäfte …).
- **R4.8** Was ist eine **SQL-Injection**? Schau dir den Comic **„Exploits of a Mom“** von xkcd an (<https://xkcd.com/327/>) und erkläre den Witz in eigenen Worten. *(Das ist wichtig für morgen!)*

---

## 🏁 Tagesabschluss

1. Lerntagebuch für Tag 4 ausfüllen.
2. XAMPP sauber beenden – **besonders MySQL erst stoppen!**
