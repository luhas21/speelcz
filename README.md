# SPEEL PRAHA — WordPress šablona

Šablona pro nový web SPEEL PRAHA s.r.o. Vyžaduje WordPress 6.6+ a PHP 8.1+.

Aktuální stav a další kroky jsou v [STATUS.md](STATUS.md).

## Postup

1. Uprav a vyzkoušej v LocalWP (`npm run watch`).
2. `git commit` a `git push` do `main`. Vznikne stage build.
3. Na `stage.speel.cz` dej _Nástěnka → Aktualizace → Zkontrolovat znovu_ a aktualizuj.
4. Produkce: GitHub → _Actions → SPEEL PRAHA theme → Run workflow_, vyber `patch`, `minor` nebo `major`. Potom aktualizuj produkční web stejně jako stage.

Verzi není potřeba nikde měnit. Počítá se z posledního tagu `vX.Y.Z` a zapisuje se jen do ZIPu. Hodnota `999.0.0-dev` ve `style.css` je záměrná: lokální web se díky ní nepokusí přepsat repozitář aktualizací.

## Lokální vývoj

1. V LocalWP vytvoř web a do `wp-content/themes/` symlinkuj `theme/speelcz/`.
2. Aktivuj šablonu.
3. V kořeni repozitáře spusť `npm install` (verze Node je v `.nvmrc`).
4. `npm run watch` překládá JavaScript a CSS a spustí BrowserSync proti `https://speelcz.local`.

`git push` nejdřív spustí `npm run quality` (PHP syntaxe, ESLint, build).

## Aktualizace na serverech

Updater je v `theme/speelcz/inc/updater.php` a čte GitHub releases. Na stage musí být ve `wp-config.php`:

```php
define('SPEELCZ_UPDATE_CHANNEL', 'stage');
```

Produkce tuto konstantu nepotřebuje. První instalace na nový web se dělá ručním nahráním ZIPu z posledního release. Před aktualizací produkce udělej zálohu.

## Struktura

```text
theme/speelcz/     šablona
theme/speelcz/blocks/  definice a PHP výstup bloků
scripts/           kontrola, výpočet verze, balíček
.github/workflows/ release workflow
```

## Zatím otevřené

- Figma exporty patří mimo repozitář; do něj jen finální assety.
- Přesun stage → hlavní doména se doplní po zjištění hostingu a přístupů.
