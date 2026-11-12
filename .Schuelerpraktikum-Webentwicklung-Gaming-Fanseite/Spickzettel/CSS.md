# 🎨 Spickzettel CSS

## Aufbau einer Regel

```css
selektor {
    eigenschaft: wert;
}
```

## Selektoren

| Selektor | Trifft |
|---|---|
| `p` | alle `<p>` |
| `.karte` | alle mit `class="karte"` |
| `#quiz` | das Element mit `id="quiz"` |
| `nav a` | alle `<a>` innerhalb von `<nav>` |
| `h1, h2` | alle `<h1>` und `<h2>` |
| `a:hover` | Link unter der Maus |
| `tr:nth-child(even)` | jede zweite Tabellenzeile |
| `nav a.aktiv` | `<a class="aktiv">` in `<nav>` |

## Text & Farben

```css
color: #f0f0f0;                 /* Textfarbe */
background-color: #1e1e2e;      /* Hintergrund */
font-family: "Segoe UI", Arial, sans-serif;
font-size: 18px;                /* oder 1.2rem */
font-weight: bold;
text-align: center;             /* left, right, center */
text-decoration: none;          /* Unterstrich weg */
line-height: 1.6;
```

## Box-Modell

```css
width: 300px;   max-width: 900px;
padding: 20px;               /* innen, alle Seiten */
padding: 10px 20px;          /* oben/unten  links/rechts */
margin: 0 auto;              /* zentrieren (bei fester/max. Breite) */
border: 2px solid gold;
border-radius: 12px;         /* runde Ecken */
box-shadow: 0 4px 12px rgba(0,0,0,0.4);
```

## Flexbox (auf dem Eltern-Element)

```css
display: flex;
flex-direction: row;          /* oder column */
justify-content: center;      /* flex-start, flex-end, space-between, space-around */
align-items: center;          /* flex-start, flex-end, stretch */
flex-wrap: wrap;
gap: 20px;
```

Auf dem Kind-Element: `flex: 1 1 250px;` (wachsen, schrumpfen, Wunschbreite)

## Grid

```css
display: grid;
grid-template-columns: repeat(3, 1fr);
gap: 20px;
```

## Responsive

```css
@media (max-width: 600px) {
    /* gilt nur auf schmalen Bildschirmen */
    nav { flex-direction: column; }
}
```

## Effekte

```css
transition: background-color 0.3s;
transform: scale(1.05);
opacity: 0.5;
cursor: pointer;
```

## Variablen

```css
:root { --hauptfarbe: #6c3fc9; }
h1 { color: var(--hauptfarbe); }
```

📚 Mehr: [SELFHTML CSS](https://wiki.selfhtml.org/wiki/CSS) · [MDN CSS-Referenz](https://developer.mozilla.org/de/docs/Web/CSS/Reference) · [Flexbox-Guide](https://css-tricks.com/snippets/css/a-guide-to-flexbox/)
