# 📚 Spickzettel SQL (MariaDB / MySQL)

## Datenbank & Tabelle anlegen

```sql
CREATE DATABASE fanseite CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE fanseite;

CREATE TABLE highscores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    punkte INT NOT NULL,
    erstellt_am DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## CRUD

```sql
-- Create
INSERT INTO highscores (name, punkte) VALUES ('Lena', 5);
INSERT INTO highscores (name, punkte) VALUES ('Tim', 3), ('Ali', 4);

-- Read
SELECT * FROM highscores;
SELECT name, punkte FROM highscores WHERE punkte >= 3 ORDER BY punkte DESC LIMIT 10;

-- Update   ⚠️ WHERE nicht vergessen!
UPDATE highscores SET punkte = 6 WHERE id = 1;

-- Delete   ⚠️ WHERE nicht vergessen!
DELETE FROM highscores WHERE id = 2;
```

## Filtern & Sortieren

| Ausdruck | Bedeutung |
|---|---|
| `WHERE punkte = 5` | gleich |
| `WHERE punkte <> 5` | ungleich |
| `WHERE punkte BETWEEN 3 AND 5` | zwischen |
| `WHERE name LIKE 'L%'` | beginnt mit L (`%` = beliebig viele Zeichen) |
| `WHERE a = 1 AND b = 2` | beides |
| `WHERE a = 1 OR b = 2` | eines davon |
| `ORDER BY punkte DESC, erstellt_am ASC` | sortieren (absteigend, dann aufsteigend) |
| `LIMIT 10 OFFSET 20` | 10 Zeilen ab der 21. |

## Rechnen

```sql
SELECT COUNT(*) FROM highscores;                 -- Anzahl
SELECT MAX(punkte), MIN(punkte) FROM highscores; -- größter / kleinster Wert
SELECT ROUND(AVG(punkte), 1) FROM highscores;    -- Durchschnitt, 1 Nachkommastelle
SELECT name, COUNT(*) AS spiele FROM highscores GROUP BY name;
```

## Datum

```sql
SELECT DATE_FORMAT(erstellt_am, '%d.%m.%Y %H:%i') FROM gaestebuch;
SELECT * FROM highscores WHERE DATE(erstellt_am) = CURDATE();   -- nur heute
```

## Datentypen

| Typ | Für |
|---|---|
| `INT` | ganze Zahlen |
| `DECIMAL(5,2)` | Kommazahlen (z. B. Preise) |
| `VARCHAR(n)` | kurzer Text, max. n Zeichen |
| `TEXT` | langer Text |
| `DATE` / `DATETIME` | Datum / Datum + Uhrzeit |
| `BOOLEAN` | wahr/falsch (0/1) |

## Kommandozeile (XAMPP → Shell)

```text
mysql -u root                       Anmelden
SHOW DATABASES;                     Alle Datenbanken
USE fanseite;                       Datenbank wählen
SHOW TABLES;                        Alle Tabellen
DESCRIBE highscores;                Aufbau einer Tabelle
exit                                Beenden

mysqldump -u root fanseite > backup.sql      Backup
mysql -u root fanseite < backup.sql          Wiederherstellen
```

📚 Mehr: [W3Schools SQL](https://www.w3schools.com/sql/) · [MariaDB Knowledge Base](https://mariadb.com/kb/en/) · [SQL Island](https://sql-island.informatik.uni-kl.de/)
