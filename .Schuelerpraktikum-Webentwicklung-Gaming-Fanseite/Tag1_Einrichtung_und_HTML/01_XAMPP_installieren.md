# Tag 1 · Teil 1: XAMPP installieren – ganz ohne Admin-Rechte

⏱️ **Dauer:** ca. 45–60 Minuten

## Worum geht's?

Eine Website liegt normalerweise auf einem **Server** irgendwo im Internet. Damit du nicht gleich einen echten Server mieten musst, machst du deinen eigenen PC zum Server. Dafür gibt es **XAMPP** – ein Paket, das alles Nötige enthält:

```mermaid
flowchart LR
    X["📦 XAMPP"] --> A["<b>A</b>pache<br/>Webserver"]
    X --> M["<b>M</b>ariaDB<br/>Datenbank"]
    X --> P["<b>P</b>HP<br/>Programmiersprache"]
    X --> P2["<b>P</b>erl<br/>(brauchen wir nicht)"]
    X --> Extra["+ phpMyAdmin<br/>+ Control Panel"]
```

### Warum „ohne Admin-Rechte“?

Auf Firmen- und Schulrechnern darfst du normalerweise keine Programme installieren – dafür braucht man **Administrator-Rechte**. Das ist Absicht und schützt den Rechner. Zum Glück gibt es XAMPP auch als **portable Version**: Die wird nicht installiert, sondern nur **entpackt**. Alles bleibt in einem einzigen Ordner.

---

## 🟢 Basis

### Schritt 0: Den richtigen Ordner wählen

XAMPP mag **keine Leerzeichen und keine Umlaute** im Pfad. Wir empfehlen:

| Möglichkeit | Pfad | Wann? |
|---|---|---|
| **A (bevorzugt)** | `C:\xampp` | Wenn du auf `C:\` einen Ordner anlegen darfst. |
| **B** | `C:\Users\DEINNAME\xampp` | Wenn A „Zugriff verweigert“ meldet. `DEINNAME` = dein Windows-Benutzername. Enthält er Leerzeichen oder Umlaute, frag deine Betreuerin oder deinen Betreuer. |
| **C** | `D:\xampp` | Falls es ein Laufwerk `D:` gibt, auf das du schreiben darfst. |

In diesen Unterlagen schreiben wir der Einfachheit halber immer **`C:\xampp`**. Wenn du einen anderen Ordner nimmst, denk dir deinen Pfad dazu.

> 🔎 **Teste es:** Öffne den Explorer (`Windows-Taste + E`), klicke links auf „Dieser PC“ → „Lokaler Datenträger (C:)“ und versuche, mit Rechtsklick → *Neu* → *Ordner* einen Ordner `xampp` anzulegen. Klappt es? Dann Möglichkeit A.

### Schritt 1: Herunterladen

1. Öffne im Browser diese Seite:
   **<https://sourceforge.net/projects/xampp/files/XAMPP%20Windows/8.2.12/>**
2. Lade die Datei **`xampp-portable-windows-x64-8.2.12-0-VS16.zip`** herunter (ca. 150 MB).
   - Warum nicht die neueste Version? Neuere XAMPP-Versionen (z. B. 8.5.x) gibt es nur noch als Installer – und der braucht in der Regel Admin-Rechte. 8.2.12 ist die neueste Version, die es als **portable ZIP** gibt. Zum Lernen reicht sie völlig aus.
   - ⚠️ Achte auf das Wort **portable** im Namen!
   - ⚠️ Nimm die **`.zip`**-Datei, nicht die `.exe` (der Installer braucht Admin-Rechte) und nicht `.7z` (dafür bräuchtest du ein Extra-Programm).

> 💡 Die Hauptseite von XAMPP ist <https://www.apachefriends.org/de/>. Dort findest du unter *Download* → *Weitere Downloads* ebenfalls den Link zu allen Versionen.

### Schritt 2: Entpacken

1. Öffne deinen **Downloads**-Ordner.
2. Rechtsklick auf die ZIP-Datei → **„Alle extrahieren …“**.
3. Als Ziel gibst du **`C:\`** ein (bei Möglichkeit B: `C:\Users\DEINNAME\`).
   Die ZIP-Datei enthält schon einen Ordner namens `xampp`, deshalb entsteht automatisch `C:\xampp`.
4. Warten … das dauert ein paar Minuten. Nutze die Zeit für die erste Recherche-Aufgabe (unten, R1.1).
5. **Kontrolle:** Es muss die Datei `C:\xampp\xampp-control.exe` geben.
   Liegt sie stattdessen in `C:\xampp\xampp\…`, verschiebe den inneren Ordner eine Ebene nach oben.

### Schritt 3: XAMPP an den Ordner anpassen

1. Öffne den Ordner `C:\xampp`.
2. Doppelklick auf **`setup_xampp.bat`**.
3. Es öffnet sich ein schwarzes Fenster. Das Skript passt alle Pfade an den Ort an, an dem XAMPP liegt. Wenn es fertig ist, drückst du eine beliebige Taste.

> ⚠️ Wenn Windows meldet „Der Computer wurde durch Windows geschützt“: auf **„Weitere Informationen“** → **„Trotzdem ausführen“** klicken. Wenn das nicht geht → Betreuer/in fragen.

### Schritt 4: Das Control Panel starten

1. Doppelklick auf **`xampp-control.exe`**.
2. Beim ersten Start wirst du nach der Sprache gefragt – wähle Deutsch oder Englisch.
3. Unten im Fenster erscheint vielleicht eine Meldung wie *„You are not running with administrator rights!“* – **das ist okay!** Wir brauchen keine Admin-Rechte, solange wir keine „Dienste“ einrichten.

```text
 ┌────────────────────────────────────────────────────────────┐
 │  XAMPP Control Panel                                       │
 │  Service  Module    PID   Port   Actions                   │
 │  [ ]      Apache                 [Start] [Admin] [Config]  │
 │  [ ]      MySQL                  [Start] [Admin] [Config]  │
 │  [ ]      FileZilla              [Start] ...               │
 │  ...                                                       │
 └────────────────────────────────────────────────────────────┘
