# So funktioniert die Woche

## Dein Projekt: Die Gaming-Fanseite 🎮

Du baust eine Website über **dein Lieblingsspiel** (oder eine Spielereihe, ein Genre, eine Konsole …). Am Ende der Woche hat deine Seite:

- eine **Startseite** mit Infos zum Spiel,
- eine Seite mit deinen **Top-Spielen** oder Charakteren,
- ein **Quiz**, das im Browser läuft (JavaScript),
- ein **Gästebuch**, in das Besucher etwas schreiben können (PHP + Datenbank),
- eine **Highscore-Liste**, in der die Quiz-Ergebnisse gespeichert werden.

> ⚠️ Deine Seite wird am Ende im Unternehmen präsentiert. Wähle deshalb ein Spiel, das du auch Kolleginnen und Kollegen gern vorstellst – und das für dein Alter freigegeben ist (USK). Bilder aus dem Internet darfst du für deine private Übungsseite nutzen – aber schreib immer dazu, woher sie kommen. Warum das wichtig ist, recherchierst du an Tag 1.

So hängt alles zusammen:

```mermaid
flowchart TB
    subgraph Browser["💻 Browser (dein Rechner)"]
        HTML["HTML<br/>Inhalt"] --- CSS["CSS<br/>Aussehen"]
        CSS --- JS["JavaScript<br/>Quiz-Logik"]
    end
    subgraph Server["🖥️ Server (XAMPP)"]
        Apache["Apache<br/>Webserver"] --> PHP["PHP<br/>Gästebuch & Highscore"]
        PHP --> DB[("MariaDB<br/>Datenbank")]
    end
    Browser -- "Anfrage (Request)" --> Apache
    Apache -- "Antwort (Response)" --> Browser
```

## Die drei Stufen 🟢🟡🔴

| Stufe | Bedeutung | Muss ich das schaffen? |
|---|---|---|
| 🟢 **Basis** | Das Wichtigste des Tages. Darauf baut der nächste Tag auf. | **Ja** |
| 🟡 **Aufbau I** | Erweiterungen, die deine Seite besser machen. | Wenn du Zeit hast – meistens ja |
| 🔴 **Aufbau II** | Anspruchsvolle Aufgaben mit wenig Anleitung – hier recherchierst du selbst in der Dokumentation. | Nein – aber versuch dich daran! |

Es ist **völlig normal**, nicht alles zu schaffen. Auch erfahrene Entwickler schlagen ständig in der Dokumentation nach. Wichtig ist, dass du verstehst, was du tust.

> 💡 Bei einigen Aufgaben bekommst du ein **Code-Gerüst mit Lücken** (`???`). Das ist ein Angebot, keine Pflicht: Wenn du dir zutraust, die Lösung ohne Gerüst zu schreiben – mach das!

## Recherche-Aufgaben

Mit 🔎 markierte Aufgaben löst du nicht mit Code, sondern indem du **nachforschst** – im Internet, in Dokumentationen oder indem du jemanden in der Firma fragst. Schreib die Antworten **in eigenen Worten** in dein [Lerntagebuch](Lerntagebuch.md). Abschreiben bringt nichts, verstehen schon!

Gute Quellen:

| Quelle | Sprache | Wofür |
|---|---|---|
| [SELFHTML-Wiki](https://wiki.selfhtml.org/) | Deutsch | HTML, CSS, JavaScript, PHP – sehr gut erklärt |
| [MDN Web Docs](https://developer.mozilla.org/de/) | Deutsch/Englisch | Die „offizielle“ Referenz für HTML, CSS, JS |
| [W3Schools](https://www.w3schools.com/) | Englisch | Viele kurze Beispiele zum Ausprobieren („Try it yourself“) |
| [PHP-Handbuch](https://www.php.net/manual/de/) | Deutsch | Alle PHP-Funktionen |
| [MariaDB Knowledge Base](https://mariadb.com/kb/en/) | Englisch | Alles zu SQL und MariaDB |
| [Apache Friends (XAMPP)](https://www.apachefriends.org/de/) | Deutsch | XAMPP-Downloads und FAQ |

### KI-Assistenten (ChatGPT, Copilot & Co.)

In der Softwareentwicklung werden KI-Assistenten heute oft eingesetzt – du darfst sie diese Woche auch benutzen, und zwar so:

- **Erklären lassen: ja.** („Was macht `flex-wrap`?“, „Warum bekomme ich diese Fehlermeldung?“)
- **Komplette Aufgaben lösen lassen: nein.** Du lernst nichts, und in der Präsentation fällt es auf.
- **Regel für jeden Code:** Code, der in deinem Projekt landet, musst du **Zeile für Zeile erklären können**.
- **Prüfen:** KIs erfinden manchmal Funktionen oder bauen Sicherheitslücken ein. Teste alles und vergleiche mit der offiziellen Dokumentation.
- **Keine Firmendaten** und keine persönlichen Daten in KI-Tools eingeben. Frag im Zweifel nach, welche Tools im Unternehmen erlaubt sind.

## Ein typischer Tag

```mermaid
gantt
    title Ein Praktikumstag (ca. 7 Stunden)
    dateFormat HH:mm
    axisFormat %H:%M
    section Vormittag
    Start & Rückblick       :a1, 08:00, 15m
    Neues Thema (Basis)     :a2, after a1, 105m
    Pause                   :crit, a3, after a2, 15m
    Basis weiter            :a4, after a3, 75m
    section Mittag
    Mittagspause            :crit, b1, 11:30, 45m
    section Nachmittag
    Aufbau I                :c1, 12:15, 90m
    Pause                   :crit, c2, after c1, 15m
    Aufbau II / Recherche   :c3, after c2, 60m
    Lerntagebuch & Tagesabschluss :c4, after c3, 30m
```

Die Zeiten sind nur ein Beispiel – deine Betreuerin oder dein Betreuer sagt dir, wie es bei euch läuft.

## Regeln für gutes Arbeiten

1. **Speichern, speichern, speichern!** `Strg + S` nach jeder Änderung.
2. **Kleine Schritte:** Ändere wenig, teste sofort im Browser (`F5`). So findest du Fehler schneller.
3. **Fehlermeldungen lesen:** Sie sehen gruselig aus, sagen dir aber meistens genau, was falsch ist (und in welcher Zeile).
4. **Dateinamen:** nur Kleinbuchstaben, keine Leerzeichen, keine Umlaute. Also `top-spiele.html` statt `Meine Top Spiele.html`.
5. **Fragen:** Wenn du 15 Minuten festhängst, frag nach – mit einer guten Beschreibung des Problems (siehe [Hilfe-Seite](Hilfe_wenn_es_klemmt.md)). Im Job ist das ganz normal.
6. **Lerntagebuch:** Am Ende jedes Tages 3–5 Sätze: Was habe ich gelernt? Was war schwer? Was war interessant? Das hilft dir auch beim Praktikumsbericht für die Schule.
7. **Sicherheitstests nur auf deinem eigenen Rechner!** In dieser Woche probierst du Angriffe wie XSS und SQL-Injection aus – ausschließlich an deiner eigenen Seite auf `localhost`. Dasselbe bei fremden Websites, Servern oder Netzwerken auszuprobieren ist **verboten** und strafbar (§§ 202a–202c, 303a/b StGB – z. B. Ausspähen von Daten, Computersabotage), auch wenn es „nur ein Test“ sein soll. Wer Sicherheitslücken professionell sucht, tut das nur mit schriftlichem Auftrag.
