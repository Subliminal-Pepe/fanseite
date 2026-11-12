# Tag 2 · Teil 2: Layout mit Flexbox & fürs Handy 📱

⏱️ **Dauer:** ca. 3 Stunden

## Worum geht's?

Bisher stehen alle Elemente brav **untereinander**. Für richtige Layouts – Menü nebeneinander, Karten in Reihen, Spalten – brauchst du **Flexbox**. Und weil heute mehr als die Hälfte aller Webseitenaufrufe vom **Smartphone** kommt, sorgst du dafür, dass deine Seite auch dort gut aussieht (*responsive Design*).

## Flexbox in 2 Minuten

Flexbox ordnet die **Kinder** eines Containers an. Du schaltest es am **Eltern-Element** ein:

```css
.container {
    display: flex;          /* Kinder nebeneinander */
    gap: 20px;              /* Abstand zwischen den Kindern */
    flex-wrap: wrap;        /* umbrechen, wenn kein Platz mehr ist */
    justify-content: center;  /* Ausrichtung waagerecht */
    align-items: center;      /* Ausrichtung senkrecht */
}
```

```mermaid
flowchart LR
    subgraph C["div.container  (display: flex)"]
        direction LR
        A["Kind 1"] ~~~ B["Kind 2"] ~~~ D["Kind 3"]
    end
```

| `justify-content:` | Wirkung |
|---|---|
| `flex-start` | alles links |
| `center` | alles mittig |
| `flex-end` | alles rechts |
| `space-between` | erstes ganz links, letztes ganz rechts, Rest verteilt |
| `space-around` | gleichmäßig verteilt mit Rand |

