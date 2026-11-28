# Vývoj, stage a release workflow

## LocalWP

- Každý vývojář pracuje ve své lokální LocalWP instalaci.
- Zdroj šablony je `theme/speelcz/`; v lokálním webu se načítá z `wp-content/themes/speelcz/`.
- Databáze, uploady a `wp-config.php` zůstávají mimo Git.
- Před předáním změny ověřit úvodní stránku, responzivitu, menu, formuláře a konzoli prohlížeče.

### Watch a BrowserSync

V terminálu v kořeni repozitáře spusť watcher:

```bash
npm run watch
```

BrowserSync je nastavený na `https://speelcz.local` a otevře vlastní adresu,
obvykle `http://localhost:3000`, přes kterou proxyuje LocalWP. Po uložení PHP,
CSS nebo JavaScriptu proběhne automatický reload nebo CSS inject.

`watch:js` při startu vyčistí `assets/dist/`. Pokud by po spuštění watcheru
chyběly styly (`theme.css`), ulož libovolný CSS nebo PHP soubor, případně
spusť `npm run watch` znovu.

## Figma → implementace

Figma exporty a rozhodnutí k designu ukládat do samostatného projektového prostoru; do repozitáře patří pouze finální optimalizované assety použité šablonou. Před implementací každé větší části doplnit odpovídající URL nebo ID návrhu do issue/PR.

## Větve

- `stage` je vývojová větev; pracuje se přímo v ní.
- `main` obsahuje jen schválený stav pro produkci. Mění se pull requestem `stage` → `main`.

## Stage (`stage.speel.cz`)

1. Změny se vyvíjejí ve větvi `stage` a otestují v LocalWP.
2. Po pushnutí do `stage` GitHub Actions spustí `npm run quality`, sestaví ZIP a vytvoří GitHub pre-release.
3. Ponechává se 10 nejnovějších stage pre-release; starší se mažou i s tagy.
4. Updater zabudovaný v aktivní šabloně nabídne nejnovější pre-release přes standardní aktualizace WordPressu.
5. Na stage se otestuje obsah, formuláře, e-mailové odesílání, SEO, cookies, mobilní zobrazení a základní výkon.
6. Klientská akceptace se eviduje u konkrétního pre-release.

## Produkční release

1. Po akceptaci na stage nastavit novou verzi v `theme/speelcz/style.css`, `package.json` a `package-lock.json` a doplnit `CHANGELOG.md`.
2. Sloučit `stage` do `main`.
3. Na `main` vytvořit a pushnout tag `vMAJOR.MINOR.PATCH`. CI ověří, že tag leží na `main` a odpovídá verzi šablony.

- Produkce se aktualizuje standardní aktualizací WordPressu z GitHub release ZIPu. Updater je součástí aktivní šablony, takže není potřeba další plugin.
- Před aktualizací udělat databázovou a souborovou zálohu a ověřit kompatibilitu verze WordPress/PHP.
- Aktualizovat nejprve na stage; produkci až po akceptaci.
- Po aktualizaci ověřit homepage, hlavní šablony stránek, navigaci, formuláře, přihlášení do administrace a logy.

## Verzování a changelog

- Primární verze šablony je v hlavičce `theme/speelcz/style.css`.
- Stejná stabilní verze musí být v `package.json`; CI jejich shodu kontroluje.
- Stabilní release používá Semantic Versioning, například `v0.2.0`.
- Stage build má verzi o patch vyšší než šablona, například `0.1.1-stage.14` při základu `0.1.0`, a nikdy se nepublikuje jako produkční release.
- Uživatelské změny se zapisují do `theme/speelcz/CHANGELOG.md` pod `Unreleased`; před stabilním releasem se přesunou pod konkrétní verzi.

## GitHub updater

Updater je v `theme/speelcz/inc/updater.php` a čte veřejné GitHub releases (výsledek drží 5 minut v cache). Na stage nastav v `wp-config.php`:

```php
define('SPEELCZ_UPDATE_CHANNEL', 'stage');
```

Na produkci ponech výchozí hodnotu `stable`, případně ji nastav explicitně:

```php
define('SPEELCZ_UPDATE_CHANNEL', 'stable');
```

## Migrace stage → hlavní doména

Migrace je samostatný provozní krok: potvrdit zálohy, připravit maintenance okno, přenést databázi a uploady, provést search/replace URL, zkontrolovat HTTPS a přesměrování, vyčistit cache a otestovat formuláře. Přesný postup se doplní po zjištění hostingu a přístupů.
