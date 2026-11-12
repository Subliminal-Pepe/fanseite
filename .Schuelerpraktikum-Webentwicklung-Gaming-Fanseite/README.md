# Praktikumswoche Webentwicklung – Start hier!

Willkommen zu deiner Praktikumswoche!

In den nächsten fünf Tagen baust du **deine eigene Gaming-Fanseite** – von der ersten leeren Datei bis zu einer Website mit **Quiz, Gästebuch und Highscore-Liste**, die in einer echten Datenbank gespeichert wird. Dabei lernst du die Techniken kennen, mit denen ein großer Teil des Internets gebaut ist:

| Technik | Wofür? | Vergleich |
|---|---|---|
| **HTML** | Inhalt und Struktur einer Seite | Das Skelett |
| **CSS** | Aussehen: Farben, Schriften, Layout | Die Kleidung |
| **JavaScript** | Bewegung und Interaktion im Browser | Die Muskeln |
| **PHP** | Programme, die auf dem Server laufen | Das Gehirn |
| **MariaDB / MySQL** | Daten dauerhaft speichern | Das Gedächtnis |
| **Apache (XAMPP)** | Der Webserver, der alles ausliefert | Der Kellner |
| **Git** *(Zusatzmodul)* | Versionsverwaltung – jede Änderung nachvollziehbar sichern | Die Zeitmaschine |

**Vorkenntnisse brauchst du nicht.** Alles wird Schritt für Schritt erklärt. Wenn du schneller vorankommst, findest du in jeder Aufgabe anspruchsvollere Stufen – und im Ordner [`Zusatz`](Zusatz/) ein Modul zu **Git**, dem Werkzeug, mit dem praktisch alle Entwicklungsteams arbeiten.

Du arbeitest diese Woche ähnlich wie Berufseinsteiger in einem Entwicklungsteam: Du bekommst Aufgaben, recherchierst selbstständig, fragst gezielt nach und stellst am Ende dein Ergebnis vor.

---

## Dein Wochenplan

```mermaid
flowchart LR
    T1["<b>Tag 1</b><br/>XAMPP & VS Code<br/>Wie funktioniert das Web?<br/>HTML"]
    T2["<b>Tag 2</b><br/>CSS<br/>Farben, Layout,<br/>Handy-Ansicht"]
    T3["<b>Tag 3</b><br/>JavaScript<br/>Interaktion &<br/>Quiz"]
    T4["<b>Tag 4</b><br/>PHP & Datenbank<br/>Formulare,<br/>SQL"]
    T5["<b>Tag 5</b><br/>Highscore mit DB<br/>Server-Admin<br/>Präsentation"]
    T1 --> T2 --> T3 --> T4 --> T5
```

| Tag | Thema | Ordner |
|---|---|---|
| 1 | Einrichtung (XAMPP, VS Code), Wie das Web funktioniert, HTML | [`Tag1_Einrichtung_und_HTML`](Tag1_Einrichtung_und_HTML/) |
| 2 | CSS – Gestaltung und Layout | [`Tag2_CSS`](Tag2_CSS/) |
| 3 | JavaScript – Interaktion und Quiz | [`Tag3_JavaScript`](Tag3_JavaScript/) |
| 4 | PHP und MariaDB – Formulare und Datenbank | [`Tag4_PHP_und_Datenbank`](Tag4_PHP_und_Datenbank/) |
| 5 | PHP + Datenbank zusammen, Server-Administration, Präsentation, Berufsorientierung | [`Tag5_Highscore_Server_Abschluss`](Tag5_Highscore_Server_Abschluss/) |
| ab 2 | Zusatzmodul: Versionsverwaltung mit Git | [`Zusatz`](Zusatz/) |

---

## So arbeitest du mit diesen Unterlagen

1. Lies zuerst [`00_Start/So_funktioniert_die_Woche.md`](00_Start/So_funktioniert_die_Woche.md).
2. Arbeite die Dateien eines Tages **der Reihe nach** durch (`01_…`, `02_…`, …).
3. Jede Aufgabe hat drei Stufen:
   - 🟢 **Basis** – das schaffst du auf jeden Fall. Damit geht's morgen weiter.
   - 🟡 **Aufbau I** – wenn die Basis läuft. Mehr Funktionen, mehr Tüftelei.
   - 🔴 **Aufbau II** – anspruchsvoll, mit wenig Anleitung. Hier arbeitest du wie im echten Job: Doku lesen, ausprobieren, Lösung finden.
4. 🔎 **Recherche-Aufgaben** findest du überall. Schreib deine Antworten in dein [Lerntagebuch](00_Start/Lerntagebuch.md).
5. Nicht weiter? → [Hilfe-Seite](00_Start/Hilfe_wenn_es_klemmt.md), dann deine Betreuerin oder deinen Betreuer fragen. **Fragen ist ausdrücklich erwünscht!**

## Nützliches

- [Glossar – Fachbegriffe einfach erklärt](00_Start/Glossar.md)
- [Spickzettel](Spickzettel/) für HTML, CSS, JavaScript, PHP und SQL
- [Lerntagebuch-Vorlage](00_Start/Lerntagebuch.md)
- [Zusatzmodul Git](Zusatz/Git_Versionsverwaltung.md) – ab Tag 2 empfohlen

> 💡 **Tipp:** Diese Markdown-Dateien sehen in **VS Code** am schönsten aus: Datei öffnen und `Strg + Umschalt + V` drücken – dann siehst du die Vorschau mit Tabellen und Bildern. Für die Diagramme brauchst du die Erweiterung *„Markdown Preview Mermaid Support“* (wird in Tag 1 erklärt).

Viel Erfolg!
