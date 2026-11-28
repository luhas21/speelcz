# Stav projektu

Poslední aktualizace: 28. 11. 2026. Tento soubor se upravuje po každém větším
kroku. Postup práce a vydávání popisuje [README.md](README.md).

## Kde začít příště

1. Dodat podklady z Figmy (barvy, písma, rozvržení hlavičky, patičky a úvodní stránky).
2. Z nich vytvořit `theme.json` a sjednotit barvy, které jsou teď zvlášť ve
   `style.css` a `assets/src/css/tailwind.css`.
3. Navrhnout hlavičku, navigaci (včetně mobilní) a patičku.
4. Přidat další bloky pro úvodní stránku, dynamické stejně jako Hero.

## Hotovo

- Šablona se základními stránkami (index, stránka, 404) a dvěma menu.
- Blok SPEEL Hero, dynamický (`blocks/hero/`), s barvami a zarovnáním.
- Tailwind CSS 4 bez preflight, oddělený build JavaScriptu a CSS, BrowserSync.
- Updater přímo v šabloně: kanály `stage` a `stable`.
- Kontrola před pushem i v CI: PHP syntaxe, ESLint, build, kopie souborů.
- Jedna větev `main`: push vytvoří stage build (ponechává se 10), produkce se
  vydává tlačítkem _Run workflow_. Verze se počítá z tagu.
- Tagy `v*` jsou na GitHubu chráněné proti přepsání a smazání.

## Aktuální stav

- Poslední produkční release: `v0.4.0`.
- Stage web má ve `wp-config.php` `SPEELCZ_UPDATE_CHANNEL` = `stage`; produkce
  tuto konstantu mít nesmí.

## Otevřené

- [ ] První instalace na produkci (záloha, WordPress 6.6+, PHP 8.1+).
- [ ] Ověřit, zda se složka projektu nesynchronizuje přes iCloud (vznikaly
      kopie souborů s „ 2“ v názvu).
- [ ] Formuláře, e-maily, SEO a cookies.
- [ ] Přesun stage → hlavní doména (po zjištění hostingu a přístupů).
- [ ] PHPStan / WordPress Coding Standards, až přibude PHP logika.
