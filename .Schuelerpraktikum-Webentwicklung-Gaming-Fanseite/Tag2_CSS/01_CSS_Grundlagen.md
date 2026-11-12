# Tag 2 · Teil 1: CSS – Deine Seite bekommt Style 🎨

⏱️ **Dauer:** ca. 3 Stunden

## Rückblick (10 Minuten)

Erkläre deiner Betreuerin oder deinem Betreuer in eigenen Worten:

- Was ist der Unterschied zwischen `C:\xampp\htdocs\fanseite\index.html` und `http://localhost/fanseite/index.html`?
- Was macht ein `<a>`-Tag, was ein `<img>`-Tag?

## Worum geht's?

Gestern hast du festgelegt, **was** auf deiner Seite steht. Heute legst du fest, **wie es aussieht**: Farben, Schriften, Abstände, Rahmen, Anordnung. Dafür gibt es **CSS** (*Cascading Style Sheets*).

## So sieht CSS aus

Eine CSS-Regel besteht aus einem **Selektor** (wen will ich gestalten?) und **Deklarationen** (wie?):

```text
  Selektor
     ↓
     h1 {
         color: darkblue;        ← Eigenschaft: Wert;
         font-size: 40px;        ← Eigenschaft: Wert;
     }
```

> ⚠️ Das **Semikolon `;`** am Ende jeder Zeile und die **geschweiften Klammern `{ }`** sind Pflicht. Ein fehlendes Zeichen – und die Regel funktioniert nicht.

### CSS mit HTML verbinden

Du schreibst CSS in eine eigene Datei **`style.css`** und bindest sie im `<head>` **jeder** HTML-Seite ein:

```html
<head>
    <meta charset="UTF-8">
    <title>…</title>
    <link rel="stylesheet" href="style.css">
</head>
```

Der große Vorteil: **Eine** CSS-Datei gestaltet **alle** Seiten. Änderst du dort eine Farbe, ändert sie sich überall.

```mermaid
flowchart LR
    css["🎨 style.css"] --> i["index.html"]
    css --> t["top-spiele.html"]
    css --> c["charaktere.html"]
    css --> k["kontakt.html"]
```

### Die drei wichtigsten Selektoren

| Selektor | Schreibweise | Trifft … | Beispiel-HTML |
|---|---|---|---|
| **Element** | `p` | alle `<p>`-Elemente | `<p>…</p>` |
| **Klasse** | `.karte` | alle Elemente mit `class="karte"` (beliebig oft) | `<div class="karte">` |
| **ID** | `#highscore` | das **eine** Element mit `id="highscore"` | `<table id="highscore">` |

Außerdem praktisch:

| Selektor | Bedeutung |
|---|---|
| `nav a` | alle `<a>`, die **innerhalb** von `<nav>` stehen |
| `a:hover` | ein Link, über dem gerade die Maus ist |
| `h1, h2` | alle `<h1>` **und** alle `<h2>` |

### Farben

| Schreibweise | Beispiel | Erklärung |
|---|---|---|
| Name | `red`, `darkblue`, `gold` | ca. 140 Farbnamen |
| Hex-Code | `#ff6600` | Rot-Grün-Blau als Hexadezimalzahl (00–ff) |
| RGB | `rgb(255, 102, 0)` | Rot, Grün, Blau jeweils 0–255 |
| RGBA | `rgba(0, 0, 0, 0.5)` | wie RGB, plus Durchsichtigkeit (0–1) |

> 💡 Tipp: In VS Code erscheint neben jeder Farbe ein kleines Kästchen. Fahr mit der Maus darüber – es öffnet sich ein **Farbwähler**!

### Das Box-Modell 📦

**Jedes** HTML-Element ist für CSS eine **Kiste**. Diese Kiste hat vier Schichten:

