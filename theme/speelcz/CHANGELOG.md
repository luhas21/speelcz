# Changelog

Historie změn WordPress šablony SPEEL PRAHA. Formát vychází z principů Semantic Versioning.

## [Unreleased]

## [0.3.0] - 2026-11-28

### Changed

- Styly se sestavují přes Tailwind CSS 4. Vyžaduje Safari 16.4+, Chrome 111+ nebo Firefox 128+.

## [0.2.0] - 2026-11-28

### Added

- Aktualizace šablony z GitHub releases přímo ze šablony (kanály stage a stable).
- Blok SPEEL Hero s volbou barev a zarovnání textů.
- Náhled šablony v administraci.

### Changed

- Šablona vyžaduje WordPress 6.6 nebo novější.
- Web načítá jen frontendový skript, editorové knihovny pouze editor.
- Na úvodní stránce se nezobrazuje nadpis stránky nad obsahem.

### Fixed

- Tailwind už neruší výchozí typografii šablony a editoru.
- Spolehlivější vyhledání nejnovější verze a ruční kontrola aktualizací.

### Poznámka

- Dříve vložené testovací bloky SPEEL Hero je potřeba vložit znovu.

## [0.1.0] - 2026-11-27

### Added

- Základní struktura vlastní WordPress šablony SPEEL PRAHA.
- Základní podpora navigace, loga, náhledových obrázků a HTML5 markup.
- Základní dokumentace pro LocalWP, stage a produkční release.
