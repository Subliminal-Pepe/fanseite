# Tag 5 · Teil 3: Server-Administration – Blick hinter die Kulissen 🔧

⏱️ **Dauer:** ca. 1,5 Stunden

## Worum geht's?

Programmierer schreiben die Anwendung – **Server-Administratoren** (kurz *Admins* oder *Sysadmins*) sorgen dafür, dass sie zuverlässig, schnell und sicher läuft. Sie richten Server ein, überwachen sie, lesen Logdateien, machen Backups und schließen Sicherheitslücken. Heute schlüpfst du in diese Rolle – mit deinem XAMPP als Übungsserver.

```mermaid
mindmap
  root((Server-Admin))
    Einrichten
      Software installieren
      Konfigurationsdateien
      Ports & Netzwerk
    Überwachen
      Logdateien lesen
      Auslastung prüfen
      Fehler finden
    Sichern
      Backups
      Wiederherstellen
    Schützen
      Benutzer & Rechte
      Updates
      Firewall
```

## Die wichtigsten Dateien deines Servers

| Datei | Wofür? |
|---|---|
| `C:\xampp\apache\conf\httpd.conf` | Hauptkonfiguration von Apache (Ports, Ordner, Module) |
| `C:\xampp\apache\conf\extra\httpd-vhosts.conf` | Virtuelle Hosts – mehrere Websites auf einem Server |
| `C:\xampp\apache\logs\access.log` | Jeder einzelne Aufruf wird hier protokolliert |
| `C:\xampp\apache\logs\error.log` | Fehler von Apache (und oft auch PHP) |
| `C:\xampp\php\php.ini` | Konfiguration von PHP |
| `C:\xampp\mysql\bin\my.ini` | Konfiguration von MariaDB |
| `C:\xampp\mysql\data\` | Hier liegen die Datenbank-Dateien (**nie von Hand ändern!**) |

> ⚠️ **Admin-Regel Nr. 1:** Bevor du eine Konfigurationsdatei änderst, mach eine **Kopie** (z. B. `httpd.conf.bak`). Wenn danach nichts mehr geht, kannst du einfach die Kopie zurückholen.
>
> **Admin-Regel Nr. 2:** Nach einer Änderung an `httpd.conf` oder `php.ini` musst du **Apache neu starten** (Stop → Start), sonst wirkt sie nicht.

---

## 🟢 Basis

### Aufgabe 1: Logdateien lesen

1. Öffne `C:\xampp\apache\logs\access.log` in VS Code und scrolle ganz nach unten.
2. Eine Zeile sieht ungefähr so aus:

   ```text
   ::1 - - [09/Oct/2026:10:15:22 +0200] "GET /fanseite/quiz.html HTTP/1.1" 200 1834 "http://localhost/fanseite/" "Mozilla/5.0 (Windows NT 10.0; ...) Firefox/..."
   ```

   | Teil | Bedeutung |
   |---|---|
   | `::1` | IP-Adresse des Besuchers (`::1` ist `localhost` in der neuen IPv6-Schreibweise) |
   | `[09/Oct/2026:10:15:22 +0200]` | Datum und Uhrzeit |
   | `"GET /fanseite/quiz.html HTTP/1.1"` | Methode, aufgerufene Datei, Protokoll |
   | `200` | Statuscode |
   | `1834` | Größe der Antwort in Bytes |
   | `"http://localhost/fanseite/"` | Von welcher Seite kam der Besucher? (*Referer*) |
   | `"Mozilla/5.0 …"` | Welcher Browser? (*User-Agent*) |

3. **Log-Analyse** (im Lerntagebuch beantworten):
   - Finde einen Eintrag, bei dem du dein Gästebuch abgeschickt hast. Woran erkennst du ihn? (Tipp: `POST`)
   - Finde einen Eintrag mit dem Status `404`. Welche Datei wurde nicht gefunden?
   - Welchen Browser benutzt du laut Log?
4. Öffne `error.log`. Findest du Fehler aus dieser Woche wieder?

### Aufgabe 2: Wer benutzt welchen Port?

1. Klick im XAMPP Control Panel auf **„Shell“** (oder öffne `cmd`).
2. Tippe:

   ```cmd
   netstat -ano | findstr LISTENING
   ```

3. Finde die Zeilen mit `:80`, `:443` und `:3306`. Die letzte Zahl in der Zeile ist die **PID** (Prozess-Nummer). Vergleiche sie mit der Spalte *PID* im XAMPP Control Panel. Passt es?

### Aufgabe 3: Eine PHP-Einstellung ändern

1. Öffne `http://localhost/dashboard/phpinfo.php` und suche (`Strg + F`) nach `upload_max_filesize`. Welcher Wert steht dort?
2. Mach eine **Sicherungskopie** von `C:\xampp\php\php.ini` (→ `php.ini.bak`).
3. Öffne `php.ini` (Control Panel → Apache → *Config* → *PHP (php.ini)*), suche `upload_max_filesize` und ändere den Wert z. B. auf `64M`.
4. Speichern, **Apache neu starten**, `phpinfo.php` neu laden. Hat sich der Wert geändert?

