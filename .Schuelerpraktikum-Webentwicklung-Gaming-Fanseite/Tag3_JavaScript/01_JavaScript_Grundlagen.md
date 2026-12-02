# Tag 3 · Teil 1: JavaScript – Jetzt wird programmiert! 💪

⏱️ **Dauer:** ca. 3 Stunden

## Rückblick (10 Minuten)

- Was ist der Unterschied zwischen `.karte` und `#karte` in CSS?
- Wofür braucht man `display: flex`?
	-> `display flex` ist für die Bedienbarkeit am Handy wichtig, da durch dieses Attribut das ausgewählte Element die Funktion kriegt sich anzupassen.

## Worum geht's?

HTML und CSS **beschreiben** eine Seite. Mit **JavaScript (JS)** kannst du sie **verändern, während sie angezeigt wird**: auf Klicks reagieren, rechnen, Dinge ein- und ausblenden, Spiele programmieren. JavaScript ist eine **echte Programmiersprache** – und die einzige, die direkt in jedem Browser läuft.

> 💡 JavaScript hat **nichts** mit Java zu tun. Der Name war 1995 ein Marketing-Trick. Mehr dazu in der Recherche!

## Deine Spielwiese: die Browser-Konsole

Öffne irgendeine Seite, drück `F12` und wähle den Reiter **„Konsole“**. Hier kannst du JavaScript direkt eintippen und mit Enter ausführen. Probier's aus – tippe Zeile für Zeile ein:

```js
2 + 3
10 * 7
"Hallo " + "Welt"
alert("Ich kann programmieren!")
```

> ⚠️ Chrome/Edge fragen beim ersten Einfügen von Code manchmal, ob du das wirklich willst (Schutz vor Betrügern). Tippe dann `allow pasting` ein bzw. lies die Meldung.

## Die Grundbausteine

### 1. Variablen – beschriftete Kisten 📦

```js
let spielername = "Steve";   // Text (String) – immer in Anführungszeichen
let leben = 3;               // Zahl (Number)
let istOnline = true;        // Wahrheitswert (Boolean): true oder false
const maxLeben = 5;          // const = Konstante, kann nicht mehr geändert werden

leben = leben - 1;           // Wert ändern
console.log(leben);          // gibt 2 in der Konsole aus
```

### 2. Bedingungen – Wenn … dann … sonst

```js
if (leben > 0) {
    console.log("Weiterspielen!");
} else {
    console.log("Game Over 💀");
}
```

| Vergleich | Bedeutung |
|---|---|
| `===` | ist gleich (**drei** Gleichheitszeichen!) |
| `!==` | ist ungleich |
| `>` `<` `>=` `<=` | größer, kleiner, größer gleich, kleiner gleich |
| `&&` | UND – beide Bedingungen müssen stimmen |
| `\|\|` | ODER – eine der Bedingungen muss stimmen |

> ⚠️ `=` heißt „**speichere** den Wert“, `===` heißt „**vergleiche**“. Das verwechseln selbst Profis!

### 3. Arrays – Listen 📋

```js
let inventar = ["Schwert", "Schild", "Trank"];
console.log(inventar[0]);       // "Schwert" – gezählt wird ab 0!
console.log(inventar.length);   // 3
inventar.push("Bogen");         // hinten anhängen
```

### 4. Schleifen – Wiederholen 🔁

```js
for (let i = 1; i <= 5; i++) {
    console.log("Runde " + i);
}
```

### 5. Funktionen – Befehle, die du selbst erfindest 🧩

```js
function begruesse(name) {
    return "Hallo " + name + "!";
}

console.log(begruesse("Mario"));   // "Hallo Mario!"
```

### 6. Mit der Webseite sprechen: der DOM 🌳

Der Browser macht aus deinem HTML einen **Baum** von Objekten – den **DOM**. Mit JavaScript kannst du jedes Element darin finden und verändern:

```mermaid
flowchart LR
    HTML["HTML-Datei"] -->|Browser liest| DOM["🌳 DOM<br/>(Baum im Speicher)"]
    JS["JavaScript"] -->|findet & ändert| DOM
    DOM -->|wird angezeigt| Seite["👀 Was du siehst"]
```

```html
<p id="ausgabe">Noch nichts passiert.</p>
<button id="knopf">Klick mich!</button>

<script>
    const ausgabe = document.getElementById("ausgabe");
    const knopf = document.getElementById("knopf");

    knopf.addEventListener("click", function () {
        ausgabe.textContent = "Du hast geklickt! 🎉";
    });
</script>
```

So läuft das ab:

```mermaid
sequenceDiagram
    actor Du
    participant Button
    participant JS as JavaScript-Funktion
    participant P as Absatz (p#ausgabe)
    Du->>Button: klickt
    Button->>JS: Ereignis "click"!
    JS->>P: textContent = "Du hast geklickt!"
    P-->>Du: neuer Text erscheint
```