```text
 ┌──────────────────────────────────────────┐
 │                 margin                   │  ← Außenabstand (durchsichtig)
 │   ┌──────────────────────────────────┐   │
 │   │            border                │   │  ← Rahmen
 │   │   ┌──────────────────────────┐   │   │
 │   │   │         padding          │   │   │  ← Innenabstand
 │   │   │   ┌──────────────────┐   │   │   │
 │   │   │   │     content      │   │   │   │  ← Inhalt (Text, Bild)
 │   │   │   └──────────────────┘   │   │   │
 │   │   └──────────────────────────┘   │   │
 │   └──────────────────────────────────┘   │
 └──────────────────────────────────────────┘
```

```css
.karte {
    padding: 20px;              /* Innenabstand rundherum */
    border: 2px solid gold;     /* Rahmen: Dicke, Art, Farbe */
    margin: 10px;               /* Außenabstand rundherum */
    border-radius: 12px;        /* abgerundete Ecken */
}
```

> 🔎 **Ausprobieren:** Drück `F12`, klick oben links auf das **Pfeil-Symbol** und dann auf ein Element deiner Seite. Rechts unten siehst du sein Box-Modell als buntes Diagramm. Du kannst Werte dort sogar **live ändern** (aber Achtung: das wird nicht gespeichert!).

