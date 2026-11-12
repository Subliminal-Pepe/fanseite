# Tag 5 · Teil 4: Abschluss, Präsentation & Berufsorientierung

⏱️ **Dauer:** ca. 1,5 Stunden

## Worum geht's?

Du hast in einer Woche eine komplette Webanwendung gebaut – mit Frontend, Backend und Datenbank. Das ist eine echte Leistung. Jetzt zeigst du, was du geschafft hast – so, wie man im Job ein Projektergebnis vorstellt.

## Das hast du diese Woche gebaut

```mermaid
flowchart TB
    subgraph Frontend["🎨 Frontend (Browser)"]
        H["HTML-Seiten<br/>Start · Top 5 · Charaktere"]
        C["style.css<br/>Farben · Flexbox · Handy"]
        J["JavaScript<br/>Fakten · Clicker · Quiz"]
    end
    subgraph Backend["🧠 Backend (Server)"]
        P["PHP<br/>Gästebuch · Highscore"]
        D[("MariaDB<br/>gaestebuch · highscores")]
        A["Apache<br/>Logs · .htaccess · Backup"]
    end
    Frontend <-->|HTTP| A
    A --> P
    P <-->|SQL| D
```

---

## 🟢 Basis

### Aufgabe 1: Aufräumen und testen ✅

Geh deine Seite mit dieser Checkliste durch:

- [ ] Alle Links im Menü funktionieren auf **allen** Seiten.
- [ ] Alle Bilder werden angezeigt und haben ein `alt`-Attribut.
- [ ] Die Bildquellen sind angegeben.
- [ ] Die Seite sieht in der Handy-Ansicht gut aus.
- [ ] Das Quiz läuft ohne Fehler (`F12` → Konsole: keine roten Meldungen).
- [ ] Gästebuch: Eintragen und Anzeigen klappen.
- [ ] Highscore: Eintragen und Anzeigen klappen, richtig sortiert.
- [ ] Testdateien (`test_db.php`, `backup.sql` …) sind gelöscht oder liegen nicht mehr in `htdocs`.

### Aufgabe 2: Präsentation vorbereiten

Bereite eine **kurze Präsentation (ca. 10 Minuten)** vor. Du brauchst dafür keine Folien – zeig einfach deine Seite live im Browser und deinen Code in VS Code. Diese Fragen helfen dir als roter Faden:

1. **Was** habe ich gebaut? (Seite live vorführen – inklusive Quiz und Highscore!)
2. **Wie** funktioniert es? Erkläre das Zusammenspiel von Browser, Apache, PHP und Datenbank. Zeig dazu gern das Diagramm oben.
3. **Worauf bin ich stolz?** Zeig deinen Lieblings-Code.
4. **Was war schwierig** und wie habe ich es gelöst?
5. **Sicherheit:** Erkläre XSS und SQL-Injection in einem Satz und zeige, wie deine Seite geschützt ist.
6. **Was nehme ich mit?** Könnte ich mir einen Beruf in diesem Bereich vorstellen?
7. **Ausblick:** Was würdest du als Nächstes einbauen, wenn du eine weitere Woche Zeit hättest?

> 💡 **Präsentations-Tipps:** Vorher einmal komplett durchklicken. Browser-Zoom vergrößern (`Strg` + `+`), damit alle etwas sehen. Wenn bei der Live-Vorführung etwas schiefgeht: ruhig bleiben, das passiert auch Profis.

### Aufgabe 3: Lerntagebuch abschließen

Fülle den Abschnitt für Tag 5 und den **Rückblick auf die Woche** aus.

---

## 🟡 Aufbau I: Dein Projekt mit nach Hause nehmen 🏠

Du willst zu Hause weitermachen? So nimmst du alles mit:

1. **Datenbank exportieren:** phpMyAdmin → `fanseite` → *Exportieren* → `fanseite.sql` speichern.
2. **Dateien einpacken:** Rechtsklick auf den Ordner `C:\xampp\htdocs\fanseite` → *Senden an* → *ZIP-komprimierter Ordner*.
3. Beides auf einen USB-Stick kopieren (oder dir schicken lassen – frag deine Betreuerin oder deinen Betreuer).
4. Zu Hause: XAMPP herunterladen (zu Hause darfst du vermutlich den normalen Installer nehmen), den Ordner `fanseite` nach `htdocs` kopieren, in phpMyAdmin eine Datenbank `fanseite` anlegen und `fanseite.sql` **importieren**. Fertig!

> 💡 Schreib dir die Anleitung ins Lerntagebuch – dann weißt du es zu Hause noch.

## 🔴 Aufbau II: Eine README schreiben

Profis dokumentieren ihre Projekte in einer Datei `README.md` (genau wie diese Anleitungen hier!). Schreibe eine `README.md` für deine Fanseite in **Markdown** mit:

- Projektname und kurzer Beschreibung
- Liste der verwendeten Techniken
- Anleitung zur Installation (siehe Aufbau I)
- Ein Mermaid-Diagramm deiner Datenbank-Tabellen oder des Seitenaufbaus
- Ideen, was du noch einbauen würdest

Markdown lernen: <https://www.markdownguide.org/basic-syntax/> (Englisch) oder schau dir einfach den Quelltext dieser Datei an!

---

## Wie geht's weiter? Zum Weiterlernen zu Hause

