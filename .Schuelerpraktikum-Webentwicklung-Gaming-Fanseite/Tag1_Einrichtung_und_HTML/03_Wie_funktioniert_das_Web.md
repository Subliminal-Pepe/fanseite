# Tag 1 · Teil 3: Wie funktioniert das Web? 🌐

⏱️ **Dauer:** ca. 45 Minuten

## Worum geht's?

Bevor du deine erste Seite baust, solltest du verstehen, was eigentlich passiert, wenn du im Browser eine Adresse eintippst und Enter drückst. Das klingt einfach – dahinter steckt aber eine ganze Kette von Schritten.

## Das Restaurant-Modell 🍽️

Stell dir das Web wie ein Restaurant vor:

| Im Restaurant                      | Im Web                                                                             |
| ---------------------------------- | ---------------------------------------------------------------------------------- |
| Du (Gast)                          | Dein **Browser** (der *Client*)                                                    |
| Die Speisekarte und die Bestellung | Die **URL** und die **Anfrage** (*Request*)                                        |
| Die Adresse des Restaurants        | Die **IP-Adresse** des Servers                                                     |
| Das Adressbuch / Navi              | Das **DNS** (übersetzt Namen wie `google.de` in IP-Adressen, Domain Naming System) |
| Der Kellner                        | Der **Webserver** (Apache)                                                         |
| Der Koch                           | **PHP** – bereitet die Seite frisch zu                                             |
| Die Vorratskammer                  | Die **Datenbank**                                                                  |
| Das Essen auf dem Teller           | Die **Antwort** (*Response*): HTML, CSS, Bilder …                                  |

## Was passiert beim Aufruf einer Seite?

```mermaid
sequenceDiagram
    actor Du
    participant B as 🌐 Browser
    participant D as 📖 DNS-Server
    participant W as 🖥️ Webserver (Apache)
    participant P as 🧠 PHP
    participant DB as 📚 Datenbank

    Du->>B: tippt www.beispiel.de ein
    B->>D: Welche IP hat www.beispiel.de?
    D-->>B: 93.184.215.14
    B->>W: GET /index.php (HTTP-Request)
    W->>P: Bitte index.php ausführen
    P->>DB: SELECT * FROM highscores
    DB-->>P: Daten
    P-->>W: fertiges HTML
    W-->>B: HTTP-Response (200 OK + HTML)
    B->>W: GET /style.css, /bild.png ...
    W-->>B: CSS, Bilder
    B-->>Du: zeigt die fertige Seite an
```

Bei **reinen HTML-Dateien** fällt der Teil mit PHP und Datenbank weg: Apache schickt die Datei einfach so, wie sie ist.

### Und bei dir mit XAMPP?

Bei dir sind **Client und Server derselbe Rechner**! Der Name dafür ist **`localhost`** – „der Rechner, auf dem ich gerade sitze“. Die zugehörige IP-Adresse ist immer **`127.0.0.1`**. Ein DNS-Server wird dafür nicht gebraucht.

```mermaid
flowchart LR
    subgraph PC["Dein PC"]
        Browser["🌐 Browser"] -- "http://localhost/fanseite/" --> Apache["🖥️ Apache<br/>(Port 80)"]
        Apache -- "liest Dateien aus" --> htdocs["📁 C:\xampp\htdocs"]
        Apache -- "Antwort" --> Browser
    end
```

### Eine URL auseinandernehmen

```text
  http://localhost:80/fanseite/quiz.html?level=2
  └─┬─┘  └───┬───┘└┬┘└──────┬─────────┘└──┬──┘
 Protokoll  Host  Port     Pfad        Parameter
```

### HTTP-Statuscodes – die Antwort-Nummern

Der Server schickt mit jeder Antwort eine Nummer mit:

| Code | Bedeutung | Im Restaurant |
|---|---|---|
| **200** OK | Alles gut, hier ist die Seite | „Bitte sehr, Ihr Essen!“ |
| **301** / **302** | Die Seite ist umgezogen | „Das gibt's jetzt am Nachbartisch.“ |
| **403** Forbidden | Zugriff verboten | „Das ist nur für Personal!“ |
| **404** Not Found | Gibt's nicht | „Das steht nicht auf der Karte.“ |
| **500** Internal Server Error | Fehler auf dem Server | „Die Küche brennt!“ 🔥 |

---

## 🟢 Basis: Schau dem Browser über die Schulter

