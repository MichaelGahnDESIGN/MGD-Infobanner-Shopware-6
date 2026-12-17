# MGD Infobanner für Shopware 6

Ein Plugin von Michael Gahn DESIGN. Die Einstellungsseite mit Reitern benötigt Shopware **6.7.16 oder neuer innerhalb der 6.7-Reihe**.

Öffne unter „Meine Erweiterungen“ die Konfiguration. Wähle oben den Verkaufskanal. Im Reiter „Hinweisbox“ findest du Inhalt und Farbe, Platzierung und Zeitraum. Die fünf allgemeinen Banner haben eigene Reiter.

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

## Hinweisbox auf Artikelseiten und im Warenkorb

Öffne unter **Erweiterungen → Meine Erweiterungen → MGD Infobanner → Konfiguration** die Karte **Hinweisbox**. Dort wählst du einen Verkaufskanal, schreibst deinen Text und stellst die Positionen ein. Auf der Artikelseite erscheint die Box auf Wunsch direkt nach dem Preis, vor dem Kaufbereich oder darunter. Auf der gefüllten Warenkorbseite stehen der Platz über oder unter den Artikeln und der Platz vor „Zur Kasse“ zur Wahl.

Artikelnummern sind optional. Im Warenkorb genügt ein passender Artikel. „Anzeigen ab“ und „Anzeigen bis“ steuern den Zeitraum. Leere Felder lassen die jeweilige Grenze offen. Die Eingabe folgt der Zeitzone des Admin-Profils. Bei einem Zeitplan schaltet der Browser die Box anhand seiner Gerätezeit um, auch wenn die Seite bereits im Cache liegt. Auf neu installierten Shops ist die Hinweisbox zunächst ausgeschaltet.

## Neu in 1.3.4: Banner sichern

1. Öffne **Einstellungen → Erweiterungen → MGD Infobanner**.
2. In der Karte **Konfiguration** auf **Exportieren** klicken. Du bekommst eine Datei.
3. Zum Zurückholen die Datei wählen. Du siehst zuerst, was sich ändern würde, und klickst dann auf **Auswahl übernehmen**.

Gesichert werden die Werte unter „Alle Verkaufskanäle“. Banner aus den Erlebniswelten sind nicht dabei.

## Installieren

1. Lade die Datei `MgdInfobanner-1.3.4.zip` herunter: https://github.com/MichaelGahnDESIGN/MGD-Infobanner-Shopware-6/releases
2. Öffne im Shopware-Admin **Erweiterungen → Meine Erweiterungen → Erweiterung hochladen**.
3. Wähle die ZIP-Datei aus, klicke auf **Installieren** und dann auf **Aktivieren**.
4. Leere danach den Cache (**Einstellungen → System → Caches & Indizes**).

## Weg 1: Banner auf allen Seiten

1. Öffne beim Plugin **… → Konfiguration**. Du kannst oben den Verkaufskanal wählen.
2. Bei **Banner 1** ist das Beispiel schon ausgefüllt. Ändere Text und Link.
3. Schalte **Banner anzeigen** ein, wähle den Platz und speichere.

Hier gibt es 5 Banner.

## Auf welchen Seiten erscheint das Banner?

1. Bei **Hier zeigen** wählst du aus der Liste. Mehrfach-Auswahl ist möglich. Nichts gewählt heißt: alle Seiten.
2. Nur auf bestimmten Seiten? Lass die Liste leer und schreibe die Adressen in **Zusätzlich auf bestimmten Seiten**, zum Beispiel `/kontakt`.
3. Alles unter einem Ordner: Stern ans Ende, zum Beispiel `/sale/*`.
4. Mit **Hier nie zeigen** und **Bestimmte Seiten ausschließen** nimmst du Seiten aus. Ausschließen gewinnt immer.

## Weg 2: Banner an einer bestimmten Stelle (Erlebniswelten)

1. Öffne **Inhalte → Erlebniswelten** und dein Layout.
2. Füge einen Block hinzu: Kategorie **Text**, Block **MGD Infobanner**.
   (Oder tausche in einem vorhandenen Block das Element gegen **MGD Infobanner**.)
3. Klicke beim Element auf das Zahnrad und gib Text, Link und Farben ein.
4. Speichere das Layout.

## Zeitraum: dauerhaft oder von bis

Du kannst mehrere Banner anlegen. Jedes hat seinen eigenen Zeitraum.

- **Beide Felder leer:** Das Banner bleibt dauerhaft.
- **Nur „ab“:** Es erscheint ab diesem Zeitpunkt.
- **Nur „bis“:** Es verschwindet nach diesem Zeitpunkt.
- In den Plugin-Einstellungen und im Erlebniswelten-Element gibt es die Felder **Zeigen ab** und **Zeigen bis**.
- Im Erlebniswelten-Element gilt deutsche Zeit.
- Du kannst 5 Banner für alle Seiten anlegen und beliebig viele als Erlebniswelten-Element.

Nutzt dein Shop einen Zwischenspeicher, der Seiten länger als einen Tag aufhebt, leere ihn, wenn ein neues Banner pünktlich erscheinen soll.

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

## Lizenz: kostenlos

MGD Infobanner kostet nichts. Du findest in der Shopware-Verwaltung unter **Einstellungen → Erweiterungen → MGD Infobanner** eine **Free-Lizenz**:

1. Dort stehen deine Domain und deine Installations-ID.
2. Den **Free-Schlüssel** siehst du erst nach einem Klick auf **Anzeigen** oder **Kopieren**.
3. Steht da „Noch kein Schlüssel“? Dann schalte **Installation melden** ein. Der Schlüssel kommt bei der ersten Meldung.

Du brauchst den Schlüssel nur, wenn wir dir bei einer Frage helfen sollen. Gib ihn nicht öffentlich weiter.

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