```

> ⚠️ **Wichtig:** Die Kästchen in der Spalte **„Service“** (ganz links) **nicht anklicken!** Dafür bräuchte man Admin-Rechte.

### Schritt 5: Apache starten

1. Klick in der Zeile **Apache** auf **„Start“**.
2. Wahrscheinlich fragt die **Windows-Firewall**, ob Apache Zugriff aufs Netzwerk bekommen soll.
   → Klick auf **„Abbrechen“**. Dafür bräuchte man Admin-Rechte – und wir brauchen es auch nicht: Auf deinem eigenen PC funktioniert alles trotzdem. (Nur andere Rechner könnten deine Seite dann nicht sehen – und das ist auch gut so.)
3. Der Name „Apache“ wird **grün** hinterlegt, und bei *Port* steht `80, 443`.

### Schritt 6: Testen

1. Öffne deinen Browser und tippe in die Adresszeile: **`http://localhost`**
2. Du siehst die Begrüßungsseite von XAMPP („Welcome to XAMPP …“). **Dein eigener Webserver läuft!**

### Schritt 7: MySQL (MariaDB) starten

1. Im Control Panel bei **MySQL** auf **„Start“** klicken. Die Firewall-Frage wieder mit **„Abbrechen“** beantworten.
2. Öffne im Browser **`http://localhost/phpmyadmin`** – das ist die Verwaltungsoberfläche für die Datenbank. Die brauchen wir an Tag 4.

### Schritt 8: Deinen Projektordner anlegen

Alles, was im Ordner **`C:\xampp\htdocs`** liegt, liefert Apache als Website aus.

1. Lege in `C:\xampp\htdocs` einen neuen Ordner **`fanseite`** an.
2. Darin legst du einen Unterordner **`bilder`** an.

```mermaid
flowchart TB
    xampp["📁 C:\xampp"] --> htdocs["📁 htdocs<br/><i>alles hier ist im Browser erreichbar</i>"]
    xampp --> apache["📁 apache<br/>Webserver (+ Logs)"]
    xampp --> mysql["📁 mysql<br/>Datenbank"]
    xampp --> php["📁 php<br/>PHP (+ php.ini)"]
    xampp --> ctrl["⚙️ xampp-control.exe"]
    htdocs --> fanseite["📁 fanseite<br/><b>DEIN PROJEKT</b>"]
    fanseite --> bilder["📁 bilder"]
```

Merke dir diesen Zusammenhang:

| Datei auf der Festplatte | Adresse im Browser |
|---|---|
| `C:\xampp\htdocs\fanseite\index.html` | `http://localhost/fanseite/index.html` |
| `C:\xampp\htdocs\fanseite\quiz.html` | `http://localhost/fanseite/quiz.html` |

### Schritt 9: Richtig beenden

Am Ende des Tages:

1. Im Control Panel bei Apache und MySQL jeweils **„Stop“** klicken.
2. Dann rechts auf **„Beenden“ / „Quit“** klicken.
   (Das rote **X** oben rechts versteckt das Fenster nur unten rechts in der Taskleiste!)

> 💡 Besonders MySQL solltest du immer sauber stoppen. Wenn der Rechner einfach ausgeschaltet wird, kann die Datenbank im schlimmsten Fall beschädigt werden.

✅ **Geschafft, wenn:** `http://localhost` die XAMPP-Seite zeigt und `http://localhost/phpmyadmin` sich öffnet.

---

### Port 80 ist belegt

Wenn Apache nicht startet und im Control Panel etwas steht wie *„Port 80 in use by …“*, benutzt schon ein anderes Programm diese „Tür“. So weichst du auf Port **8080** aus:

1. Control Panel → Zeile Apache → **„Config“** → **„Apache (httpd.conf)“**.
2. Suche (`Strg + F`) die Zeile `Listen 80` und ändere sie in `Listen 8080`.
3. Suche `ServerName localhost:80` und ändere es in `ServerName localhost:8080`.
4. Speichern, Apache starten.
5. Ab jetzt lautet deine Adresse **`http://localhost:8080/`**.

