# Tag 1 · Teil 2: Visual Studio Code einrichten 💻

⏱️ **Dauer:** ca. 30 Minuten

## Worum geht's?

Code kann man im Prinzip mit jedem Texteditor schreiben – sogar mit dem Windows-Editor. Ein richtiger **Code-Editor** hilft dir aber enorm: Er färbt den Code bunt ein (*Syntax-Highlighting*), schlägt dir Befehle vor und zeigt Fehler an. Wir nutzen **Visual Studio Code** (kurz **VS Code**), einen der beliebtesten Editoren der Welt. Er ist kostenlos.

---

## 🟢 Basis

### Schritt 1: Herunterladen – die „User“-Version

1. Öffne **<https://code.visualstudio.com/download>**.
2. Unter **Windows** gibt es mehrere Varianten. Wähle **„User Installer“** → **x64**.
   - Der *User Installer* installiert VS Code nur für **deinen** Benutzer – dafür braucht man **keine Admin-Rechte**. 👍
   - Der *System Installer* bräuchte Admin-Rechte – den nicht nehmen.

> 💡 **Plan B:** Klappt der User Installer nicht, lade unter Windows die **„.zip“**-Variante (x64) herunter, entpacke sie z. B. nach `C:\Users\DEINNAME\vscode` und starte `Code.exe`.

### Schritt 2: Installieren

1. Starte die heruntergeladene Datei.
2. Lizenz akzeptieren → Weiter.
3. Bei **„Zusätzliche Aufgaben auswählen“** setzt du diese Haken:
   - ☑️ *Aktion „Mit Code öffnen“ dem Dateikontextmenü von Windows-Explorer hinzufügen*
   - ☑️ *Aktion „Mit Code öffnen“ dem Verzeichniskontextmenü von Windows-Explorer hinzufügen*
   - ☑️ *Zu PATH hinzufügen*
4. Installieren → Fertigstellen.

### Schritt 3: Erweiterungen installieren

Erweiterungen (*Extensions*) geben VS Code Zusatzfunktionen. Klick links in der Leiste auf das Symbol mit den **vier Quadraten** (oder `Strg + Umschalt + X`) und suche nach:

| Erweiterung | Wofür? | Pflicht? |
|---|---|---|
| **German Language Pack for Visual Studio Code** (von Microsoft) | VS Code auf Deutsch. Nach der Installation VS Code neu starten. | Wenn du magst |
| **Markdown Preview Mermaid Support** (von Matt Bierner) | Zeigt die Diagramme in diesen Anleitungen an | ✅ Ja |
| **PHP Intelephense** (von Ben Mewburn) | Hilft beim PHP-Schreiben (ab Tag 4) | ✅ Ja |
| **Auto Rename Tag** (von Jun Han) | Ändert man `<h1>`, wird `</h1>` automatisch mit geändert | Empfohlen |

> ⚠️ Installiere nur Erweiterungen, die viele Downloads haben und von bekannten Herausgebern stammen. Erweiterungen können – wie jedes Programm – auch Schadsoftware enthalten.

### Schritt 4: Deinen Projektordner öffnen

1. In VS Code: **Datei → Ordner öffnen …**
2. Wähle `C:\xampp\htdocs\fanseite` aus.
3. Wenn gefragt wird „Vertrauen Sie den Autoren …?“ → **„Ja, ich vertraue den Autoren“** (du bist ja selbst der Autor).

Links siehst du jetzt den **Explorer** mit deinem (noch fast leeren) Ordner.

### Schritt 5: Automatisch speichern einschalten

Menü **Datei → Automatisch speichern** anklicken (Häkchen). Jetzt kannst du nicht mehr vergessen zu speichern.

### Schritt 6: Die Anleitungen schön anzeigen

Öffne diese Markdown-Dateien in VS Code (z. B. per Drag & Drop) und drücke **`Strg + Umschalt + V`** → du siehst eine schöne Vorschau mit Tabellen und Diagrammen. Mit **`Strg + K`**, dann **`V`** öffnest du die Vorschau **neben** dem Text.

