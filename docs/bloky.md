# Návrh obecných bloků

Podklad: stránky About Us a Kontakty ve Figmě. Stav: **schváleno**,
hotová je mřížka s buňkou, rámečkovaný nadpis, karta, výzva k akci a časová osa.

Zásada: uživatel si libovolný obsah skládá a vyplňuje sám v administraci. V kódu
nejsou žádné texty ani kontakty. Kde stačí základní blok WordPressu, vlastní blok
nevzniká.

## Vlastní bloky

| Pořadí | Blok | Kde je v návrhu | Nastavení |
| --- | --- | --- | --- |
| 1 | **Mřížka** a **Buňka** | celé Kontakty; dvojice „nadpis vlevo, text vpravo“ na About Us | vzhled: s mezerou 40 px, nebo bez mezer s linkami; u buňky šířka 1–3 sloupce, výška v řádcích, svislé zarovnání, vnitřní okraj, pozadí |
| 2 | **Rámečkovaný nadpis** | „About / Speel Praha“, „Built on experience“, „Connect with Speel“ | 1 a více řádků, odsazení řádků, úroveň H1–H3, velikost, obrys nebo modrá výplň, zarovnání |
| 3 | **Karta** | lidé v sekci „Your first point of contact“ | obrázek a jeho poměr stran, titulek, podtitulek, libovolný počet řádků, volitelný odkaz |
| 4 | **Výzva k akci** | „Get in touch“ | nadpis, text, popisek a cíl tlačítka, šipka `>>` zapnout/vypnout |
| 5 | **Časová osa** | milníky 1993–TBD | libovolný počet milníků: rok a popis |

Buňka mřížky přijme jakýkoli blok. Na mobilu se buňky skládají pod sebe. Chování
mřížky vychází ze sekce „Build the perfect tools“ na raycast.com.

## Bez vlastního bloku

| Prvek | Řešení |
| --- | --- |
| Nadpisy, odstavce, seznamy, odkazy | základní bloky |
| Mapa na Kontaktech | blok Obrázek v buňce mřížky |
| Modrý zvýrazněný text kurzívou | styl bloku Odstavec |
| Oddělovač s letadlem | blok SPEEL Oddělovač (a styl _Letadlo_ bloku Oddělovač) |
| Odsazení a pozadí sekcí | blok Skupina |
| Pozadí stránky | barevná varianta stránky (hotovo) |

K blokům přidáme **předlohy** (patterns): kontaktní mřížku, tým a úvod stránky.
Uživatel je vloží jedním kliknutím a jen přepíše obsah.

## K rozhodnutí

1. ~~**Časová osa:**~~ vyřešeno: popis se ukáže při najetí, zaostření nebo kliknutí na rok;
   bez JavaScriptu a na mobilu jsou milníky pod sebou i s popisem.
2. **SPEEL Hero:** návrh ho nepoužívá a nahradí ho rámečkovaný nadpis. Návrh:
   odstranit, pokud není vložený na žádné stránce.
3. **Mapa:** návrh počítá s obrázkem. Interaktivní mapa by znamenala řešit
   cookies, proto ji teď nenavrhuji.
