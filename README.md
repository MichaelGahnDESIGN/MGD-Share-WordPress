<div align="center">

<img src="docs/images/share-title.svg" alt="MGD Share – datensparsam teilen" width="100%">

# MGD Share

**Eine konfigurierbare Teilen-Funktion für WordPress – ohne vorab geladene Social-Media-Skripte.**

[![WordPress](https://img.shields.io/badge/WordPress-6.5%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Lizenz](https://img.shields.io/badge/Lizenz-GPL--2.0--or--later-4CAF50)](mgd-share-wordpress/LICENSE)

[Repository](https://github.com/MichaelGahnDESIGN/MGD-Share-WordPress) · [Issues](https://github.com/MichaelGahnDESIGN/MGD-Share-WordPress/issues) · [Sicherheitsrichtlinie](SECURITY.md)

</div>

---

MGD Share bringt einen Share-Button mit **Link kopieren**, System-Teilen, E-Mail und optionalen Plattform-Links in WordPress. Anders als eingebettete Social-Share-Widgets lädt das Plugin beim Seitenaufruf keine Ressourcen von WhatsApp, LinkedIn oder anderen Plattformen. Erst nach einem Klick öffnet sich das gewählte Ziel.

> **Status:** Erste Testversion. Die Datenschutz-Hinweise sind technische Orientierung für DE und EU und ersetzen keine Rechtsberatung.

## Neu in 2.5.7

- Behoben: Der Knopf Exportieren auf der Seite Konfiguration lädt jetzt die Datei. Baukasten 1.26.1.

## Neu in 2.5.6

- Neue Seite **MGD Tools > Konfiguration**: Einstellungen als Datei sichern, wieder einspielen (mit Vorschau, jede Änderung einzeln annehmen) und per Snapshot zurückgehen. Lizenzschlüssel und Zugangsdaten sind nie in der Datei.

## Neu in 2.5.5

- Ist der Lizenzserver nicht erreichbar, bleibt Pro jetzt 7 Tage an. Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü.

## Neu in 2.5.4

- MGD Tools hat ein neues Design: Das Menü ist in Gruppen aufgeteilt, die Lizenz-Seite zeigt oben "Dein Stand" und darunter, was freigeschaltet ist.
- "Pro buchen" siehst du nur noch ohne Pro. Mit Pro gibt es "Konto verwalten".

## Neu in 2.5.3

- Unter Dashboard > Aktualisierungen gibt es jetzt den Kasten "MGD Tools". Dort suchst du mit einem Klick nach neuen MGD-Versionen und trägst deine Seite im Lizenzsystem ein.

## Neu in 2.5.2

- Die Einstellungsseite sieht aus wie alle MGD-Seiten. Oben rechts stellst du Automatisch, Hell oder Dunkel ein.
- Die Farben sind Schwarz, Weiß und Rot. Eine selbst gewählte Farbe deiner Knöpfe bleibt.

## Funktionen

| Bereich | Enthalten |
| --- | --- |
| Link teilen | Kopieren in die Zwischenablage mit zugänglicher Rückmeldung |
| System-Funktion | Web Share API auf unterstützten Geräten |
| Externe Ziele | E-Mail, WhatsApp, LinkedIn, Facebook, Telegram, Pinterest, Reddit, XING, Bluesky, Threads und Drucken – erst nach Klick |
| Darstellung | 4 Formen, 4 Stile, 3 Größen, Icon und/oder Text, Markenfarben oder eigene Akzentfarbe, Effekte beim Drüberfahren |
| Position | Vor/nach dem Inhalt, schwebend am Rand, als Leiste unten am Handy oder frei über Shortcode |
| Einstellungen | Live-Vorschau, 6 Vorlagen zum Schnellstart, Reihenfolge per Ziehen |
| Dashboard | Datenschutz-Check und Erkennung bekannter Datenschutz-Plugins |
| Datenschutz | Keine Social-Media-Skripte, Cookies oder Tracking-Aufrufe durch MGD Share |

## Installation

1. Lade [**MGD Share 2.1.3**](https://github.com/MichaelGahnDESIGN/MGD-Share-WordPress/releases/download/v2.1.3/mgd-share-wordpress-2.1.3.zip) herunter oder erzeuge lokal ein Paket.
2. Öffne in WordPress **Plugins → Installieren → Plugin hochladen**.
3. Aktiviere **MGD Share**.
4. Konfiguriere unter **MGD Share → Einstellungen** Position, Funktionen und Design.

Die automatische Position kann vor oder nach dem Inhalt erfolgen. Für Block-Editor, Page Builder und Theme-Templates steht der Shortcode bereit:

```text
[mgd_share]
```

Du kannst im Shortcode einzelne Einstellungen ändern. Beispiel: bunte Pillen nur mit WhatsApp, E-Mail und Link kopieren:

```text
[mgd_share shape="pill" variant="solid" color_mode="brand" networks="whatsapp,email,copy"]
```

Mögliche Angaben: `shape` (rounded, square, pill, circle), `variant` (solid, outline, soft, ghost), `color_mode` (accent, brand, mono), `size` (s, m, l), `display` (icon-text, icon, text), `align` (left, center, right, spread), `hover` (lift, grow, glow, none), `container` (card, plain), `accent` (Farbe wie #c8161a), `label`, `show_label` (true/false) und `networks` (Liste mit Komma).

## Datenschutz-Dashboard

Unter **MGD Share → Dashboard** findest du:

- eine konkrete technische Checkliste für Datenschutzerklärung und Tracking-Parameter,
- erkannte Datenschutz-Plugins wie Complianz, Real Cookie Banner und Borlabs Cookie,
- den Hinweis, dass für die lokale Share-Leiste selbst kein Consent erforderlich ist, weil sie keine externen Ressourcen vor dem Klick lädt.

Das Plugin verändert keine Optionen anderer Datenschutz-Plugins automatisch. Solche Optionen sind installations- und rechtskontextabhängig; blindes Umschreiben könnte eine bestehende Einwilligungs-Konfiguration beschädigen. Sobald ein Anbieter eine stabile, dokumentierte API für eine passende Einstellung bereitstellt, kann ein gezielter Adapter ergänzt werden.

## Technische Datenschutzregeln

1. Auf Seiten mit MGD Share werden keine Social-Media-Skripte, Pixel oder Iframes eingebunden.
2. Der Link in die Zwischenablage bleibt im Browser und wird nicht an den Server gesendet.
3. Externe Plattformen werden nur nach einer aktiven Auswahl geöffnet.
4. Tracking- oder personenbezogene URL-Parameter gehören nicht in Share-Links ohne eigene rechtliche Prüfung.

Prüfe vor dem Livegang Datenschutzerklärung, eingesetzte Tracking-Tools und den tatsächlichen Seitenaufruf. Bei rechtlichen Zweifeln ist fachliche Beratung nötig.

## Entwicklung und Paketprüfung

```bash
find mgd-share-wordpress -name '*.php' -exec php -l {} \;
node --check mgd-share-wordpress/assets/share.js
python3 scripts/check-docs.py
python3 scripts/build-package.py
```

Das installierbare Paket wird unter `dist/mgd-share-wordpress-2.1.3.zip` erzeugt.

## Sicherheit

Bitte keine Sicherheitslücken, Zugangsdaten oder personenbezogenen Testdaten in öffentlichen Issues posten. Hinweise stehen in [SECURITY.md](SECURITY.md).

## 0.1.1 – Plugin-Verwaltung

Separate Update-Prüfung, Plugin-Links und ergänzte lokale Details. [Anleitung](docs/WORDPRESS-VERWALTUNG.md).

## 0.1.2 – Neue Plugin-Kollektion

Die bisherige Empfehlungstabelle wird zur Plugin-Kollektion mit eigenen Icons, vollständigen Beschreibungen, Suche, Kategorie-, Status- und Preisfiltern. Details öffnen sich im Dialog; Installationen bleiben ausdrücklich bestätigt und aktivieren kein Plugin automatisch. Die Übersicht funktioniert auch mit noch älteren MGD-Katalog-Verbrauchern.

![Plugin-Kollektion – lokale Vorschau mit Testdaten](docs/plugin-katalog-vorschau.png)

[Gestaltung, Datenquelle, Sicherheit und Prüfung](docs/PLUGIN-KATALOG.md). Der externe Katalog gehört zur GitHub-Ausgabe; die getrennten WordPress.org-Kandidaten bleiben unverändert.

## 0.1.3 – Updateanzeige nach der Installation

Die Übersicht vergleicht zwischengespeicherte WordPress-Updateangebote zusätzlich mit der tatsächlich installierten Version. Gleiche, ältere oder fehlende Versionsangaben zeigen keine erneute Updateaktion. Sieben Regressionstests sichern diesen Zustand und die Rechteprüfung ab.

## 0.1.4 – Eigene Motive in der Plugin-Kollektion

Sieben passende, lokal mitgelieferte Hintergrundbilder ergänzen die Plugin-Karten. Icons, Suche und Filter bleiben erhalten. [Gestaltung und Herkunft](docs/PLUGIN-KATALOG.md#kartenmotive--24102026).

## 0.1.5 – Wartungsrelease

Die GitHub-Prüfungen verwenden aktualisierte, gepinnte Abhängigkeiten. Das verbessert die Wartbarkeit der Release-Prüfung; die Share-Funktionen und die Datenflüsse für Besucherinnen und Besucher bleiben unverändert.

## 0.1.6 – Icons und Hintergründe aus dem Feed (27.10.2026)

Icons und Hintergründe der Karten unter „Weitere Plugins" kommen jetzt aus theme.michael-gahn.de. Der Server holt sie einmal und speichert sie lokal; der Browser lädt nichts extern. Ohne Bild bleibt das mitgelieferte Motiv. Versionen werden ohne führendes „v" angezeigt.

## 0.2.0 – Neuer Update-Weg und neue Liste „Weitere Plugins“ (21.11.2026)

Diese Version ist eine Brückenversion. Deine Einstellungen bleiben genau so, wie sie sind.

- **Updates:** WordPress zeigt neue Versionen jetzt über theme.michael-gahn.de an. Vor der Installation wird geprüft, ob die Datei vollständig und unverändert ist (Größe und Prüfsumme). Der alte Update-Weg über GitHub ist abgeschaltet.
- **Automatische Updates** bleiben aus, bis du sie selbst unter „Plugins“ einschaltest.
- **Neue Seite „Info und Updates“:** Unter „MGD Share“ findest du jetzt eine Seite mit Version, Update-Stand, weiteren Plugins und dem Schalter „Installation melden“. Die weiteren Plugins erscheinen als einfache Karten mit Name, Beschreibung, Version und dem Link „Mehr erfahren“. Antwortet der Server nicht, siehst du eine mitgelieferte Liste.
- **X/Twitter als Ziel entfernt.** X kann nicht mehr ausgewählt werden. War X in deinen Einstellungen aktiv, wird es beim Update entfernt. Alle anderen Ziele und das System-Teilen des Browsers bleiben, wie sie sind.
- **Installation melden:** Auf der Seite „Info und Updates“ gibt es einen Schalter. Ist er an, meldet sich das Plugin höchstens einmal am Tag bei theme.michael-gahn.de (Plugin-Name, Version, Shopsystem, Domain, zufällige Installations-ID). Du kannst ihn jederzeit abschalten.

## 0.3.0 – Mehr Design und mehr Netzwerke (21.11.2026)

Deine bisherigen Einstellungen bleiben erhalten. Die Leiste sieht nach dem Update genauso aus wie vorher, bis du etwas änderst.

- **Neue Einstellungsseite mit Live-Vorschau:** Jede Änderung siehst du sofort, auf hellem oder dunklem Hintergrund.
- **Schnellstart-Vorlagen:** Klassisch, Bunte Pillen, Icon-Kreise, Sanft, Minimal und Kräftig eckig.
- **Aussehen:** 4 Formen (abgerundet, eckig, Pille, Kreis), 4 Stile (gefüllt, Rahmen, sanft getönt, nur Icon/Text), 3 Größen, Icon und/oder Text, Effekte beim Drüberfahren, mit oder ohne Box, Ausrichtung.
- **Farben:** eine Akzentfarbe, die Markenfarben der Netzwerke oder schlicht grau. Die Schrift auf gefüllten Buttons wird automatisch gut lesbar gewählt.
- **Neue Ziele:** Facebook, Telegram, Pinterest, Reddit, XING, Bluesky, Threads und Drucken. Alle mit Logo, alle lokal im Plugin. Vor dem Klick wird nichts von außen geladen.
- **Reihenfolge:** Buttons per Ziehen oder mit den Pfeilen sortieren.
- **Neue Positionen:** vor und nach dem Inhalt gleichzeitig, schwebend am linken oder rechten Rand und als Leiste unten am Handy.
- **Link kopieren:** Der Button zeigt kurz „Kopiert!“ mit Häkchen.
- **Shortcode mit eigenen Werten**, zum Beispiel `[mgd_share shape="pill" networks="whatsapp,copy"]`.


## 2.1.3 – MGD Tools: an- und abschalten (26.11.2026)

Unter **MGD Tools** siehst du alle MGD-Plugins. Dort kannst du jedes Plugin mit einem Klick **aktivieren oder deaktivieren**. Die Lizenz wird je Plugin angezeigt. Deine Einstellungen bleiben beim Update erhalten.

## 2.1.1 – Gemeinsame Verwaltung unter MGD Tools (24.11.2026)

Share hängt jetzt unter dem Menü „MGD Tools“. Eigenes Menü weg, neue Icons, Baukasten 1.15.0. Deine Einstellungen bleiben.

## 0.3.1 – Neue Ansicht „Weitere Plugins“ (22.11.2026)

- Die Liste „Weitere Plugins“ unter **MGD Share → Info und Updates** sieht jetzt aus wie die alte Plugin-Kollektion: Bilder, Kategorien, Suche, Filter und ein Fenster mit Details.
- Mit dem Knopf **Installieren** kannst Du ein anderes MGD-Plugin direkt installieren. Es wird nur installiert, nicht eingeschaltet.
- Die alte Seite „MGD Plugin-Kollektion“ ist komplett entfernt.

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Plugin steht unter der [GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Den vollständigen Text enthält die Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzvertrag und Dienste (Entwurf)

Lizenz: GPL-2.0-or-later, siehe `LICENSE`. Hinweise zu Marke, Namensnennung und dem offiziellen Update-Service: `MGD-HINWEISE.md`. Updates und Support gibt es optional über ein Konto auf https://theme.michael-gahn.de (Bedingungen: /nutzungsbedingungen, ab Veröffentlichung). Ohne Konto läuft das Produkt weiter.

_Entwurf, anwaltlich zu prüfen._