📚 **Nachschlagen:** [SELFHTML: CSS-Einstieg](https://wiki.selfhtml.org/wiki/CSS/Tutorials/Einstieg) · [MDN: CSS-Grundlagen](https://developer.mozilla.org/de/docs/Learn/Getting_started_with_the_web/CSS_basics) · [Spickzettel CSS](../Spickzettel/CSS.md)

---

## 🟢 Basis

### Aufgabe 1: Das Stylesheet anlegen

1. Erstelle im Ordner `fanseite` die Datei **`style.css`**.
2. Binde sie in **allen** HTML-Seiten im `<head>` ein (siehe oben).
3. Teste mit einer auffälligen Regel, ob es klappt:

   ```css
   body {
       background-color: lightyellow;
   }
   ```

   Wird der Hintergrund auf allen Seiten gelb? 👍 Dann kann's losgehen.

### Aufgabe 2: Ein Farbschema für dein Spiel

1. Überlege dir ein **Farbschema**, das zu deinem Spiel passt (z. B. Minecraft: Grün/Braun, Fortnite: Lila/Blau, Mario: Rot/Blau/Gelb). Nimm **2–3 Hauptfarben**.
   *Hilfe:* <https://coolors.co> erzeugt Farbpaletten auf Knopfdruck (Leertaste drücken!).
2. Gestalte damit:
   - `body`: Hintergrundfarbe, Textfarbe, Schriftart
   - `h1` und `h2`: eigene Farbe, Größe
   - `a`: Linkfarbe

   ```css
   body {
       font-family: "Segoe UI", Arial, sans-serif;
       background-color: #1e1e2e;
       color: #f0f0f0;
       margin: 0;
       line-height: 1.6;
   }
   ```

3. **Achtung, Lesbarkeit:** Helle Schrift auf hellem Hintergrund oder dunkle auf dunklem geht gar nicht! Prüfe deinen Kontrast hier: <https://webaim.org/resources/contrastchecker/>

### Aufgabe 3: Kopf, Inhalt und Fuß gestalten

Gestalte `header`, `main` und `footer` (falls du in Aufbau I von Tag 1 noch keine hast: jetzt einbauen!):

- Der `header` bekommt eine eigene Hintergrundfarbe und `padding`.
- `main` bekommt eine **maximale Breite** und wird **zentriert**:

  ```css
  main {
      max-width: 900px;
      margin: 0 auto;    /* oben/unten 0, links/rechts automatisch → zentriert */
      padding: 20px;
  }
  ```

- Der `footer` wird klein, zentriert und bekommt eine dezente Farbe.

### Aufgabe 4: Klassen benutzen – Info-Karten

1. Pack auf der Startseite die Abschnitte „Warum ich das Spiel mag“ und „Fakten“ jeweils in ein Element mit der Klasse `karte`:

   ```html
   <section class="karte">
       <h2>Warum ich das Spiel mag</h2>
       …
   </section>
   ```

2. Gestalte die Klasse `.karte` mit Hintergrundfarbe, `padding`, `border`, `border-radius` und `margin`.
3. Bonus: Ein Schatten macht die Karte plastisch: `box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);`

### Aufgabe 5: Die Tabelle aufhübschen

Entferne `border="1"` aus dem HTML und gestalte die Tabelle **mit CSS**:

```css
table {
    border-collapse: collapse;   /* doppelte Rahmen zusammenfassen */
    width: 100%;
}

th, td {
    border: 1px solid #555;
    padding: 8px 12px;
    text-align: left;
}

th {
    background-color: #6c3fc9;
}
```

Bonus: Jede zweite Zeile andersfarbig: `tr:nth-child(even) { … }`

✅ **Geschafft, wenn:** Alle Seiten dieselbe `style.css` nutzen und ein einheitliches, gut lesbares Farbschema haben.

---

## 🟡 Aufbau I 

### Aufgabe 6: Ein Menü mit Hover-Effekt

Mach aus den Links im `<nav>` richtige **Buttons**:

- Die `|`-Zeichen aus dem HTML entfernen.
- `nav a` bekommt `padding`, `background-color`, `border-radius`, `text-decoration: none;` (entfernt den Unterstrich).
- `nav a:hover` ändert die Farbe, wenn die Maus darüberfährt.
- Für einen weichen Übergang: `transition: background-color 0.3s;`

### Aufgabe 7: Die aktuelle Seite markieren

Gib dem Link der Seite, auf der man gerade ist, die Klasse `aktiv` (also auf `index.html` beim Start-Link, auf `top-spiele.html` beim Top-5-Link usw.) und gestalte `nav a.aktiv` anders.

### Aufgabe 8: Bilder anpassen

- Alle Bilder sollen nie breiter als ihr Container werden: `img { max-width: 100%; height: auto; }`
- Gib den Bildern abgerundete Ecken und einen Rahmen.
- Bonus: Ein Bild, das beim Hover leicht größer wird: `transform: scale(1.05);`

---

## 🔴 Aufbau II

### Aufgabe 9: CSS-Variablen

Wenn du deine Hauptfarbe an zehn Stellen benutzt, musst du sie zum Ändern an zehn Stellen anpassen. Mit **CSS-Variablen** nur an einer:

```css
:root {
    --hauptfarbe: #6c3fc9;
    --hintergrund: #1e1e2e;
}

h1 {
    color: var(--hauptfarbe);
}
```

Stelle deine komplette `style.css` auf Variablen um.

### Aufgabe 10: Heller und dunkler Modus

Moderne Seiten passen sich an die Einstellung des Betriebssystems an. Recherchiere `@media (prefers-color-scheme: dark)` und baue deine Seite so, dass sie im hellen **und** im dunklen Modus gut aussieht. (In den DevTools kannst du das testen: `Strg + Umschalt + P` → „dark“ oder „Rendering“ eintippen.)

### Aufgabe 11: Eine Animation

Lass deine Hauptüberschrift beim Laden der Seite hereinschweben oder pulsieren. Recherchiere dazu `@keyframes` und `animation`. Weniger ist mehr – ein dezenter Effekt wirkt professioneller als fünf blinkende.

---

## 🔎 Recherche

- **R2.1** Was bedeutet das **„Cascading“** in *Cascading Style Sheets*? Was passiert, wenn zwei Regeln demselben Element verschiedene Farben geben?
- **R2.2** Wie funktioniert ein **Hex-Farbcode**? Welche Farbe ist `#ff0000`, welche `#00ff00`, welche `#ffffff`, welche `#000000`? Warum sind es genau 6 Zeichen?
- **R2.3** Warum ist guter **Farbkontrast** wichtig? Wie viele Menschen haben ungefähr eine Rot-Grün-Sehschwäche?