### Aufgabe 4: Backup und Wiederherstellung

> „Kein Backup, kein Mitleid.“ – alter Admin-Spruch

**Variante A: Mit phpMyAdmin**

1. In phpMyAdmin links `fanseite` anklicken → Reiter **„Exportieren“** → *OK*.
2. Es wird eine Datei `fanseite.sql` heruntergeladen. Öffne sie in VS Code. Was steht da drin? Erkennst du die Befehle von Tag 4?

**Variante B: Wie ein Profi mit der Kommandozeile**

1. Control Panel → **„Shell“**.
2. Tippe:

   ```cmd
   mysqldump -u root fanseite > C:\xampp\htdocs\fanseite\backup.sql
   ```

3. Prüfe, ob die Datei `backup.sql` entstanden ist.

**Der Ernstfall – Wiederherstellen testen:**

1. Lösche in phpMyAdmin **einen** Eintrag aus dem Gästebuch (oder die ganze Tabelle `gaestebuch`).
2. Stelle alles wieder her: in phpMyAdmin bei `fanseite` → Reiter **„Importieren“** → `backup.sql` auswählen → *OK*.
   *(Oder in der Shell: `mysql -u root fanseite < C:\xampp\htdocs\fanseite\backup.sql`)*
3. Ist alles wieder da? Ein Backup ist erst dann etwas wert, wenn man die Wiederherstellung **getestet** hat – genau das hast du gerade gemacht.

> ⚠️ **Wichtig:** Die Datei `backup.sql` enthält alle deine Daten. Auf einem echten Server darf so eine Datei **niemals** im öffentlichen Web-Ordner liegen – jeder könnte sie herunterladen! Probier es aus: `http://localhost/fanseite/backup.sql` Verschiebe sie danach in einen Ordner außerhalb von `htdocs`.

✅ **Geschafft, wenn:** Du einen Log-Eintrag erklären kannst, eine PHP-Einstellung geändert und ein Backup erstellt **und** wiederhergestellt hast.

---

## 🟡 Aufbau I

### Aufgabe 5: Eigene Fehlerseite (404)

Statt der langweiligen Apache-Fehlerseite soll eine eigene, lustige 404-Seite im Stil deiner Fanseite erscheinen („Game Over – diese Seite gibt es nicht!“).

1. Erstelle `404.html` im Ordner `fanseite`.
2. Erstelle **in VS Code** im Ordner `fanseite` eine Datei namens **`.htaccess`** (ja, mit Punkt am Anfang und ohne Endung! Im Windows-Explorer ist das umständlich, in VS Code klappt es problemlos) mit diesem Inhalt:

   ```apache
   ErrorDocument 404 /fanseite/404.html
   ```

3. Teste: `http://localhost/fanseite/gibtsnicht.html`

Eine `.htaccess`-Datei ist eine kleine Konfigurationsdatei für Apache, die nur für **einen Ordner** gilt – praktisch, wenn man nicht an die `httpd.conf` darf.

### Aufgabe 6: Ordner-Listing abschalten

1. Lege in `fanseite` einen Ordner `geheim` an und darin eine Datei `notizen.txt`. Rufe `http://localhost/fanseite/geheim/` auf. Was siehst du? Warum ist das gefährlich?
2. Füge in deine `.htaccess` diese Zeile ein:

   ```apache
   Options -Indexes
   ```

3. Lade die Seite neu. Welcher Statuscode kommt jetzt?

### Aufgabe 7: Ordner mit Passwort schützen

Schütze den Ordner `geheim` mit Benutzername und Passwort:

1. Control Panel → **„Shell“**:

   ```cmd
   C:\xampp\apache\bin\htpasswd.exe -c C:\xampp\apache\passwoerter.txt admin
   ```

   Gib zweimal ein Passwort ein.
2. Lege im Ordner `geheim` eine eigene `.htaccess` an:

   ```apache
   AuthType Basic
   AuthName "Nur fuer Admins"
   AuthUserFile "C:/xampp/apache/passwoerter.txt"
   Require valid-user
   ```

   *(Liegt dein XAMPP woanders, passe den Pfad bei `AuthUserFile` an – mit normalen Schrägstrichen `/`.)*

3. Rufe `http://localhost/fanseite/geheim/notizen.txt` auf. 🔐
4. Öffne `passwoerter.txt`. Steht dein Passwort da im Klartext? Was steht stattdessen da?

> 💡 Warum liegt `passwoerter.txt` **nicht** in `htdocs`? Überleg mal …

---

## 🔴 Aufbau II

### Aufgabe 8: Ein eigener Datenbank-Benutzer (Prinzip der minimalen Rechte)

Deine Fanseite benutzt den Benutzer `root` – der darf **alles**, auch alle Datenbanken löschen. Würde ein Angreifer eine Lücke in deinem PHP finden, hätte er ebenfalls alle Rechte. In der Praxis bekommt jede Anwendung einen eigenen Benutzer, der **nur das darf, was er braucht**.

