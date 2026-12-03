# MGD Infobanner für Shopware 6

Ein Plugin von Michael Gahn DESIGN. Du brauchst Shopware **6.7**.

## Was ist das?

Eine **farbige Hinweis-Zeile** für deinen Shop: ein fetter Anfang, ein Text und auf Wunsch ein Knopf.

Beispiel: **Neues System:** Da können noch Fehler passieren. Ist dir etwas aufgefallen, sag uns kurz Bescheid. `[Support]`

![So sieht das Banner aus](docs/vorschau.png)

Du kannst einstellen:

- Text und fetten Anfang
- Knopf: Beschriftung und Link (ohne Beschriftung gibt es keinen Knopf)
- Hintergrundfarbe (auch als Verlauf), Schriftfarbe und Knopf-Farben, oder eine fertige Farbvorlage
- Anordnung: mittig, links, Text links und Knopf rechts, oder untereinander
- ob Besucher das Banner schließen dürfen

## Installieren

1. Lade die Datei `MgdInfobanner-1.0.0.zip` herunter: https://github.com/MichaelGahnDESIGN/MGD-Infobanner-Shopware-6/releases
2. Öffne im Shopware-Admin **Erweiterungen → Meine Erweiterungen → Erweiterung hochladen**.
3. Wähle die ZIP-Datei aus, klicke auf **Installieren** und dann auf **Aktivieren**.
4. Leere danach den Cache (**Einstellungen → System → Caches & Indizes**).

## Weg 1: Banner auf allen Seiten

1. Öffne beim Plugin **… → Konfiguration**. Du kannst oben den Verkaufskanal wählen.
2. Bei **Banner 1** ist das Beispiel schon ausgefüllt. Ändere Text und Link.
3. Schalte **Banner anzeigen** ein, wähle den Platz und speichere.

Hier gibt es 3 Banner.

## Weg 2: Banner an einer bestimmten Stelle (Erlebniswelten)

1. Öffne **Inhalte → Erlebniswelten** und dein Layout.
2. Füge einen Block hinzu: Kategorie **Text**, Block **MGD Infobanner**.
   (Oder tausche in einem vorhandenen Block das Element gegen **MGD Infobanner**.)
3. Klicke beim Element auf das Zahnrad und gib Text, Link und Farben ein.
4. Speichere das Layout.

## Welche Links sind erlaubt?

| Das schreibst du | Beispiel |
|---|---|
| ganze Adresse | `https://www.dein-shop.de/kontakt` |
| Seite im eigenen Shop | `/kontakt` |
| E-Mail | `mailto:info@dein-shop.de` |
| Telefon | `tel:+49123456789` |

Alles andere wird aus Sicherheitsgründen nicht übernommen. Dann erscheint kein Knopf.

## Gut zu wissen

- Die Texte der Konfiguration gelten für alle Sprachen eines Verkaufskanals. Texte je Sprache gehen über Erlebniswelten.

## Aktualisieren

1. Öffne **Einstellungen → Erweiterungen → MGD Infobanner**.
2. Steht dort „Version X ist verfügbar“, klicke auf **Jetzt aktualisieren**. Die Datei wird vorher geprüft.

## Datenschutz

Das Plugin meldet sich einmal bei theme.michael-gahn.de an und danach höchstens einmal am Tag.
Gesendet werden nur: Plugin-Name, Version, Shopsystem, die Domain deines Shops und eine zufällige Installations-ID.
Du kannst das jederzeit abschalten (Schalter „Installation melden“ auf der Plugin-Seite). Das Plugin funktioniert dann genauso weiter.

Schließt ein Besucher ein Banner, merkt sich das nur sein eigener Browser. Es wird kein Cookie gesetzt und nichts gesendet.

## Änderungen

Alle Änderungen stehen in [CHANGELOG.md](CHANGELOG.md). Mehr zur Update-Seite: [docs/HANDBUCH.md](docs/HANDBUCH.md).