| Angebot | Was? | Sprache |
|---|---|---|
| [SELFHTML](https://wiki.selfhtml.org/) | Nachschlagewerk & Tutorials für HTML, CSS, JS, PHP | Deutsch |
| [MDN Web Docs – Lernbereich](https://developer.mozilla.org/de/docs/Learn) | Strukturierter Kurs „Webentwicklung lernen“ | Deutsch/Englisch |
| [freeCodeCamp](https://www.freecodecamp.org/) | Interaktive Kurse mit Zertifikaten | Englisch |
| [The Odin Project](https://www.theodinproject.com/) | Kompletter Lehrplan für Webentwicklung mit eigenen Projekten | Englisch |
| [CS50 (Harvard)](https://cs50.harvard.edu/x/) | Bekannte Einführung in die Informatik – anspruchsvoll, aber sehr gut | Englisch |
| [Learn Git Branching](https://learngitbranching.js.org/?locale=de_DE) | Git interaktiv lernen | Deutsch |
| [OverTheWire: Bandit](https://overthewire.org/wargames/bandit/) | Linux-Kommandozeile und SSH als Spiel – für alle, die sich für Serveradministration interessieren. Eine **legale** Übungsumgebung, die genau dafür gebaut wurde. | Englisch |
| [SQL Island](https://sql-island.informatik.uni-kl.de/) | SQL-Adventure | Deutsch |
| [Bundeswettbewerb Informatik](https://bwinf.de/) | Wettbewerb für Schülerinnen und Schüler | Deutsch |
| Jugend hackt, Programmier-AGs, lokale Hackspaces | Gemeinsam mit anderen an Projekten arbeiten | Deutsch |

## Berufsorientierung

Du bist 17 – vielleicht steht die Entscheidung, wie es nach der Schule weitergeht, schon bald an. Diese Wege führen in die Softwareentwicklung oder Serveradministration:

```mermaid
flowchart LR
    Du(["Nach der Schule"]) --> Ausb["Ausbildung<br/>(meist 3 Jahre, dual:<br/>Betrieb + Berufsschule)"]
    Du --> Dual["Duales Studium<br/>(Hochschule + Betrieb)"]
    Du --> Studium["Studium<br/>(Hochschule / Uni)"]
    Ausb --> FIAE["Fachinformatiker/in<br/>Anwendungsentwicklung<br/><i>Software bauen</i>"]
    Ausb --> FISI["Fachinformatiker/in<br/>Systemintegration<br/><i>Server, Netzwerke, IT-Betrieb</i>"]
    Ausb --> FIW["Fachinformatiker/in<br/>Daten- und Prozessanalyse /<br/>Digitale Vernetzung"]
    Dual --> DI["z. B. Informatik,<br/>Wirtschaftsinformatik"]
    Studium --> Inf["Informatik, Medieninformatik,<br/>Wirtschaftsinformatik u. a."]
```

| | Ausbildung | Duales Studium | Studium |
|---|---|---|---|
| Voraussetzung | je nach Betrieb, oft mittlerer Abschluss oder (Fach-)Abitur | meist (Fach-)Abitur + Vertrag mit einem Unternehmen | (Fach-)Abitur |
| Geld | Ausbildungsvergütung ab dem 1. Jahr | Vergütung vom Unternehmen | in der Regel keine (ggf. BAföG, Nebenjob) |
| Schwerpunkt | Praxis im Betrieb | Theorie + Praxis im Wechsel | Theorie, Wissenschaft |
| Abschluss | IHK-Prüfung | Bachelor (+ teils IHK) | Bachelor / Master |

> 💡 **Timing:** Viele Unternehmen besetzen Ausbildungs- und duale Studienplätze schon **ein Jahr im Voraus**. Wer im übernächsten Sommer anfangen möchte, sollte sich oft schon im Herbst davor bewerben.

### Was du aus dieser Woche mitnehmen kannst

- **Praktikumsbescheinigung:** Bitte am letzten Tag um eine Bescheinigung – gern mit ein paar Sätzen dazu, was du gemacht hast.
- **Lebenslauf / Bewerbung:** Beschreibe dein Projekt konkret, z. B. „Webanwendung mit HTML, CSS, JavaScript, PHP und MariaDB entwickelt (Quiz mit Highscore-Datenbank, Gästebuch mit Schutz vor SQL-Injection und XSS)“. Konkrete Angaben sagen mehr als „Ich interessiere mich für Computer“.
- **Feedback-Gespräch:** Frag deine Betreuerin oder deinen Betreuer: Was lief gut? Woran sollte ich weiterarbeiten? Welcher Weg würde zu mir passen?
- **Kontakt:** Frag, ob du dich bei Interesse an einem Ausbildungsplatz oder dualen Studium melden darfst.

## 🔎 Recherche

- **R5.8** Welche Ausbildungen und dualen Studiengänge im IT-Bereich bietet dieses Unternehmen an – und welche Unternehmen in deiner Region? Wann ist dort Bewerbungsschluss? Was verdient man ungefähr im ersten Ausbildungsjahr? *(Tipp: Frag direkt hier nach; außerdem Arbeitsagentur, IHK-Lehrstellenbörse)*
- **R5.11** Wie verändern **KI-Assistenten** die Arbeit in der Softwareentwicklung? Frag dazu auch jemanden im Unternehmen: Welche Tools werden genutzt, wofür – und wofür ausdrücklich nicht? Welche Fähigkeiten werden dadurch eher **wichtiger**?

---

**Danke für deine Mitarbeit und viel Erfolg!**
