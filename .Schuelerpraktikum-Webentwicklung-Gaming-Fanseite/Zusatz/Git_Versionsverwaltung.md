# Zusatzmodul: Versionsverwaltung mit Git

⏱️ **Dauer:** ca. 45–60 Minuten für Basis, danach jeden Tag ca. 5 Minuten
📅 **Wann?** Am besten am Ende von Tag 2 (dann gibt es schon Code) – oder sobald du in einem Tag schneller fertig bist.

## Worum geht's?

Stell dir vor, du hast deine Seite stundenlang verbessert – und plötzlich funktioniert nichts mehr. Was hast du geändert? Wie kommst du zurück zum Stand von heute Morgen?

Genau dafür gibt es **Versionsverwaltung**. Das mit Abstand verbreitetste Werkzeug dafür heißt **Git**. In praktisch jedem Entwicklungsteam arbeitet man damit: Jede Änderung wird als **Commit** gespeichert – mit Datum, Autor und einer kurzen Beschreibung. Man kann jederzeit vergleichen, was sich geändert hat, und zu einem älteren Stand zurückspringen.

```mermaid
gitGraph
    commit id: "Tag 1: Startseite"
    commit id: "Tag 1: Tabelle + Menü"
    commit id: "Tag 2: CSS-Farbschema"
    branch dark-mode
    checkout dark-mode
    commit id: "Dark Mode ausprobiert"
    checkout main
    commit id: "Tag 2: Flexbox-Layout"
    merge dark-mode
    commit id: "Tag 3: Quiz"
```

| Begriff | Bedeutung |
|---|---|
| **Repository** (Repo) | Dein Projektordner, den Git überwacht |
| **Commit** | Ein gespeicherter Zwischenstand mit Beschreibung |
| **Staging** | Auswählen, welche Änderungen in den nächsten Commit kommen |
| **Branch** | Ein „Seitenzweig“, um etwas auszuprobieren, ohne den Hauptstand (`main`) zu gefährden |
| **Merge** | Einen Branch wieder mit dem Hauptstand zusammenführen |
| **Remote** (z. B. GitHub, GitLab) | Eine Kopie des Repos auf einem Server – zum Teilen und Sichern |

