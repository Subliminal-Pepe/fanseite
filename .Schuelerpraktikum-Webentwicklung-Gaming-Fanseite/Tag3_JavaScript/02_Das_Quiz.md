# Tag 3 · Teil 2: Das Fan-Quiz 🧠❓

⏱️ **Dauer:** ca. 3 Stunden

## Worum geht's?

Jetzt baust du das Herzstück deiner Fanseite: ein **Quiz** über dein Spiel. Besucher beantworten Fragen, sammeln Punkte und sehen am Ende ihr Ergebnis. An **Tag 5** speicherst du die Ergebnisse dann in einer **Highscore-Liste** in der Datenbank.

## So funktioniert das Quiz

```mermaid
flowchart TD
    Start(["Seite lädt"]) --> Zeige["zeigeFrage()<br/>Frage + Antwort-Buttons anzeigen"]
    Zeige --> Klick{{"Spieler klickt<br/>eine Antwort"}}
    Klick --> Pruefe["pruefeAntwort()"]
    Pruefe --> Richtig{"Antwort<br/>richtig?"}
    Richtig -- Ja --> Plus["punkte + 1"]
    Richtig -- Nein --> Weiter
    Plus --> Weiter["nächste Frage"]
    Weiter --> Mehr{"Noch Fragen<br/>übrig?"}
    Mehr -- Ja --> Zeige
    Mehr -- Nein --> Ende["zeigeErgebnis()<br/>Punkte anzeigen"]
    Ende --> Fertig(["Ende"])
```

## Neu: Objekte

Eine Quizfrage besteht aus mehreren Teilen: dem Fragetext, den Antworten und der richtigen Lösung. Solche zusammengehörigen Daten packt man in ein **Objekt** – mit geschweiften Klammern:

```js
const frage1 = {
    frage: "In welchem Jahr erschien Minecraft offiziell?",
    antworten: ["2009", "2011", "2014", "2016"],
    richtig: 1      // Index der richtigen Antwort → "2011" (gezählt ab 0!)
};

console.log(frage1.frage);          // der Fragetext
console.log(frage1.antworten[1]);   // "2011"
```

Und viele Fragen packst du in ein **Array von Objekten**:

```js
const fragen = [
    { frage: "…", antworten: ["…", "…", "…", "…"], richtig: 0 },
    { frage: "…", antworten: ["…", "…", "…", "…"], richtig: 2 },
];
```

---

## 🟢 Basis

### Aufgabe 1: Fragen sammeln (Recherche!) 🔎

Bevor du programmierst, brauchst du Inhalt. Recherchiere **mindestens 5 Quizfragen** zu deinem Spiel mit je **4 Antwortmöglichkeiten**, von denen genau eine richtig ist. Notiere sie im Lerntagebuch.

> 💡 Gute Quizfragen sind nicht zu leicht und nicht zu schwer. Mische einfache („Wie heißt die Hauptfigur?“) und knifflige Fragen („Welches Studio hat das Spiel entwickelt?“). Prüfe jede Antwort an **zwei Quellen**!

### Aufgabe 2: Die Quiz-Seite `quiz.html`

Lege `quiz.html` an. Übernimm Kopf, Menü und Fuß von deinen anderen Seiten (und füge den Quiz-Link in **allen** Menüs hinzu). Der Hauptteil sieht so aus:

```html
<main>
    <section class="karte" id="quiz">
        <h2 id="frage">Frage wird geladen …</h2>
        <div id="antworten"></div>
        <p>Punkte: <span id="punkte">0</span></p>
    </section>

    <section class="karte" id="ergebnis" hidden>
        <h2>Geschafft! 🎉</h2>
        <p>Du hast <strong id="endpunkte">0</strong> Punkte erreicht.</p>
        <button id="nochmal">Nochmal spielen</button>
    </section>
</main>

<script src="quiz.js"></script>
```

Das Attribut `hidden` versteckt den Ergebnis-Bereich, bis das Quiz vorbei ist.

### Aufgabe 3: Die Quiz-Logik `quiz.js`

Erstelle `quiz.js`. Hier ist ein Gerüst – **ersetze alle `???`** und trage deine eigenen Fragen ein. Lies die Kommentare genau!

```js
// ===== 1. Die Fragen =====
const fragen = [
    {
        frage: "Wie heißt die Hauptfigur in Zelda?",
        antworten: ["Zelda", "Link", "Ganon", "Epona"],
        richtig: 1
    },
    // ??? Füge hier mindestens 4 weitere Fragen ein
];

// ===== 2. Variablen für den Spielstand =====
let aktuelleFrage = 0;   // Index der Frage, die gerade angezeigt wird
let punkte = 0;

// ===== 3. Die HTML-Elemente holen =====
const frageText = document.getElementById("frage");
const antwortBox = document.getElementById("antworten");
const punkteAnzeige = document.getElementById("punkte");
const ergebnisBox = document.getElementById("ergebnis");
const quizBox = document.getElementById("quiz");

// ===== 4. Eine Frage anzeigen =====
function zeigeFrage() {
    const f = fragen[aktuelleFrage];
    frageText.textContent = "Frage " + (aktuelleFrage + 1) + " von " + fragen.length + ": " + f.frage;

    antwortBox.innerHTML = "";   // alte Buttons löschen

    // Für jede Antwort einen Button bauen
    for (let i = 0; i < f.antworten.length; i++) {
        const button = document.createElement("button");
        button.textContent = f.antworten[i];
        button.addEventListener("click", function () {
            pruefeAntwort(i);
        });
        antwortBox.appendChild(button);
    }
}

// ===== 5. Eine Antwort prüfen =====
function pruefeAntwort(gewaehlt) {
    if (gewaehlt === fragen[aktuelleFrage].richtig) {
        punkte = ???;           // einen Punkt dazu
    }
    punkteAnzeige.textContent = punkte;

    aktuelleFrage = aktuelleFrage + 1;

    if (aktuelleFrage < ???) {   // gibt es noch Fragen?
        zeigeFrage();
    } else {
        zeigeErgebnis();
    }
}

// ===== 6. Das Ergebnis zeigen =====
function zeigeErgebnis() {
    quizBox.hidden = true;
    ergebnisBox.hidden = ???;    // Ergebnis sichtbar machen
    document.getElementById("endpunkte").textContent = punkte;
}

// ===== 7. Los geht's! =====
zeigeFrage();
```

