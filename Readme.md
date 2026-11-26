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
2. TypoScript im Sitepackage einbinden:
   `@import 'EXT:ps14_downloads/Configuration/TypoScript/setup.typoscript'`
   in `ps14_site/Configuration/TypoScript/Extensions/Ps14Downloads.setup.typoscript`
3. Styles für die BEM-Blöcke `downloads` und `download-item` im Sitepackage.

## Anpassungen

- Templates und Partials liegen auf Key `50`; das Sitepackage überschreibt
  sie unter demselben relativen Pfad (`Templates/Content/Downloads.html`,
  `Partials/Downloads/Listing.html`, `Partials/Downloads/Item.html`).
- Daten aus dem früheren Element `ps14_downloads` übernimmt der Wizard in
  `ps14_migration` (CType → `uploads`, Dateien `tx_foundation_file` →
  `media`).