📚 **Nachschlagen:** [Git-Buch auf Deutsch (kostenlos)](https://git-scm.com/book/de/v2) · [VS Code: Source Control](https://code.visualstudio.com/docs/sourcecontrol/overview) · [Learn Git Branching (interaktiv)](https://learngitbranching.js.org/?locale=de_DE)

---

## 🟢 Basis

### Aufgabe 1: Git ohne Admin-Rechte einrichten

Auch Git gibt es als **portable Version**:

1. Öffne <https://github.com/git-for-windows/git/releases/latest> und lade unter *Assets* die Datei **`PortableGit-<Version>-64-bit.7z.exe`** herunter.
2. Starte die Datei. Es ist ein selbst entpackendes Archiv. Als Ziel gibst du **`C:\Users\DEINNAME\PortableGit`** ein (oder einen anderen Ordner, in den du schreiben darfst).
3. VS Code muss wissen, wo Git liegt: `Strg + ,` → nach **`git.path`** suchen → *In settings.json bearbeiten* → eintragen:

   ```json
   "git.path": "C:\\Users\\DEINNAME\\PortableGit\\cmd\\git.exe"
   ```

   (In JSON muss jeder Backslash doppelt geschrieben werden.)
4. VS Code neu starten. Links in der Leiste das Symbol **Quellcodeverwaltung** (drei verbundene Punkte, `Strg + Umschalt + G`) anklicken.

### Aufgabe 2: Dich vorstellen

Git möchte wissen, wer die Commits macht. Öffne **`git-bash.exe`** im PortableGit-Ordner und tippe:

```bash
git config --global user.name "Dein Vorname"
git config --global user.email "praktikum@example.com"
```

> ⚠️ Die E-Mail-Adresse wird in jedem Commit gespeichert. Für dieses Übungsprojekt reicht eine Fantasie-Adresse wie oben.

### Aufgabe 3: Das erste Repository

1. Wechsle in Git Bash in deinen Projektordner und lege das Repository an:

   ```bash
   cd /c/xampp/htdocs/fanseite
   git init -b main
   git status
   ```

2. Was zeigt `git status` an? (Alle Dateien sind *untracked* – Git kennt sie noch nicht.)
3. Lege eine Datei **`.gitignore`** an. Darin stehen Dateien, die **nicht** ins Repository sollen:

   ```text
   backup.sql
   *.log
   ```

4. Ersten Commit machen:

   ```bash
   git add .
   git commit -m "Startseite, Tabelle und CSS"
   git log
   ```

### Aufgabe 4: Arbeiten mit VS Code

1. Ändere etwas in deiner `style.css`, z. B. eine Farbe.
2. Schau in VS Code in die **Quellcodeverwaltung**: Die Datei ist mit **M** (*modified*) markiert. Klick auf die Datei – du siehst links den alten und rechts den neuen Stand (*Diff*).
3. Schreib oben eine Nachricht (z. B. „Hauptfarbe angepasst“) und klick auf **Commit** (bzw. „Stage + Commit“).

### Ab jetzt: jeden Tag committen

Mach ab jetzt **nach jeder fertigen Teilaufgabe** einen Commit. Gute Commit-Nachrichten sind kurz und sagen, **was** sich geändert hat:

| ✅ Gut | ❌ Schlecht |
|---|---|
| `Quiz: Fragen und Punktezähler` | `update` |
| `Gästebuch: Eingaben werden geprüft` | `asdf` |
| `Fix: Menü auf dem Handy untereinander` | `jetzt gehts` |

✅ **Geschafft, wenn:** `git log --oneline` mindestens 3 Commits mit sinnvollen Nachrichten zeigt.

---

## 🟡 Aufbau I

### Aufgabe 5: Zeitreise

1. Zeige alle Commits kompakt an: `git log --oneline`
2. Schau dir an, was sich in einem bestimmten Commit geändert hat: `git show <commit-id>`
3. Mach absichtlich etwas kaputt (z. B. lösche den halben Inhalt von `index.html`), **speichere** – und hol den letzten Stand zurück:

   ```bash
   git restore index.html
   ```

### Aufgabe 6: Ein Branch für ein Experiment

1. Neuen Branch anlegen und wechseln: `git switch -c experiment`
2. Probier etwas Gewagtes aus (z. B. ein komplett anderes Farbschema) und committe es.
3. Wechsle zurück: `git switch main` – deine Seite sieht wieder aus wie vorher!
4. Gefällt dir das Experiment? Dann übernimm es: `git merge experiment`. Wenn nicht: `git branch -D experiment`.

### Aufgabe 7: Learn Git Branching

Spiele die ersten Level von <https://learngitbranching.js.org/?locale=de_DE> (Bereich „Einführung“). Dort siehst du sehr anschaulich, was bei Commits, Branches und Merges passiert.

---

## 🔴 Aufbau II

### Aufgabe 8: Ein Merge-Konflikt

1. Ändere auf Branch `main` die Überschrift in `index.html` und committe.
2. Wechsle auf einen neuen Branch (der vom **vorherigen** Stand ausgeht: `git switch -c konflikt HEAD~1`), ändere **dieselbe Zeile** anders und committe.
3. Wechsle zurück auf `main` und versuche `git merge konflikt`. Was passiert?
4. Löse den Konflikt in VS Code (es bietet dir Knöpfe wie „Aktuelle Änderung annehmen“) und schließe den Merge mit einem Commit ab.

### Aufgabe 9: Nachdenken über Remote-Repositories

Viele Entwickler zeigen ihre Projekte auf **GitHub** oder **GitLab** – das ist auch eine Art Bewerbungsmappe (*Portfolio*).

> ⚠️ Lade dein Praktikumsprojekt **nicht** ohne Rücksprache hoch. Überlege vorher: Stehen persönliche Daten drin? Bilder, an denen du keine Rechte hast? Zugangsdaten (z. B. in `db.php`)?

Finde heraus: Wie verhindert man, dass Passwörter versehentlich in einem öffentlichen Repository landen? (Stichworte: `.gitignore`, Umgebungsvariablen, „Secret Scanning“)

---

## 🔎 Recherche

- **RG.1** Wer hat Git entwickelt, wann und für welches große Software-Projekt?
- **RG.2** Was ist der Unterschied zwischen **Git** und **GitHub**?
- **RG.3** Frag im Unternehmen: Welche Versionsverwaltung wird hier benutzt? Wie sieht ein typischer Ablauf aus, bis eine Code-Änderung live geht? (Stichworte: *Pull Request*, *Code Review*, *CI/CD*)
