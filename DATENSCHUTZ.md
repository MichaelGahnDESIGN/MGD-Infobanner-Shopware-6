# Datenschutz: MGD Infobanner (Shopware 6)

**Entwurf, bitte anwaltlich prüfen lassen.** Grundlage ist nur der Programmcode. Was auf den Gegenstellen (Servern) passiert, wurde nicht geprüft.

## Kurz gesagt

- Besucher- und Kundendaten werden laut Code nicht an andere Stellen gesendet.
- Im Browser der Besucher kann gespeichert werden, dass ein Banner geschlossen wurde.
- Automatische Updates sind **ab Werk aus**. Erst wenn du sie einschaltest, meldet sich das Plugin bei theme.michael-gahn.de.

## Welche Daten werden gespeichert?

| Daten | Wo |
|---|---|
| Deine Banner-Einstellungen und Texte | Shopware (Konfiguration und Inhalte) |
| Zufällige Installations-ID, Schlüssel, Zwischenspeicher | Shopware-Konfiguration |
| Bilder für die Liste „Weitere Plugins“ | Ordner `var/mgd-kit` |

## Was passiert beim Deinstallieren?

- Der Eintrag auf der Plattform wird gelöscht (wenn sie erreichbar ist).
- Ohne „Daten behalten“ entfernt das Plugin die Einträge des gemeinsamen Grundbausteins. Was mit deinen Banner-Inhalten geschieht, wurde nicht in einem Shop geprüft.

## Was geht wohin?

Alle Verbindungen in dieser Tabelle startet der Server deines Shops. Die Gegenstelle sieht dabei technisch bedingt die IP-Adresse des Servers und eine Programmkennung.

| Zweck und Zeitpunkt | Ziel-Adresse | Gesendete Angaben |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest: beim Einschalten, Installieren, Aktivieren, Aktualisieren, dann höchstens 1x am Tag | `https://theme.michael-gahn.de/api/v1/updates/mgd-infobanner-shopware.json` | Installations-ID, Shopsystem, Shop-Domain, Plugin-Version, später zusätzlich der vergebene Schlüssel |
| Abmelden: Schalter aus oder Deinstallation | `https://theme.michael-gahn.de/api/v1/installs` | Produktname, Installations-ID, Schlüssel |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) | `https://theme.michael-gahn.de/plugin-updates/mgd-infobanner-shopware.json` | keine Shopdaten |
| Update herunterladen, nur auf Klick | `https://theme.michael-gahn.de/download/paket/…`, ersatzweise `github.com` | keine Shopdaten |
| Liste „Weitere Plugins“ samt Bildern | `https://theme.michael-gahn.de/api/v1/recommendations/shopware6.json` | keine Shopdaten |
| Konto verbinden: Statusabfrage, Verbinden und Trennen | `https://theme.michael-gahn.de/api/connect/…` | Produktname, Installations-ID, Schlüssel. Beim Verbinden ruft die Plattform zur Bestätigung deinen Shop auf. |

- Lizenzprüfung: in diesem Plugin ausgeschaltet.
- Eine Feedback-Funktion wurde im Code nicht gefunden.

**Abschalten:** In der Verwaltung des Plugins den Schalter „Automatische Updates“ ausschalten.

## Cookies und Browser-Speicher

- Shop-Besucher: Eintrag im localStorage, dessen Name mit `mgdib-` beginnt. Er merkt nur, dass ein Banner geschlossen wurde. Cookies wurden im Plugin-Code nicht gefunden.

## Textbaustein für die Datenschutzerklärung

> **Hinweisbanner**
> Verantwortlich ist [Name und Anschrift]. Wir zeigen in unserem Shop Hinweisbanner an (Erweiterung „MGD Infobanner“). Wenn Sie ein Banner schließen, merkt sich Ihr Browser dies in seinem lokalen Speicher, damit es nicht erneut erscheint. Dieser Eintrag wird nicht an uns oder an den Anbieter der Erweiterung übertragen. Sie können ihn in den Einstellungen Ihres Browsers löschen.

## Nicht geprüft

- Speicherdauer, Protokolle und Empfänger auf theme.michael-gahn.de und GitHub.
- Fassung 1.26 des gemeinsamen Grundbausteins: Die Ziel-Adressen sind im Code belegt, die gesendeten Felder wurden an der Fassung 1.25 abgelesen und hier nicht einzeln nachgeprüft.
