# SPEEL PRAHA — WordPress šablona

Vývojový repozitář pro nový web společnosti SPEEL PRAHA s.r.o.

## Cíle projektu

- návrh a vizuální podklady: Figma;
- vývoj a lokální kontrola: LocalWP;
- prezentace a akceptace: `stage.speel.cz`;
- produkce: hlavní doména společnosti;
- aktualizace produkce: standardní aktualizace WordPress šablony z GitHub release.

## Struktura

```text
theme/speelcz/       vlastní WordPress šablona včetně GitHub updateru (inc/updater.php)
scripts/             lokální kontrola kvality
.githooks/           pre-push hook
docs/                provozní a release dokumentace
.github/workflows/   automatická kontrola a build release balíčku
```

## Lokální vývoj

1. Vytvoř web v LocalWP a jako veřejný adresář použij WordPress instalaci.
2. Do `wp-content/themes/` vlož nebo symlinkuj `theme/speelcz/`.
3. Aktivuj šablonu v administraci WordPressu.
4. V kořeni repozitáře spusť `npm install` (verze Node je v `.nvmrc`). Šablona vyžaduje WordPress 6.6+ a PHP 8.1+.
5. Pro průběžný vývoj spusť `npm run watch`; JavaScript bloků a Tailwind CSS se budou automaticky překládat do `theme/speelcz/assets/dist/` a BrowserSync otevře HTTPS proxy s automatickým obnovením.
6. Pro jednorázový build použij `npm run build`. Před každým pushem se automaticky spustí `npm run quality`.
7. Vyvíjí se přímo ve větvi `stage`; stabilní produkční vydání se vytváří tagem `vMAJOR.MINOR.PATCH` na `main`.

Podrobný postup pro stage, release a migraci je v [docs/workflow.md](docs/workflow.md). Historie změn šablony je v [theme/speelcz/CHANGELOG.md](theme/speelcz/CHANGELOG.md).

Pravidla agentického vývoje a automatických kontrol jsou v [AGENTS.md](AGENTS.md)
a [docs/quality-gates.md](docs/quality-gates.md).

## Stav projektu

Repozitář obsahuje technický starter šablony, Gutenberg build a první ukázkový `SPEEL Hero` blok.
Obsah, Figma exporty, branding, navigace, formuláře a integrační údaje se doplní během návrhu a implementace.
