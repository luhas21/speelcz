# Quality gates

The project uses two complementary review layers.

## Local pre-push gate

Po `npm install` je nastavený verzovaný Git hook `.githooks/pre-push`.
Před každým `git push` spustí `npm run quality`, který provede PHP/JS kontrolu,
Gutenberg a Tailwind build a kontrolu náhodných duplicitních souborů. Pokud
kontrola selže, push se zastaví.

Hook lze vědomě obejít pouze pomocí `git push --no-verify`; to se používá jen
pro diagnostiku a musí být uvedeno v předání změny.

## Automated gates

GitHub Actions runs a lightweight release build on stage pushes. Pull requests
and manual runs use the deeper quality workflow, which checks:

- PHP syntax for the theme;
- Gutenberg and Tailwind build;
- JavaScript build and syntax;
- production dependency audit;
- CodeQL analysis for PHP and JavaScript;
- dependency update monitoring through Dependabot.

These checks are mechanical and should remain required. They do not replace a
human visual check in LocalWP or a contextual agent review.

## Agent review gates

For each meaningful task, the coordinator may delegate isolated reviews:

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
