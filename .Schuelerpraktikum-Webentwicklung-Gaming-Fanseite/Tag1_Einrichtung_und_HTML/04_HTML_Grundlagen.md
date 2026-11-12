# Tag 1 · Teil 4: HTML – Deine erste Webseite 🦴

⏱️ **Dauer:** Rest des Tages (ca. 3–3,5 Stunden)

## Worum geht's?

**HTML** (*HyperText Markup Language*) ist keine Programmiersprache, sondern eine **Auszeichnungssprache**: Du sagst dem Browser, *was* etwas ist – „Das ist eine Überschrift“, „Das ist ein Absatz“, „Das ist ein Bild“. Wie es *aussieht*, kommt morgen mit CSS.

## So sieht HTML aus

HTML besteht aus **Elementen**. Die meisten haben ein öffnendes und ein schließendes **Tag**:

```text
   öffnendes Tag      Inhalt       schließendes Tag
        ↓               ↓                 ↓
      <h1>   Mein Lieblingsspiel   </h1>
```

Manche Tags haben **Attribute** mit Zusatzinfos:

```html
<a href="top-spiele.html">Zu meinen Top-Spielen</a>
<img src="bilder/logo.png" alt="Logo des Spiels">
```

`<img>` hat übrigens kein schließendes Tag – es hat ja keinen Inhalt.

## Das Grundgerüst

Jede HTML-Seite hat dieses Gerüst:

```html
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titel im Browser-Tab</title>
</head>
<body>
    <!-- Hier kommt alles hin, was man auf der Seite sieht -->
</body>
</html>
```

```mermaid
flowchart TB
    html["&lt;html&gt;"] --> head["&lt;head&gt;<br/><i>unsichtbar: Infos für den Browser</i>"]
    html --> body["&lt;body&gt;<br/><i>sichtbar: der Inhalt</i>"]
    head --> meta["&lt;meta&gt;"]
    head --> title["&lt;title&gt;"]
    body --> h1["&lt;h1&gt;"]
    body --> p["&lt;p&gt;"]
    body --> img["&lt;img&gt;"]
    body --> ul["&lt;ul&gt;"]
    ul --> li1["&lt;li&gt;"]
    ul --> li2["&lt;li&gt;"]
```

> 💡 **Tipp für VS Code:** Tippe in einer leeren `.html`-Datei ein Ausrufezeichen `!` und drück **Tab** (oder Enter) – das komplette Grundgerüst wird eingefügt. Die Funktion heißt *Emmet* und kann noch viel mehr: Probier mal `ul>li*5` + Tab.

## Die wichtigsten Tags

| Tag | Bedeutung | Beispiel |
|---|---|---|
| `<h1>` … `<h6>` | Überschriften (1 = größte) | `<h1>Minecraft</h1>` |
| `<p>` | Absatz (*paragraph*) | `<p>Ein Spiel mit Blöcken.</p>` |
| `<strong>` / `<em>` | wichtig (fett) / betont (kursiv) | `<strong>Achtung!</strong>` |
| `<br>` | Zeilenumbruch | `Zeile 1<br>Zeile 2` |
| `<a href="…">` | Link | `<a href="https://wiki.selfhtml.org">SELFHTML</a>` |
| `<img src="…" alt="…">` | Bild | `<img src="bilder/held.png" alt="Der Held">` |
| `<ul>` + `<li>` | Liste mit Punkten | siehe unten |
| `<ol>` + `<li>` | nummerierte Liste | siehe unten |
| `<table>`, `<tr>`, `<th>`, `<td>` | Tabelle, Zeile, Kopfzelle, Zelle | siehe Aufgabe 2 |
| `<div>` | neutraler Container (Kiste) | `<div>…</div>` |
| `<!-- … -->` | Kommentar (unsichtbar) | `<!-- TODO: Bild einfügen -->` |

```html
<ul>
    <li>Erster Punkt</li>
    <li>Zweiter Punkt</li>
</ul>
```

