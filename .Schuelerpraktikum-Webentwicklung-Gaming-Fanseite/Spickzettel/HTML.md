# 📝 Spickzettel HTML

## Grundgerüst (in VS Code: `!` + Tab)

```html
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seitentitel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>…</header>
    <main>…</main>
    <footer>…</footer>
    <script src="script.js"></script>
</body>
</html>
```

## Text

| Code | Ergebnis |
|---|---|
| `<h1>…</h1>` bis `<h6>…</h6>` | Überschriften |
| `<p>…</p>` | Absatz |
| `<strong>…</strong>` | **wichtig/fett** |
| `<em>…</em>` | *betont/kursiv* |
| `<br>` | Zeilenumbruch |
| `<small>…</small>` | Kleingedrucktes |
| `<!-- … -->` | Kommentar |
| `&copy;` `&lt;` `&gt;` `&amp;` | © < > & |

## Links & Bilder

```html
<a href="seite2.html">Interner Link</a>
<a href="https://example.com" target="_blank">Externer Link (neuer Tab)</a>
<img src="bilder/foto.jpg" alt="Beschreibung des Bildes" width="300">
```

## Listen

```html
<ul>                <!-- Punkte -->
    <li>Eins</li>
    <li>Zwei</li>
</ul>
<ol>                <!-- Nummern -->
    <li>Erstens</li>
</ol>
```

## Tabelle

```html
<table>
    <tr>
        <th>Kopf 1</th><th>Kopf 2</th>
    </tr>
    <tr>
        <td>Zelle</td><td>Zelle</td>
    </tr>
</table>
```

## Struktur (semantisch)

| Tag | Bedeutung |
|---|---|
| `<header>` | Kopfbereich |
| `<nav>` | Navigation/Menü |
| `<main>` | Hauptinhalt (nur einmal pro Seite) |
| `<section>` | thematischer Abschnitt |
| `<article>` | eigenständiger Inhalt (z. B. Karte, Beitrag) |
| `<footer>` | Fußbereich |
| `<div>` / `<span>` | neutraler Block / neutrales Stück im Text |

## Formulare

```html
<form action="ziel.php" method="post">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <input type="email" name="mail">
    <input type="number" name="alter" min="1" max="99">
    <input type="hidden" name="punkte" value="0">

    <select name="auswahl">
        <option value="a">Option A</option>
        <option value="b">Option B</option>
    </select>

    <textarea name="nachricht" rows="4"></textarea>
    <button type="submit">Absenden</button>
</form>
```

## Attribute, die man immer braucht

| Attribut | Wofür |
|---|---|
| `id="…"` | eindeutiger Name (für CSS `#…` und JavaScript) |
| `class="…"` | Gruppenname (für CSS `.…`), mehrfach verwendbar |
| `hidden` | versteckt das Element |

📚 Mehr: [SELFHTML HTML](https://wiki.selfhtml.org/wiki/HTML) · [MDN HTML-Elemente](https://developer.mozilla.org/de/docs/Web/HTML/Element)
