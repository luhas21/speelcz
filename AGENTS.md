# SPEEL PRAHA agent workflow

## Scope

This repository contains the SPEEL PRAHA WordPress theme with its GitHub updater
embedded in the active theme. The local `stage` branch is the development branch
connected to LocalWP.

## Rules for every agent

- Work only in the assigned task scope.
- Preserve unrelated user changes.
- Do not run `git reset --hard`, `git checkout --`, or destructive cleanup.
- Do not commit, push, tag, publish a release, or change branches unless the
  user explicitly asks for that operation.
- Prefer small, reviewable changes and reuse existing patterns.
- Keep WordPress output escaped and validate all user-controlled input.
- Use WordPress APIs instead of direct database or filesystem access where
  possible.
- Keep Gutenberg editor and front-end output equivalent.
- Use Tailwind classes that are discoverable by the configured content globs.

## Required verification

Before handing work back, run:

```bash
npm run lint
npm run build
```

For PHP changes also run PHP syntax checks. For security-sensitive changes,
report the affected capability checks, nonces, sanitization and escaping.

## Agent review format

Each reviewer reports:

1. findings grouped by severity (`blocker`, `high`, `medium`, `low`);
2. exact file and line locations;
3. whether the finding is confirmed or needs manual verification;
4. tests actually run;
5. remaining risks.

The coordinator resolves conflicting findings and presents the final local
change for LocalWP review. The user remains the gate for stage push and
production release.
