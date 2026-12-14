# Stav projektu

Poslední aktualizace: 29. 11. 2026. Tento soubor se upravuje po každém větším
kroku. Postup práce a vydávání popisuje [README.md](README.md).

## Kde začít příště

1. Návrh bloků v [docs/bloky.md](docs/bloky.md) je schválený.
2. Vyzkoušet v editoru bloky _SPEEL Mřížka_ a _SPEEL Rámečkovaný nadpis_, potom další
   bloky podle návrhu (další jsou předlohy) a stránky About Us a Kontakty.
3. Vyzkoušet v editoru přepínač _Vzhled stránky → Barevná varianta_ a písma.

## Zadání

- Teď jen hlavička, patička a dodané stránky (About Us, Kontakty). Další
  stránky přijdou postupně; úvodní stránka zatím navržená není.
- Obsah se skládá z bloků Gutenbergu: co nejobecnější bloky s co nejvíce
  nastaveními.
- Rozvržení je mřížka o 3 sloupcích (mezera 40 px), na mobilu se sloupce skládají
  pod sebe. Chování mřížky podle sekce „Build the perfect tools“ na raycast.com.
- Web je primárně česky, mutace v angličtině přes TranslatePress. Všechny texty
  v kódu musí být přeložitelné.
- Uživatel si libovolný obsah (i kontakty) vyplňuje kdekoli sám v administraci.
- Sloupce patičky si uživatel plní sám widgety (např. blokem s menu).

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
  `assets/src/css/footer.css`). Odkazy mají šipku z Figmy, při najetí `//`
  a modrý text podle návrhu designérky. Kontakty se zadávají jen do widgetů, ne do kódu.
- Velké monitory (od 1920 px, `assets/src/css/wide.css`): obsah 1680 px, logo a
  přepínač jazyka na okraji obsahu, mezery 24 → 32 px a 40 → 56 px (proměnné
  `--speel-space-md` a `--speel-space-lg`), odstavce nejvýše 70 znaků. Časová osa vyplní
  své místo, je vystředěná a čárky mají celé pixely. Čeká na schválení designérkou.
- Přepínač varianty má vlastní skript `page-variant.js` (jen v editoru stránek).
- Šablona se základními stránkami (index, stránka, 404) a hlavním menu.
- Mřížka a buňka (`blocks/grid/`, `blocks/grid-item/`, `assets/src/css/grid.css`):
  vzhled s linkami nebo s mezerou 40 px, šířka a výška buňky, rámeček po buňkách,
  obsah svisle na střed, na mobilu pod sebou.
- V panelu _Vzhled stránky_ jde skrýt název stránky (`inc/page-variant.php`).
- Rámečkovaný nadpis (`blocks/title/`, `assets/src/css/title.css`): řádky
  v odsazených rámečcích, tři velikosti, obrys nebo modrá výplň, nepovinný text vedle
  prvního řádku a odstavec zarovnaný pod posledním rámečkem.
- Vzhled podle Figmy (About Us, `references/figma/`): zrnitý podklad modré varianty
  (`tailwind.css`, dlaždice `assets/images/paper-grain.png` vyříznutá z bitmapy
  „Rectangle 1203“, průhlednost 50 % a rozostření 0,5 px zapečené do obrázku), nadpisy s radiálním gradientem, linkou 0,6 px
  a stínem Elevation 01, plné rámečky na modré stránce (`title.css`).
- Karta (`blocks/card/`, `assets/src/css/card.css`): obrázek s pevným poměrem stran, titulek,
  podtitulek a libovolný počet řádků (e-mail a telefon se změní na odkaz), volitelný odkaz
  na celou kartu, zeslabující linka pod kartou; vzhled podle karty „Team“ ve Figmě.
- Výzva k akci (`blocks/cta/`, `assets/src/css/cta.css`): tmavý rámeček s nadpisem a textem,
  pod ním tlačítko 400 × 60 px se sdílenou linkou, volitelná šipka `>>`, odkaz a nové okno;
  tlačítko se na webu zobrazí jen s popiskem i odkazem. Vzhled podle „CTA block“ ve Figmě.
- Časová osa (`blocks/timeline/`, `assets/src/css/timeline.css`, `assets/src/js/timeline.js`):
  libovolný počet milníků (rok, titulek, popis) nad pravítkem s vyššími značkami; popis se
  ukáže při najetí, zaostření nebo kliknutí, bez JavaScriptu a na mobilu jsou všechny popisy
  pod roky. Vzhled podle „frame_timeline“ ve Figmě.
- Všechny SPEEL bloky jsou ve vlastní skupině _SPEEL_ úplně nahoře ve výběru bloků
  (`speelcz_block_categories()` ve `functions.php`, `category: speelcz` v `block.json`).
- Blok _SPEEL Oddělovač_ (`blocks/divider/`): letadlo se stopami jako samostatný blok, aby šel
  najít ve výběru; používá stejný vzhled jako styl níže.
- Styl _Letadlo_ základního bloku Oddělovač (`assets/src/css/separator.css`): letadlo a stopy jsou SVG přímo z Figmy, průhlednost 20 %.
- Styl _Zvýrazněný citát_ základního bloku Odstavec (`assets/src/css/quote.css`).
- Blok SPEEL Hero, dynamický (`blocks/hero/`), s barvami a zarovnáním.
- Tailwind CSS 4 bez preflight, oddělený build JavaScriptu a CSS, BrowserSync.
- Updater přímo v šabloně: kanály `stage` a `stable`.
- Kontrola před pushem i v CI: PHP syntaxe, ESLint, build, kopie souborů.
- Jedna větev `main`: push vytvoří stage build (ponechává se 10), produkce se
  vydává tlačítkem _Run workflow_. Verze se počítá z tagu.
- Tagy `v*` jsou na GitHubu chráněné proti přepsání a smazání.

## Aktuální stav

- Poslední produkční release: `v0.5.0`.
- Stage web má ve `wp-config.php` `SPEELCZ_UPDATE_CHANNEL` = `stage`; produkce
  tuto konstantu mít nesmí.

## Otevřené


- [x] Ukládání blokových widgetů na stage funguje; hosting povolil
      `wp-json/batch/v1`.
- [ ] První instalace na produkci (záloha, WordPress 6.6+, PHP 8.1+).
- [ ] Ověřit, zda se složka projektu nesynchronizuje přes iCloud (vznikaly
      kopie souborů s „ 2“ v názvu).
- [ ] Formuláře, e-maily, SEO a cookies.
- [ ] Přesun stage → hlavní doména (po zjištění hostingu a přístupů).
- [ ] PHPStan / WordPress Coding Standards, až přibude PHP logika.
