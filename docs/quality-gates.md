# Quality gates

## Automatické kontroly

`npm run quality` je jediná definice kontroly:

- PHP syntaxe šablony;
- ESLint pro JavaScript (formátovací pravidlo Prettier je vypnuté);
- build Gutenberg skriptů a Tailwind CSS;
- kontrola náhodných duplicitních souborů (`* 2.*`).

Spouští se:

- lokálně před každým `git push` přes `.githooks/pre-push` (nastaví ho `npm install`);
- v GitHub Actions při pushi do `main` a `stage`, u pull requestů a u tagů. CI navíc ověří shodu verzí. Release vznikne jen po úspěšné kontrole.

Hook lze vědomě obejít pomocí `git push --no-verify`; to se používá jen
pro diagnostiku a musí být uvedeno v předání změny.

Dependabot sleduje npm závislosti a GitHub Actions. Jeho konfigurace platí až
po sloučení do výchozí větve `main`. Velké (major) verze npm balíčků nenavrhuje;
takový přechod se dělá jako samostatný úkol. TypeScript je záměrně držen na 5.3,
s novější verzí ESLint z `@wordpress/scripts` 30 nefunguje.

Zatím se nepoužívá PHPStan, WordPress Coding Standards ani integrační testy.
Doplní se, až přibude PHP logika (formuláře, endpointy, databázové dotazy).

## Agentické review (ruční)

Nic z této části se nespouští automaticky. U významnějšího úkolu může
koordinátor na vyžádání delegovat oddělené kontroly:

- WordPress security: escaping, sanitization, nonces, capabilities, SQL and
  filesystem access;
- Gutenberg: block registration, attributes, editor/front-end parity and
  validation;
- frontend: responsive layout, accessibility, Tailwind usage and bundle size;
- performance: queries, assets, caching and unnecessary work;
- test reviewer: build, syntax, smoke-test and regression coverage.

Agents work in separate Git worktrees or read-only review contexts. They return
findings and proposed changes; they do not push to `stage` or `main`.

## Human gates

1. The user reviews the result in LocalWP through BrowserSync.
2. The user explicitly requests a push to `stage`.
3. The user verifies the stage release and WordPress update.
4. The user explicitly approves a stable release for `main`.

## Severity policy

- `blocker` or `high`: resolve before stage push;
- `medium`: resolve before stable release, or document an accepted risk;
- `low`: may be tracked for a later iteration.