📚 **Nachschlagen:** [SELFHTML: HTML-Einstieg](https://wiki.selfhtml.org/wiki/HTML/Tutorials/Einstieg) · [MDN: HTML-Grundlagen](https://developer.mozilla.org/de/docs/Learn/Getting_started_with_the_web/HTML_basics) · [Spickzettel HTML](../Spickzettel/HTML.md)

---

## 🟢 Basis

### Aufgabe 1: Deine Startseite `index.html`

1. Erstelle in VS Code im Ordner `fanseite` eine neue Datei **`index.html`** (Rechtsklick im Explorer → *Neue Datei*).
2. Erzeuge mit `!` + Tab das Grundgerüst. Ändere `lang="en"` in `lang="de"`.
3. Schreibe als `<title>` den Namen deiner Fanseite, z. B. `Die ultimative Rocket-League-Fanseite`.
4. Fülle den `<body>` mit:
   - einer Hauptüberschrift `<h1>`,
   - einem Absatz `<p>`, in dem du erklärst, worum es in dem Spiel geht (3–4 Sätze),
   - einer Zwischenüberschrift `<h2>Warum ich das Spiel mag</h2>`,
   - einer **Liste** `<ul>` mit mindestens 4 Gründen,
   - einer Zwischenüberschrift `<h2>Fakten</h2>` und einer **nummerierten Liste** `<ol>` (z. B. Erscheinungsjahr, Entwickler, Plattformen, Genre).
5. Rufe die Seite im Browser auf: **`http://localhost/fanseite/`**
   (Wenn eine Datei `index.html` heißt, wird sie automatisch angezeigt – deshalb brauchst du den Dateinamen nicht.)

### Aufgabe 2: Ein Bild einbauen

1. Suche ein Bild zu deinem Spiel (z. B. Logo oder Screenshot) und speichere es im Ordner `fanseite\bilder`. Gib ihm einen einfachen Namen wie `logo.png` oder `screenshot.jpg`.
2. Baue es unter der `<h1>` ein:

   ```html
   <img src="bilder/logo.png" alt="Logo von Rocket League" width="400">
   ```

3. Schreib unter das Bild einen kleinen Absatz mit der **Quelle** des Bildes, z. B. `<p><small>Bildquelle: www.beispiel.de</small></p>`.
4. Teste: Was passiert, wenn du den Dateinamen falsch schreibst? Was zeigt der Browser dann an? (Genau dafür gibt es das `alt`-Attribut.)
	
	Wenn das Bild nicht geladen werden kann wird der alt Text angezeigt der das Bild beschreiben soll, außerdem ist dieser nützlich für Blinde oder sehbehinderte da diese ein Tool haben welches genau solche Attribute vor liest

### Aufgabe 3: Eine zweite Seite mit Tabelle `top-spiele.html`

1. Lege die Datei **`top-spiele.html`** an (wieder mit `!` + Tab).
2. Erstelle eine Tabelle deiner **Top 5 Spiele** (oder Top 5 Charaktere, Karten, Waffen …):

   ```html
   <table border="1">
       <tr>
           <th>Platz</th>
           <th>Spiel</th>
           <th>Genre</th>
           <th>Meine Bewertung</th>
       </tr>
       <tr>
           <td>1</td>
           <td>Rocket League</td>
           <td>Sport</td>
           <td>10/10</td>
       </tr>
       <!-- hier kommen die weiteren Zeilen -->
   </table>
   ```

3. Fülle alle 5 Zeilen aus.

### Aufgabe 4: Die Seiten verlinken

1. Füge **oben** auf **beiden** Seiten ein kleines Menü ein:

   ```html
   <nav>
       <a href="index.html">Start</a> |
       <a href="top-spiele.html">Top 5</a>
   </nav>
   ```

2. Füge auf der Startseite einen Link zu einer **externen** Seite hinzu, z. B. zur offiziellen Website des Spiels.
3. Teste alle Links!

✅ **Geschafft, wenn:** Du zwei Seiten hast, die sich gegenseitig verlinken, mit Überschriften, Listen, einem Bild und einer Tabelle.

---

## 🟡 Aufbau I

### Aufgabe 5: Semantisches HTML

Profis benutzen nicht überall `<div>`, sondern Tags, die sagen, **was** ein Bereich ist. Das hilft Suchmaschinen und Menschen mit Screenreadern (Vorleseprogrammen für Blinde).

Baue beide Seiten so um:

```html
<body>
    <header>
        <h1>…</h1>
        <nav>…</nav>
    </header>

    <main>
        <section>
            <h2>…</h2>
            …
        </section>
        <section>
            …
        </section>
    </main>

    <footer>
        <p>&copy; 2026 DEIN NAME – Praktikumsprojekt</p>
    </footer>
</body>
```

```mermaid
block-beta
    columns 1
    header["header (Kopf: Titel + nav)"]
    main["main (Hauptinhalt: mehrere section)"]
    footer["footer (Fuß: Copyright, Kontakt)"]
```

### Aufgabe 6: Lass deinen Code prüfen

1. Öffne den **W3C Validator**: <https://validator.w3.org/#validate_by_input>
2. Kopiere den kompletten Code deiner `index.html` hinein und klicke auf *Check*.
3. Behebe alle **Errors**. (Warnungen darfst du dir anschauen, musst sie aber nicht alle beheben.)

### Aufgabe 7: Mehr Inhalt

- Füge eine dritte Seite **`charaktere.html`** hinzu (oder Maps, Items, Level …). Nutze für jeden Charakter einen eigenen `<section>`-Block mit Überschrift, Bild und Beschreibung.
- Ergänze das Menü auf **allen** Seiten.
- Mach aus den Bildern **Links**: Ein Klick auf ein kleines Bild öffnet das große Bild.
  *Tipp:* Ein `<img>` kann **innerhalb** eines `<a>` stehen.

---

## 🔴 Aufbau II ⭐

### Aufgabe 8: Ein Formular (Vorbereitung für das Gästebuch)

Lege eine Seite **`kontakt.html`** an und baue ein Formular mit:

- einem Textfeld für den **Namen** (Pflichtfeld),
- einem Feld für eine **E-Mail-Adresse** (der Browser soll prüfen, ob es wie eine E-Mail aussieht),
- einem **Auswahlfeld** (Dropdown) „Wie bist du auf die Seite gekommen?“ mit 3 Antworten,
- einem großen Textfeld für die **Nachricht**,
- einem **Absenden**-Button.

Jedes Feld soll ein `<label>` haben, das man anklicken kann. Was passiert, wenn du auf „Absenden“ klickst? (Noch passiert nichts Sinnvolles – das ändern wir an Tag 4!)

*Tipps:* `<form>`, `<label for="…">`, `<input type="…" required>`, `<select>`, `<option>`, `<textarea>`, `<button>`. Schau bei [SELFHTML: Formulare](https://wiki.selfhtml.org/wiki/HTML/Tutorials/Formulare) nach.

### Aufgabe 9: Ein Video einbetten

Bette einen Trailer zu deinem Spiel ein (z. B. von YouTube: *Teilen* → *Einbetten*). Was ist ein `<iframe>`? Recherchiere kurz, warum man bei eingebetteten Videos an den **Datenschutz** denken sollte.
	-> Bei einem Video/Film von zb. YouTube können daten von YouTube gesammelt werden, und darauf muss man als Website Betreiber hinweisen

### Aufgabe 10: Barrierefreiheit testen

- Navigiere **nur mit der Tastatur** über deine Seite (`Tab`, `Umschalt + Tab`, `Enter`). Kommst du überall hin?
	-> Ja
- Öffne die DevTools (`F12`) → Reiter **„Lighthouse“** (Chrome/Edge) → Kategorie *Barrierefreiheit* (*Accessibility*) → Analyse starten. Welche Punktzahl bekommst du? Behebe mindestens einen Hinweis.
	-> Ich hab über so ungefähr 90-99.

---

## 🔎 Recherche

- **R1.9** Darf man einfach Bilder aus dem Internet auf seine eigene Website stellen? Recherchiere die Begriffe **Urheberrecht** und **Creative Commons**. Was ist der Unterschied zwischen einer privaten Übungsseite auf deinem PC und einer öffentlichen Website?
	
	-> Wenn man ein Bild auf seiner Seite haben will muss man das Urheber recht von diesem klären, und eine Vereinfachung abmachen in welchem Ramen das Bild verwendet werden darf. Auf einer Privaten Website in einer Entwicklerumgebung ist dies nicht Problematisch da die Seite nicht Öffentlich erreichbar ist.
	
- **R1.10** Wofür ist das `alt`-Attribut bei Bildern wichtig? Nenne **zwei** Gründe.
	
	-> Sollte das Bild nicht geladen werden können, wird der alt text angezeigt, damit mit es eine kleine Beschreibung zu einer leeren stelle auf der Seite gibt, sowie bestimmte E-Reader und Screen Reader für blinde oder Sehbehinderte Menschen.
	 
- **R1.11** Was bedeuten die Abkürzungen **HTML** und **W3C**? Welche HTML-Version ist aktuell?
	-> HTML Bedeutet HyperText Markup Language 

---

## 🏁 Tagesabschluss

1. Fülle dein **Lerntagebuch** für Tag 1 aus.
2. XAMPP sauber beenden (Stop → Beenden).
3. Zeig deiner Betreuerin oder deinem Betreuer deine Seite.