1. Öffne `http://localhost/dashboard/` in **Firefox, Chrome oder Edge**.
2. Drück **`F12`**. Es öffnen sich die **Entwicklerwerkzeuge** (DevTools) – das wichtigste Werkzeug aller Webentwickler.
3. Klick auf den Reiter **„Netzwerk“** (bzw. „Network“).
4. Lade die Seite neu (`F5`).
5. Beantworte im Lerntagebuch:
   - Wie viele Dateien (*Requests*) hat der Browser geladen, um diese **eine** Seite anzuzeigen?
   - Welche Dateitypen erkennst du (Spalte *Typ*)?
   - Welche Statuscodes siehst du?
6. Rufe jetzt eine Seite auf, die es nicht gibt, z. B. `http://localhost/gibtsnicht.html`. Welchen Statuscode zeigt der Netzwerk-Reiter?

## 🟡 Aufbau I: Die Kommandozeile fragt das Internet

Öffne die **Eingabeaufforderung** (Windows-Taste, `cmd` tippen, Enter) und probiere aus:

```cmd
ping localhost
ping 127.0.0.1
nslookup boyens-medien.de
nslookup wikipedia.org
```

- Was macht `ping`? Was bedeutet die Zahl hinter `Zeit=`?
	- ping sendet eine status anfrage an einen definierten server, die zahl hinter `Zeit=` steht für die dauer in millisekunden
- Was macht `nslookup`? Welche IP-Adresse hat `wikipedia.org`?
	- nslookup sucht die ip adresse für die domain wikipedia.org in dem beispiel  `2a02:ec80:300:ed1a::1 185.15.59.224`
- Rufe die IP-Adresse von `wikipedia.org` direkt im Browser auf. Was passiert? (Es kann sein, dass es **nicht** funktioniert – überlege, warum!)
	- ich denke mal wegen DNS, weil die adresse keine Domain ist

> 💡 In manchen Firmennetzen sind `ping` oder `nslookup` nach außen gesperrt. Dann funktioniert nur `ping localhost`. Frag ruhig nach, warum eine Firma so etwas sperrt!

## 🔴 Aufbau II: Den Weg der Daten verfolgen

1. Gib in der Eingabeaufforderung `tracert wikipedia.org` ein. Was zeigt dir das Programm? Wie viele „Stationen“ (*Hops*) gibt es?
	-> Der Befehl gibt an wieviele hops es gibt, in meinem fall 6, und wie lange das gedauert hat.
2. Finde mit `ipconfig` heraus, welche IP-Adresse **dein** PC im Netzwerk hat. Warum ist das eine andere als `127.0.0.1`?
	Die `127.0.0.1` is die IP Adresse speziell für Localhost also auf dem gerät gehostete Website, der PC hat die `172.25.68.172`
3. Schau in den DevTools (Reiter *Netzwerk*) bei einem Request auf **„Header“**. Finde den Eintrag `Server:` in der Antwort. Welchen Server und welches Betriebssystem verrät dein Apache? *(Admins verstecken diese Info auf echten Servern übrigens gern – warum wohl?)*
	
	Dort wird angezeigt welches Betriebs System vom Server benutzt wird, Admins verstecken das wahrscheinlich gerne weil das die Angriffsfläche verringert, wenn zb eine Person unerlaubten Admin zugriff haben wollen müssen diese wissen auf welchem OS der Server läuft, da jedes OS ein anderen weg benutzt. 

---

## 🔎 Recherche

- **R1.6** Wer hat das **World Wide Web** erfunden, wann und wo? Wie lautete die Adresse der **allerersten Website** – und kann man sie heute noch besuchen?
	-> Entwickelt wurde es von **Tim Berners-Lee** in 1989 und präsentiert auf der CERN (European Organization for Nuclear Research) die erste Website ist quasi das README für das World Wide Web - [The World Wide Web project](https://info.cern.ch/hypertext/WWW/TheProject.html)
- **R1.7** Was ist der Unterschied zwischen dem **Internet** und dem **World Wide Web**? Nenne zwei andere Dienste, die das Internet nutzen, aber nicht zum Web gehören.
	Ganz salopp würd ich mal das Intranet nennen und der unterschied ist glaub ich das dass World Wide web in dem Internet läuft und als Verbindung zwischen denn Webseiten dient.
- **R1.8** Warum ist **HTTPS** heute Standard? Woran erkennst du im Browser, dass eine Verbindung verschlüsselt ist?
	
	Also fangen wir mal bei http an das steht für Hypertext Transfer Protocol welches benutzt wird für die Übertragung von web Ressourcen, und https hängt halt das Secure noch mit dran welches die Übertragung verschlüsselt und die Website authentifiziert. Man kann https an der URL erkennen aber auch an dem schloss neben der URL. Https wird heute als Standard verwendet weil es eine extra Vertrauens Vertrauenswürdigkeit Verifizierung hinzufügt und somit auch den Nutzer als Indikator dient wenn man auf einer Seite vorsichtig sein sollte.