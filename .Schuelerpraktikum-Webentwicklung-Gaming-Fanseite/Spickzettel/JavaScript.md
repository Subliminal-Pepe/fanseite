# 💪 Spickzettel JavaScript

## Variablen & Datentypen

```js
let punkte = 0;               // änderbar
const name = "Lena";          // nicht änderbar
let aktiv = true;             // Boolean
let liste = [1, 2, 3];        // Array
let frage = { text: "…", richtig: 2 };   // Objekt
```

## Rechnen & Texte

```js
punkte = punkte + 1;   // oder: punkte++   oder: punkte += 1
let text = "Du hast " + punkte + " Punkte";
let text2 = `Du hast ${punkte} Punkte`;   // Backticks!
Number("42")           // Text → Zahl
Math.random()          // Zufall 0 … 0.999
Math.floor(3.7)        // abrunden → 3
```

## Bedingungen

```js
if (punkte > 10) {
    …
} else if (punkte > 5) {
    …
} else {
    …
}
```

`===` gleich · `!==` ungleich · `&&` und · `||` oder · `!` nicht

## Schleifen

```js
for (let i = 0; i < 5; i++) { … }
for (const item of liste) { … }
```

## Arrays

```js
liste[0]           // erstes Element
liste.length       // Anzahl
liste.push(4)      // hinten anhängen
liste.includes(2)  // enthalten? true/false
```

## Funktionen

```js
function addiere(a, b) {
    return a + b;
}
addiere(2, 3);   // 5
```

## DOM – die Seite verändern

```js
const el = document.getElementById("meine-id");
el.textContent = "Neuer Text";
el.innerHTML = "<strong>HTML</strong>";   // Vorsicht bei Benutzereingaben!
el.hidden = true;                          // verstecken
el.classList.add("aktiv");
el.classList.remove("aktiv");
el.classList.toggle("dunkel");
el.style.color = "red";

const eingabe = document.getElementById("feld").value;   // Wert eines Inputs (Text!)

const btn = document.createElement("button");
btn.textContent = "Klick";
document.getElementById("box").appendChild(btn);
```

## Ereignisse

```js
button.addEventListener("click", function () {
    // passiert beim Klick
});
```

Weitere Ereignisse: `"input"`, `"change"`, `"submit"`, `"keydown"`, `"mouseover"`

## Zeit

```js
setTimeout(function () { … }, 1500);          // einmal nach 1,5 s
const t = setInterval(function () { … }, 1000); // jede Sekunde
clearInterval(t);                              // stoppen
```

## Debuggen

```js
console.log("Wert:", punkte);   // F12 → Konsole
```

📚 Mehr: [SELFHTML JavaScript](https://wiki.selfhtml.org/wiki/JavaScript) · [MDN JavaScript](https://developer.mozilla.org/de/docs/Web/JavaScript)
