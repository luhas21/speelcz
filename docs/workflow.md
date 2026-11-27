# Vývoj, stage a release workflow

## LocalWP

- Každý vývojář pracuje ve své lokální LocalWP instalaci.
- Zdroj šablony je `theme/speelcz/`; v lokálním webu se načítá z `wp-content/themes/speelcz/`.
- Databáze, uploady a `wp-config.php` zůstávají mimo Git.
- Před předáním změny ověřit úvodní stránku, responzivitu, menu, formuláře a konzoli prohlížeče.

### Watch a BrowserSync

V terminálu v kořeni repozitáře spusť watcher s doménou zobrazenou v LocalWP:

```bash
BROWSERSYNC_PROXY=http://speelcz.local npm run watch
```

BrowserSync otevře vlastní adresu, obvykle `http://localhost:3000`, a proxyuje přes ni LocalWP. Po uložení PHP, CSS nebo JavaScriptu proběhne automatický reload nebo CSS inject. Pokud LocalWP používá HTTPS, použij jeho HTTPS adresu:

```bash
BROWSERSYNC_PROXY=https://speelcz.local npm run watch
```

## Figma → implementace

Figma exporty a rozhodnutí k designu ukládat do samostatného projektového prostoru; do repozitáře patří pouze finální optimalizované assety použité šablonou. Před implementací každé větší části doplnit odpovídající URL nebo ID návrhu do issue/PR.

## Stage (`stage.speel.cz`)

1. Změny se vyvíjejí v `feature/*` větvi a otestují v LocalWP.
2. Po sloučení do `stage` GitHub Actions ověří PHP/JS, sestaví ZIP a vytvoří GitHub pre-release ve formátu `0.1.0-stage.BUILD`.
3. Stage updater vyhledá nejnovější pre-release a nabídne aktualizaci přímo v administraci WordPressu. Pokud updater ještě není aktivní, ZIP lze nahrát ručně přes Vzhled → Šablony → Přidat novou → Nahrát šablonu.
4. Na stage se otestuje obsah, formuláře, e-mailové odesílání, SEO, cookies, mobilní zobrazení a základní výkon.
5. Klientská akceptace se eviduje u konkrétního pre-release.

## Produkční release

- Produkce se aktualizuje standardní aktualizací WordPressu z připraveného GitHub release ZIPu. K tomu musí být aktivní companion plugin `SPEEL PRAHA GitHub Updater`.
- Před aktualizací udělat databázovou a souborovou zálohu a ověřit kompatibilitu verze WordPress/PHP.
- Aktualizovat nejprve na stage; produkci až po akceptaci.
- Po aktualizaci ověřit homepage, hlavní šablony stránek, navigaci, formuláře, přihlášení do administrace a logy.
- Každý release má jednoznačný tag ve formátu `vMAJOR.MINOR.PATCH`.

## Verzování a changelog

- Primární verze šablony je v hlavičce `theme/speelcz/style.css`.
- Stejná stabilní verze musí být v `package.json`; CI jejich shodu kontroluje.
- Stabilní release používá Semantic Versioning, například `v0.1.0`.
- Stage build používá verzí `0.1.0-stage.14` a nikdy se nepublikuje jako produkční release.
- Uživatelské změny se zapisují do `theme/speelcz/CHANGELOG.md` pod `Unreleased`; před stabilním releasem se přesunou pod konkrétní verzi.

## GitHub updater

Plugin `plugins/speelcz-github-updater/` čte veřejné GitHub releases a přidává aktualizace do administrace WordPressu. Na stage nastav v `wp-config.php`:

```php
define('SPEELCZ_UPDATE_CHANNEL', 'stage');
```

Na produkci ponech výchozí hodnotu `stable`, případně ji nastav explicitně:

```php
define('SPEELCZ_UPDATE_CHANNEL', 'stable');
```

## Migrace stage → hlavní doména

Migrace je samostatný provozní krok: potvrdit zálohy, připravit maintenance okno, přenést databázi a uploady, provést search/replace URL, zkontrolovat HTTPS a přesměrování, vyčistit cache a otestovat formuláře. Přesný postup se doplní po zjištění hostingu a přístupů.