1. Führe in phpMyAdmin (Reiter *SQL*) aus:

   ```sql
   CREATE USER 'fanseite_app'@'localhost' IDENTIFIED BY 'Sup3r-Geheim!';
   GRANT SELECT, INSERT ON fanseite.* TO 'fanseite_app'@'localhost';
   ```

2. Ändere `db.php` so, dass dieser Benutzer verwendet wird. Funktionieren Gästebuch und Highscores noch?
3. Versuche mit diesem Benutzer einen `DELETE`-Befehl (z. B. in einer Testdatei). Was passiert?
4. Hast du im Gästebuch die **Moderation mit Login** (Tag 5, Teil 1, Aufgabe 10) gebaut? Dann braucht deine Anwendung doch ein Löschrecht – aber nur für **eine** Tabelle. Finde heraus, wie du `DELETE` nur für `fanseite.gaestebuch` erlaubst.

> ⚠️ Ändere **nicht** das Passwort des Benutzers `root` – sonst funktioniert phpMyAdmin nicht mehr, bis man die Konfiguration anpasst.

### Aufgabe 9: Ein zweiter Webserver auf einem anderen Port (Virtual Host)

Auf einem echten Server laufen oft viele Websites gleichzeitig. Richte es so ein, dass deine Fanseite **zusätzlich** direkt unter `http://localhost:8081/` erreichbar ist:

1. Sicherungskopie von `C:\xampp\apache\conf\extra\httpd-vhosts.conf` anlegen.
2. Am Ende der Datei einfügen:

   ```apache
   Listen 8081

   <VirtualHost *:8081>
       DocumentRoot "C:/xampp/htdocs/fanseite"
       ErrorLog "logs/fanseite-error.log"
       CustomLog "logs/fanseite-access.log" common
   </VirtualHost>
   ```

3. Apache neu starten und `http://localhost:8081/` aufrufen.
4. Schau in `C:\xampp\apache\logs` – gibt es die neuen Logdateien?

> 💡 Wenn Apache danach nicht mehr startet: Fehler im Control Panel lesen, ggf. die Sicherungskopie zurückspielen. Genau so arbeiten Admins! (Übrigens: Wenn du die Fehlerseite aus Aufgabe 5 nutzt, stimmt dort der Pfad `/fanseite/404.html` für Port 8081 nicht mehr. Warum?)

### Aufgabe 10: Vom Übungsserver zum echten Server

Dein XAMPP ist absichtlich bequem eingestellt – für einen Server im Internet wäre das gefährlich. Stell dir vor, deine Seite soll wirklich online gehen. Erstelle in deinem Lerntagebuch eine **Checkliste**, was sich ändern müsste, und begründe jeden Punkt in einem Satz. Diese Stichworte helfen dir beim Recherchieren:

| Bereich | Stichworte |
|---|---|
| Betriebssystem & Software | Linux-Server, Updates, nicht mehr unterstützte Versionen (*End of Life*) |
| Verschlüsselung | HTTPS, TLS-Zertifikat, Let's Encrypt |
| Fehlermeldungen | `display_errors` in der `php.ini` |
| Datenbank | `root`-Passwort, eigener DB-Benutzer, DB-Port nicht von außen erreichbar |
| Zugang | SSH mit Schlüssel statt Passwort, Firewall, nur nötige Ports offen |
| Betrieb | Backups (automatisch!), Monitoring, Logs auswerten |
| Recht | Impressum, Datenschutzerklärung (DSGVO) |

**Ausprobieren:** Setze in der `php.ini` testweise `display_errors=Off`, starte Apache neu und baue einen Fehler in eine PHP-Datei ein. Was sieht der Besucher jetzt? Wo findest du den Fehler stattdessen? Warum ist das auf einem echten Server besser? (Danach wieder auf `On` stellen, damit du weiter gut debuggen kannst.)

> 💡 Wenn möglich: Lass dir von jemandem aus der IT einen **echten Server** zeigen (z. B. eine SSH-Sitzung auf einem Linux-System oder die Verwaltungsoberfläche eines Hosters). Vergleiche mit deiner Checkliste.

---

## 🔎 Recherche

- **R5.5** Auf welchem **Betriebssystem** laufen die meisten Webserver im Internet? Warum ist das so? Welche anderen Webserver-Programme gibt es außer Apache? *(Tipp: w3techs.com)*
- **R5.6** Was besagt die **3-2-1-Backup-Regel**?
- **R5.7** Frag jemanden aus der IT-Abteilung: Wie sieht ein typischer Arbeitstag in der Server-Administration aus? Welche Ausbildung oder welches Studium braucht man dafür? *(Stichwort: Fachinformatiker/in für Systemintegration bzw. Anwendungsentwicklung)*
- **R5.10** Server im Internet werden fast immer über die Kommandozeile per **SSH** verwaltet. Was ist SSH, und warum meldet man sich besser mit einem **Schlüsselpaar** an als mit einem Passwort? Was ist der Unterschied zwischen einem eigenen Server im Rechenzentrum, einem gemieteten *vServer* und der *Cloud*?