📚 **Nachschlagen:** [CSS-Tricks: A Complete Guide to Flexbox](https://css-tricks.com/snippets/css/a-guide-to-flexbox/) (Englisch, aber super Bilder) · [SELFHTML: Flexbox](https://wiki.selfhtml.org/wiki/CSS/Tutorials/Flexbox)

## Responsive Design in 2 Minuten

Mit **Media Queries** gibst du CSS-Regeln an, die **nur bei bestimmten Bildschirmbreiten** gelten:

```css
/* gilt immer */
.karte {
    width: 30%;
}

/* gilt nur, wenn das Fenster höchstens 600px breit ist (Handy) */
@media (max-width: 600px) {
    .karte {
        width: 100%;
    }
}
```

> ⚠️ Damit das auf echten Handys funktioniert, muss diese Zeile im `<head>` stehen (Emmet hat sie dir schon eingefügt):
> `<meta name="viewport" content="width=device-width, initial-scale=1.0">`

### Handy-Ansicht testen

Drück `F12` und dann **`Strg + Umschalt + M`** (oder klick auf das kleine Handy/Tablet-Symbol). Jetzt kannst du oben verschiedene Geräte auswählen, z. B. „iPhone SE“ oder „Galaxy S20“.

---

## 🟢 Basis

### Aufgabe 1: Das Menü nebeneinander

Mach den `<header>` zu einem Flex-Container, sodass der Titel **links** und das Menü **rechts** steht:

```css
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

nav {
    display: flex;
    gap: 10px;
}
```

Wenn deine `<h1>` zu groß ist, verkleinere sie im Header etwas.

### Aufgabe 2: Karten in einer Reihe

1. Lege auf der Startseite (oder auf `charaktere.html`) einen Container mit **mindestens 3 Karten** an:

   ```html
   <div class="karten-reihe">
       <article class="karte">
           <img src="bilder/held1.png" alt="…">
           <h3>Name</h3>
           <p>Kurze Beschreibung</p>
       </article>
       <article class="karte">…</article>
       <article class="karte">…</article>
   </div>
   ```

2. Mach `.karten-reihe` zum Flex-Container mit `flex-wrap: wrap` und `gap`.
3. Gib jeder Karte `flex: 1 1 250px;` – das heißt: „Wachse mit, schrumpfe mit, aber sei am liebsten 250px breit“. Ändere die Fenstergröße und beobachte, wie die Karten umbrechen.

### Aufgabe 3: Handy-tauglich machen

1. Öffne die Handy-Ansicht in den DevTools (`Strg + Umschalt + M`).
2. Prüfe alle Seiten. Typische Probleme:
   - Bilder ragen über den Rand → `img { max-width: 100%; }`
   - Tabelle ist zu breit → Schrift kleiner machen oder den Container scrollbar machen: `overflow-x: auto;`
   - Menü passt nicht → Menüpunkte untereinander
3. Schreibe eine Media Query für Bildschirme **bis 600px**, in der du:
   - die Schriftgröße der `<h1>` verkleinerst,
   - das Menü untereinander anordnest (`flex-direction: column;`).

✅ **Geschafft, wenn:** Das Menü am PC neben dem Titel steht, die Karten nebeneinander stehen und alles in der Handy-Ansicht lesbar ist – ohne waagerechtes Scrollen.

---

## 🟡 Aufbau I

### Aufgabe 4: Flexbox trainieren

**Flexbox Froggy** (<https://flexboxfroggy.com/#de>) sieht verspielt aus, wird aber auch in Ausbildung und Studium gern zum Üben genutzt: 24 Level, in denen du jede Flexbox-Eigenschaft einmal brauchst. Arbeite es zügig durch und notiere im Lerntagebuch, welche Eigenschaften neu für dich waren.

### Aufgabe 5: Selektoren-Training

Spiele **CSS Diner**: <https://flukeout.github.io/>
Hier lernst du fortgeschrittene Selektoren. Wie weit kommst du von 32 Leveln?

### Aufgabe 6: Ein Hero-Bereich

Viele Websites haben oben einen großen „Hero“-Bereich mit einem Hintergrundbild und einem Text darauf. Baue so einen Bereich auf deiner Startseite:

```css
.hero {
    background-image: url("bilder/hintergrund.jpg");
    background-size: cover;
    background-position: center;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}
```

Sorge dafür, dass der Text auf dem Bild gut lesbar ist (Tipp: halbdurchsichtiger Hintergrund mit `rgba(…)` oder `text-shadow`).

---

## 🔴 Aufbau II

### Aufgabe 7: CSS Grid

Neben Flexbox gibt es **CSS Grid** für zweidimensionale Layouts (Zeilen **und** Spalten). Spiele **Grid Garden** (<https://cssgridgarden.com/#de>) und baue danach die `charaktere.html` so um, dass die Karten in einem Grid stehen:

- PC: 3 Spalten
- Tablet (bis 900px): 2 Spalten
- Handy (bis 600px): 1 Spalte

*Tipp:* `display: grid; grid-template-columns: repeat(3, 1fr);`

### Aufgabe 8: Burger-Menü (nur CSS)

Auf dem Handy soll das Menü hinter einem ☰-Symbol versteckt sein und erst beim Antippen aufklappen. Es gibt einen Trick, der **ohne JavaScript** funktioniert: mit einer versteckten Checkbox und dem Selektor `:checked`. Recherchiere „CSS only hamburger menu“ und baue es nach. (Morgen könntest du es auch mit JavaScript bauen!)

---

## 🔎 Recherche

- **R2.4** Wie viel Prozent der Website-Aufrufe in Deutschland kommen heute ungefähr von Smartphones? Suche eine Quelle mit aktuellen Zahlen (z. B. Statista, StatCounter).
	-> Tatsächlich *nur* 25% [Quelle]([Statistiken zum Thema Mobiles Internet | Statista](https://de.statista.com/themen/258/mobiles-internet/))
- **R2.5** Was sind **CSS-Frameworks** wie *Bootstrap* oder *Tailwind CSS*? Welche Vor- und Nachteile haben sie?
	-> Sie vereinfachen und versimpeln den Workflow. 
- **R2.6** Was bedeutet **„Mobile First“**?
	-> Neu ist immer besser aka heutzutage sind nun mal eben die meisten Menschen am Handy und somit müssen sich alle anpassen und dahin gehen wo die Kunden sind 

---

## 🏁 Tagesabschluss

1. Zeig deine Seite im **Handy-Modus** und im **PC-Modus**. Vielleicht kannst du sie sogar auf deinem echten Handy ansehen? *(Frag nach – das geht nur, wenn die Firewall es erlaubt. Hinweis: Wir haben die Firewall-Freigabe gestern abgelehnt. Warum klappt es also wahrscheinlich nicht?)*
2. Lerntagebuch für Tag 2 ausfüllen.
3. **Empfohlen:** Wenn noch Zeit ist, richte jetzt das [Zusatzmodul Git](../Zusatz/Git_Versionsverwaltung.md) ein – ab morgen sicherst du dann jeden Arbeitsschritt mit einem Commit.
4. XAMPP sauber beenden.