Meldet das Control Panel, dass **Port 443** belegt ist, machst du das Gleiche in **„Apache (httpd-ssl.conf)“**: `Listen 443` → `Listen 4433` und bei `<VirtualHost _default_:443>` ebenfalls `4433`.

### Weitere Probleme

| Meldung | Was tun? |
|---|---|
| `VCRUNTIME140.dll wurde nicht gefunden` o. Ä. | Auf dem PC fehlt ein Microsoft-Paket (Visual C++ Redistributable). Das braucht Admin-Rechte → Betreuer/in. |
| Firewall-Fenster kommt immer wieder | Jedes Mal „Abbrechen“. |
| Apache wird kurz grün und dann wieder grau | Unten im Control Panel stehen Fehlermeldungen. Klick auf **„Logs“** → **„Apache (error.log)“** und lies die letzten Zeilen. |

---

## 🟡 Aufbau I: Erkunde dein XAMPP

1. Öffne den Ordner `C:\xampp` und schau dich um. Finde heraus (raten erlaubt, dann prüfen!):
   - Wo liegt die Datei `php.exe`?
   -> Hier `C:\xampp\php\php.exe` ✅
   - Wo liegt die Logdatei `access.log`? Öffne sie mit dem Editor. Was steht da drin? Rufe danach `http://localhost` im Browser auf und öffne die Datei erneut. Was hat sich verändert?
	-> Die acces.log datei is hier `C:\xampp\apache\logs\access.log`
1. Klick im Control Panel auf **„Netstat“**. Du siehst eine Liste aller Ports, die gerade auf deinem PC offen sind. Finde die Zeilen für Apache (`httpd.exe`)  und MariaDB (`mysqld.exe`). Welche Port-Nummern haben sie? 
	 -> Apache = 80 und  443 ✅
	 -> Maria MariaDB = 3306✅
2. Klick im Control Panel bei Apache auf **„Admin“**. Was passiert?
	Erstaunlich wenig, also das Dashboard öffnet sich aber sonst wenig
## 🔴 Aufbau II: Ein Blick unter die Haube

1. Öffne `http://localhost/dashboard/phpinfo.php`. Diese riesige Seite zeigt alle Einstellungen von PHP.
   - Welche **PHP-Version** läuft bei dir?
	-> soweit ich das sehe `8.2.12` 
   - Wo liegt die Datei **`php.ini`** (Zeile *Loaded Configuration File*)?
	->  in `C:\xampp\php\php.ini`
1. Die Datei `C:\xampp\htdocs\index.php` sorgt dafür, dass du beim Aufruf von `http://localhost` weitergeleitet wirst. Öffne sie in einem Editor. Kannst du (grob) erraten, wohin sie dich weiterleitet?
	-> So spontan würd ich sagen aufs Dashboard
2. Stoppe Apache und rufe `http://localhost` auf. Welche Fehlermeldung zeigt der Browser? Starte Apache wieder.
	-> Also Edge sagt: ,,Hmmm...diese Seite ist leider nicht erreichbar"

---

## 🔎 Recherche

- **R1.1** Wofür stehen die Buchstaben in **XAMPP**? Warum steht das X am Anfang? Welche Firma oder Gruppe entwickelt XAMPP – und aus welchem Land kommt sie? *(Tipp: apachefriends.org → „Über uns“ / Wikipedia)*
	
	-> "Auf der Website von Apache Friends heißt es, dass XAMPP für „XAMPP [Apache](https://en.wikipedia.org/wiki/Apache_HTTP_Server „Apache HTTP Server“) + [MariaDB](https://en.wikipedia.org/wiki/MariaDB „MariaDB“) + [PHP](https://en.wikipedia.org/wiki/PHP „PHP“) + [Perl](https://en.wikipedia.org/wiki/Perl „Perl“)“, was es zu einem [rekursiven Akronym](https://en.wikipedia.org/wiki/Recursive_acronym) macht." so [Wikipeida](https://en.wikipedia.org/wiki/XAMPP#Etymology)
	
- **R1.2** Warum dürfen normale Benutzer auf Firmen-PCs keine Programme installieren? Nenne mindestens **zwei Gründe**. *(Tipp: Frag auch mal jemanden aus der IT-Abteilung!)*
	
	-> Ziemlich simpel, es geht um Sicherheit, wenn jeder alles mögliche auf denn PCs installieren könnte hätt ich schon längst Steam Heruntergeladen und wär in nem CS Battle, neben natürlich der Gefahr der ganzen Viren die in einer Datei aus nem random Forum kommen 
	können
	 
- **R1.3** XAMPP ist für **Entwicklung** gedacht, nicht für echte Websites im Internet. Auf der XAMPP-Seite steht dazu eine Warnung. Was steht dort und warum? *(Tipp: Suche nach „XAMPP security“ oder in den FAQ.)* Und: Deine XAMPP-Version ist nicht die neueste. Warum ist das hier unkritisch, auf einem Server im Internet aber ein echtes Problem?
	
	-> "XAMPP is not meant for production use but only for development environments. XAMPP is configured to be open as possible to allow the developer anything he/she wants. For development environments, this is great but in a production environment, it could be fatal." 
	So das FAQ von XAMMP