### Aufgabe 4: Nochmal spielen

Der Button „Nochmal spielen“ soll das Quiz von vorn starten. Überlege: Welche **Variablen** musst du zurücksetzen? Welche **Bereiche** ein- und ausblenden? Welche **Funktion** aufrufen?

```js
document.getElementById("nochmal").addEventListener("click", function () {
    // ??? dein Code
});
```

### Aufgabe 5: Gestalten

Mach die Antwort-Buttons hübsch: groß, gut klickbar, mit Hover-Effekt, in einem Flexbox- oder Grid-Layout (2 × 2 sieht gut aus).

✅ **Geschafft, wenn:** Man das Quiz komplett durchspielen kann, am Ende die Punkte sieht und nochmal spielen kann.

---

## 🟡 Aufbau I

### Aufgabe 6: Richtig oder falsch? Zeig es!

Nach einem Klick soll der Spieler sehen, ob die Antwort richtig war:

- Der gewählte Button wird **grün** (richtig) oder **rot** (falsch).
- Bei einer falschen Antwort wird zusätzlich die **richtige** Antwort grün markiert.
- Erst nach **1,5 Sekunden** kommt die nächste Frage.

*Tipps:* Lege in CSS die Klassen `.richtig` und `.falsch` an. Eine Verzögerung baust du so:

```js
setTimeout(function () {
    // passiert nach 1500 Millisekunden
}, 1500);
```

⚠️ Pass auf, dass man in der Wartezeit nicht noch mehr Buttons anklicken kann (Tipp: `button.disabled = true`).

### Aufgabe 7: Bewertung am Ende

Je nach Punktzahl soll am Ende ein anderer Text erscheinen, z. B.:

| Punkte | Text |
|---|---|
| alle richtig | „Legende! 🏆 Du bist ein echter Profi!“ |
| mindestens die Hälfte | „Gut gemacht! 👍“ |
| weniger als die Hälfte | „Da geht noch was – spiel nochmal! 💪“ |

### Aufgabe 8: Fortschrittsbalken

Recherchiere das HTML-Element `<progress>` und zeige damit an, wie weit der Spieler im Quiz ist.

---

## 🔴 Aufbau II

### Aufgabe 9: Gegen die Zeit

Jede Frage hat nur **15 Sekunden**. Ein Countdown zählt sichtbar herunter. Ist die Zeit um, zählt die Frage als falsch.

*Tipps:* `setInterval(…, 1000)` ruft eine Funktion jede Sekunde auf, `clearInterval(…)` stoppt sie wieder. Achtung: Beim Wechsel zur nächsten Frage musst du den alten Timer stoppen, sonst laufen plötzlich mehrere gleichzeitig.

### Aufgabe 10: Zufällige Reihenfolge

Die Fragen (und vielleicht auch die Antworten) sollen bei jedem Spiel in einer anderen Reihenfolge kommen. Recherchiere den **Fisher-Yates-Shuffle**. Achtung bei gemischten Antworten: Dann stimmt dein `richtig`-Index nicht mehr! Wie löst du das?

### Aufgabe 11: Bestleistung merken

Speichere die beste Punktzahl im Browser, sodass sie auch nach dem Neuladen noch da ist. Recherchiere `localStorage.setItem()` und `localStorage.getItem()`.
Überlege: Warum ist das **keine** echte Highscore-Liste für alle Besucher? *(Die bauen wir an Tag 5!)*

---

## 🔎 Recherche

- **R3.4** Am Ende des Quiz steht die Punktzahl in einer JavaScript-Variable. Könnte ein Spieler **schummeln** und sich selbst 1000 Punkte geben? Probiere es in der Konsole aus! Was bedeutet das für eine Highscore-Liste? Merke dir die Antwort für Tag 5.
	-> Ja
- **R3.5** Was ist ein **Bug**? Woher kommt der Begriff angeblich (Stichwort: Grace Hopper, Motte)?
	-> Damals als Computer noch große Kästen waren und man Kabel physisch umgesteckt hat um etwas zu machen passiertes es manchmal das Insekten in die Maschine krabbelten weil diese warm war, und somit auch dinge kurzgeschlossen haben

---

## 🏁 Tagesabschluss

1. Lass jemanden aus dem Team dein Quiz testen und bitte um **Feedback**: Was ist unklar? Was funktioniert nicht? So arbeiten Entwicklungsteams auch – man nennt das *Usability-Test*.
2. Lerntagebuch für Tag 3 ausfüllen.
3. XAMPP sauber beenden.