📚 **Nachschlagen:** [SELFHTML: JavaScript-Einstieg](https://wiki.selfhtml.org/wiki/JavaScript/Tutorials/Einstieg) · [MDN: JavaScript-Grundlagen](https://developer.mozilla.org/de/docs/Learn/Getting_started_with_the_web/JavaScript_basics) · [Spickzettel JavaScript](../Spickzettel/JavaScript.md)

---

## 🟢 Basis

### Aufgabe 1: Konsolen-Training

Löse diese Aufgaben in der Browser-Konsole. Schreib die Lösungen (den Code) ins Lerntagebuch.

1. Lege eine Variable `alter` mit deinem Alter an. Berechne, wie alt du in 10 Jahren bist.
	Das terminal sagt in 10 Jahren bin ich 27:
2. Lege eine Variable `punkte` an. Schreib ein `if`, das „Neuer Rekord!“ ausgibt, wenn `punkte` größer als 100 ist, und sonst „Weiter üben!“. Teste mit verschiedenen Werten.
3. Lege ein Array mit 5 Spielen an. Gib das **dritte** Spiel aus. Wie viele Spiele sind im Array?
4. Schreibe eine `for`-Schleife, die von 10 bis 1 rückwärts zählt und am Ende „Start! 🚀“ ausgibt.
5. Schreibe eine Funktion `verdopple(zahl)`, die eine Zahl verdoppelt zurückgibt.

### Aufgabe 2: JavaScript in deine Seite einbauen

1. Erstelle im Ordner `fanseite` die Datei **`script.js`**.
2. Binde sie auf der Startseite **ganz unten im `<body>`**, direkt vor `</body>`, ein:

   ```html
       <script src="script.js"></script>
   </body>
   ```

   *(Warum ganz unten? Weil das HTML schon geladen sein muss, bevor JavaScript es finden kann.)*
3. Schreib in `script.js`: `console.log("script.js ist geladen!");` und prüfe in der Konsole, ob die Meldung erscheint.

### Aufgabe 3: Der Zufalls-Fakt-Button 🎲

Auf deiner Startseite soll ein Button bei jedem Klick einen **zufälligen Fakt** über dein Spiel anzeigen.

1. HTML (auf der Startseite):

   ```html
   <section class="karte">
       <h2>Wusstest du schon?</h2>
       <p id="fakt">Klick auf den Button!</p>
       <button id="fakt-button">Neuer Fakt</button>
   </section>
   ```

2. JavaScript (`script.js`) – ergänze die Stellen mit `???`:

   ```js
   const fakten = [
       "Fakt 1 über dein Spiel …",
       "Fakt 2 …",
       "Fakt 3 …",
       "Fakt 4 …",
       "Fakt 5 …"
   ];

   const faktText = document.getElementById("fakt");
   const faktButton = document.getElementById("???");

   faktButton.addEventListener("click", function () {
       // Zufallszahl von 0 bis (Anzahl Fakten - 1)
       const zufall = Math.floor(Math.random() * fakten.length);
       faktText.textContent = ???;
   });
   ```

3. Recherchiere: Was machen `Math.random()` und `Math.floor()` genau? Probiere beide in der Konsole aus.

### Aufgabe 4: Der Klick-Zähler 🖱️

Baue einen Mini-„Clicker“: Ein Button (z. B. mit einem Bild deines Spiels) zählt jeden Klick.

- Eine Variable `klicks` startet bei 0.
- Bei jedem Klick wird `klicks` um 1 erhöht und angezeigt: „Du hast 17 Mal geklickt“.
- Bei genau 10, 50 und 100 Klicks erscheint eine besondere Nachricht (z. B. „Level up! ⭐“).

✅ **Geschafft, wenn:** Der Fakt-Button und der Klick-Zähler funktionieren und in der Konsole keine roten Fehler stehen.

---

## 🟡 Aufbau I

### Aufgabe 5: Dark-Mode-Schalter 🌙

1. Lege in CSS eine Klasse `dunkel` für den `body` an, die die Farben umdreht (oder ein ganz anderes Farbschema setzt).
2. Baue einen Button „🌙 / ☀️“, der beim Klick die Klasse ein- und ausschaltet:

   ```js
   document.body.classList.toggle("dunkel");
   ```

3. Bonus: Der Button-Text wechselt zwischen „🌙 Dunkel“ und „☀️ Hell“.

### Aufgabe 6: Zahlenraten 🔢

Baue auf einer neuen Seite `raten.html` ein Zahlenratespiel:

- Der Computer denkt sich eine Zahl zwischen 1 und 100 aus.
- Der Spieler tippt eine Zahl in ein `<input type="number">` und klickt auf „Raten“.
- Das Spiel antwortet „Zu groß!“, „Zu klein!“ oder „Richtig! Du hast X Versuche gebraucht.“

*Tipp:* Den Wert eines Eingabefelds bekommst du mit `document.getElementById("eingabe").value`. Achtung: Das ist **Text**! Mit `Number(…)` machst du eine Zahl daraus.

---

## 🔴 Aufbau II

### Aufgabe 7: Burger-Menü mit JavaScript

Baue für die Handy-Ansicht ein Menü, das hinter einem ☰-Button versteckt ist und beim Klick auf- und zuklappt (`classList.toggle`). Am PC soll das Menü immer sichtbar sein.

### Aufgabe 8: Elemente selbst erzeugen

Statt die Top-5-Tabelle von Hand in HTML zu schreiben, lass sie von JavaScript erzeugen:

```js
const spiele = [
    { name: "Rocket League", genre: "Sport", bewertung: 10 },
    { name: "Minecraft", genre: "Sandbox", bewertung: 9 },
    // …
];
```

Recherchiere `document.createElement()`, `appendChild()` und die Schleife `for (const spiel of spiele)`. Bonus: Ein Button sortiert die Tabelle nach Bewertung (`spiele.sort(…)`).

---

## 🔎 Recherche

- **R3.1** Wer hat JavaScript erfunden, in welchem Jahr und **in wie vielen Tagen** wurde die erste Version geschrieben? Warum heißt es „Java“-Script?
- **R3.2** JavaScript läuft heute nicht nur im Browser. Wo noch? (Stichwort: *Node.js*)
- **R3.3** Was ist der Unterschied zwischen `let`, `const` und dem älteren `var`?
- **R3.6** Was ist **TypeScript**, und warum setzen viele Firmen es statt reinem JavaScript ein?