### Die wichtigsten Tastenkürzel ⌨️

| Kürzel | Was passiert? |
|---|---|
| `Strg + S` | Speichern |
| `Strg + Z` / `Strg + Y` | Rückgängig / Wiederholen |
| `Strg + C` / `Strg + V` | Kopieren / Einfügen |
| `Strg + F` | Suchen |
| `Strg + #` | Zeile auskommentieren (deutsche Tastatur) |
| `Alt + ↑` / `Alt + ↓` | Zeile nach oben / unten verschieben |
| `Umschalt + Alt + ↓` | Zeile kopieren (nach unten) |
| `Umschalt + Alt + F` | Code automatisch schön einrücken (formatieren) |
| `Strg + Umschalt + P` | Befehlspalette – hier findest du *alles* |
| `Strg + Ö` | Terminal ein-/ausblenden |

✅ **Geschafft, wenn:** VS Code läuft, der Ordner `fanseite` geöffnet ist und die Diagramme in der Vorschau dieser Datei sichtbar sind.

---

## 🟡 Aufbau I: Mach VS Code zu deinem Editor

1. Ändere das **Farbschema**: `Strg + K`, dann `Strg + T`. Probiere ein paar Themes aus. Hell oder dunkel?
2. Öffne die Einstellungen (`Strg + ,`) und suche nach **„Font Size“**. Stelle eine Schriftgröße ein, mit der du gut lesen kannst.
3. Schalte in den Einstellungen **„Word Wrap“** (Zeilenumbruch) auf `on`.

## 🔴 Aufbau II: Das Terminal

1. Öffne das Terminal in VS Code mit `Strg + Ö`. Hier kannst du Befehle eintippen – so wie Server-Administratoren es den ganzen Tag tun.
2. Probiere diese Befehle aus und notiere im Lerntagebuch, was sie tun:

   ```powershell
   pwd
   ls
   cd ..
   cd fanseite
   mkdir test
   ```

3. Lösche den Ordner `test` wieder – **nur mit einem Befehl im Terminal**. Finde selbst heraus, wie der Befehl heißt.

---

## 🔎 Recherche

- **R1.4** Welche Firma entwickelt VS Code? Was bedeutet es, dass VS Code auf einem **Open-Source**-Projekt basiert? Wie heißt dieses Projekt?
	
	Das ist eine Tolle frage und ich entschuldige mich jetzt schon für meine Ausdrucksweise.
	VSCode wird von den mega ~~Arschlöchern~~ netten Menschen bei Micrslob *entwickelt* Jokes on you es wird mittlerweile nur noch gevipe coded das finde ich für Fehler Analyse nicht schlimm aber das gefällt mir jetzt auch nicht so doll. jedenfalls basiert es auf dem Opensource Project [Code - OSS]([GitHub - code-oss-dev/code: Code OSS DEV · GitHub](https://github.com/code-oss-dev/code)) aber VSCode ist auch opensource 
	
- **R1.5** Finde zwei **andere** Code-Editoren oder Entwicklungsumgebungen (IDEs), die Profis benutzen. Was ist der Unterschied zwischen einem *Editor* und einer *IDE*? Frag auch jemanden im Unternehmen, womit dort entwickelt wird – und warum.
	
	Es gibt viele code Editor fangen wir bei vim an da sind schonmal Minimum achtzig andere  code Editor basiert sowie Neovim oder lazyvim.
	Die unterschiede zwischen IDE und Editor sind dabei ziemlich gering, eine IDE (Integrteded Develpment Enviroment) ist eine  volle entwicklungs umgebung mit fehler findung und Debbuging tools wärent ein editor *nur* wie ein Text Editor funktioniert was bei vim basierten Editoren aber anders ist da diese auch Erweiterungen unterstützen die die Funktionen einer vollen IDE mit bringen können.
	
