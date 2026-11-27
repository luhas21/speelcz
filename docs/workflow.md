# Vývoj, stage a release workflow

## LocalWP

- Každý vývojář pracuje ve své lokální LocalWP instalaci.
- Zdroj šablony je `theme/speelcz/`; v lokálním webu se načítá z `wp-content/themes/speelcz/`.
- Databáze, uploady a `wp-config.php` zůstávají mimo Git.
- Před předáním změny ověřit úvodní stránku, responzivitu, menu, formuláře a konzoli prohlížeče.

## Figma → implementace

Figma exporty a rozhodnutí k designu ukládat do samostatného projektového prostoru; do repozitáře patří pouze finální optimalizované assety použité šablonou. Před implementací každé větší části doplnit odpovídající URL nebo ID návrhu do issue/PR.

## Stage (`stage.speel.cz`)

1. Změny projdou kontrolou a review v GitHubu.
2. Vytvoří se označený release, který obsahuje ZIP šablony.
3. ZIP se nahraje do administrace stage jako nová verze šablony, případně se aktualizuje přes správu šablon.
4. Na stage se otestuje obsah, formuláře, e-mailové odesílání, SEO, cookies, mobilní zobrazení a základní výkon.
5. Klientská akceptace se eviduje u konkrétního release.

## Produkční release

- Produkce se aktualizuje standardní aktualizací WordPressu z připraveného GitHub release ZIPu.
- Před aktualizací udělat databázovou a souborovou zálohu a ověřit kompatibilitu verze WordPress/PHP.
- Aktualizovat nejprve na stage; produkci až po akceptaci.
- Po aktualizaci ověřit homepage, hlavní šablony stránek, navigaci, formuláře, přihlášení do administrace a logy.
- Každý release má jednoznačný tag ve formátu `vMAJOR.MINOR.PATCH`.

## Migrace stage → hlavní doména

Migrace je samostatný provozní krok: potvrdit zálohy, připravit maintenance okno, přenést databázi a uploady, provést search/replace URL, zkontrolovat HTTPS a přesměrování, vyčistit cache a otestovat formuláře. Přesný postup se doplní po zjištění hostingu a přístupů.
