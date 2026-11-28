# Ps14 Downloads

Erweitert das Core-Element „Dateilinks“ (`uploads`) um eine Download-Liste
für TYPO3 v14.

## Inhaltselemente

| CType | Inhalt | Optionen (Core) |
|---|---|---|
| `uploads` | Einleitungstext (`bodytext`, RTE) und Liste der Dateien (`media`, Dateisammlungen) mit Titel, Beschreibung, Dateityp und Größe | Beschreibung anzeigen (`uploads_description`), Größe anzeigen (`filelink_size`), Sortierung, Überschriftenebene der Einträge (`tx_foundation_elements_header`) |

Die Dateien stehen im Template in `{downloads}`: `{files}` belegt
ps14_foundation mit `tx_foundation_file`.

## Installation

1. `composer require ps14/ps14_downloads`
2. Site Set `ps14/downloads` in `packages/ps14_site/Configuration/Sets/Site/config.yaml`
   unter `dependencies` eintragen (hängt von `foundation/settings` ab, lädt
   danach: Foundation > ps14-Pakete > Sitepackage).
3. Styles für die BEM-Blöcke `downloads` und `download-item` im Sitepackage.

## Anpassungen

- Templates und Partials liegen auf Key `50`; das Sitepackage überschreibt
  sie unter demselben relativen Pfad (`Templates/Content/Downloads.html`,
  `Partials/Downloads/Listing.html`, `Partials/Downloads/Item.html`).
- Daten aus dem früheren Element `ps14_downloads` übernimmt der Wizard in
  `ps14_migration` (CType → `uploads`, Dateien `tx_foundation_file` →
  `media`).
