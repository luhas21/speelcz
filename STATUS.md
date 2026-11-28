# Stav projektu

Poslední aktualizace: 29. 11. 2026. Tento soubor se upravuje po každém větším
kroku. Postup práce a vydávání popisuje [README.md](README.md).

## Kde začít příště

1. Vyzkoušet v editoru přepínač _Vzhled stránky → Barevná varianta_ a písma.
2. Zkontrolovat hlavičku na lokálním webu: menu s podpoložkami, TranslatePress
   s angličtinou, animaci „+“ porovnat s prototypem ve Figmě.
3. Naplnit patičku ve _Vzhled → Widgety_ (čtyři sloupce) a zkontrolovat ji.
   Od designérky chybí obsah sloupce _Products & Services_.
4. Sada obecných bloků, potom stránky About Us a Kontakty.

## Zadání

- Teď jen hlavička, patička a dodané stránky (About Us, Kontakty). Další
  stránky přijdou postupně; úvodní stránka zatím navržená není.
- Obsah se skládá z bloků Gutenbergu: co nejobecnější bloky s co nejvíce
  nastaveními.
- Rozvržení je mřížka o 3 sloupcích (mezera 40 px), na mobilu se sloupce skládají
  pod sebe. Chování mřížky podle sekce „Build the perfect tools“ na raycast.com.
- Web je primárně česky, mutace v angličtině přes TranslatePress. Všechny texty
  v kódu musí být přeložitelné.
- U Kontaktů se ještě doplní sekce, fotografie lidí a výběr z dvou rozložení.

## Hotovo

- Barvy a písma z Figmy v `theme.json` (Bai Jamjuree a Inter uložené v
  `assets/fonts/`), obsah 1200 px.
- Světlá a modrá varianta stránky (`inc/page-variant.php`); barvy variant jsou v
  `tailwind.css`. Patička je vždy tmavě modrá.
- Hlavička: logo pro obě varianty (výchozí v `assets/images/`, vlastní
  v _Přizpůsobit → Identita webu_), menu s podmenu a „+“, oddělovač `//` jako
  zaškrtávátko u položky menu, mobilní menu pod 1024 px, přepínač jazyka přes
  TranslatePress (`inc/header.php`, `assets/src/css/header.css`).
- Patička: čtyři oblasti widgetů, slogan a copyright v _Přizpůsobit → Patička_,
  bílé logo společné s modrou hlavičkou (`inc/footer.php`,
  `assets/src/css/footer.css`). Kontakty se zadávají jen do widgetů, ne do kódu.
- Přepínač varianty má vlastní skript `page-variant.js` (jen v editoru stránek).
- Šablona se základními stránkami (index, stránka, 404) a hlavním menu.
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

- [ ] Na stage nejde uložit blokové widgety: firewall hostingu blokuje
      `wp-json/batch/v1` (403). Požádat hosting o povolení; mezitím plugin
      Klasické widgety. Ověřit, že se ukládají stránky.
- [ ] První instalace na produkci (záloha, WordPress 6.6+, PHP 8.1+).
- [ ] Ověřit, zda se složka projektu nesynchronizuje přes iCloud (vznikaly
      kopie souborů s „ 2“ v názvu).
- [ ] Formuláře, e-maily, SEO a cookies.
- [ ] Přesun stage → hlavní doména (po zjištění hostingu a přístupů).
- [ ] PHPStan / WordPress Coding Standards, až přibude PHP logika.
