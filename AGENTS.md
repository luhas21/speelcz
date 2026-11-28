# SPEEL PRAHA agent guide

WordPress theme with its GitHub updater embedded. Workflow is described in
`README.md`.

- One branch: `main`, linked to LocalWP. Every push to it creates a stage build.
- Do not commit, push or run the release workflow unless the user asks.
- Never edit the theme version; it comes from the git tag.
- Preserve unrelated user changes; no destructive git commands.
- Run `npm run quality` before handing work back.
- Escape output, validate input, prefer WordPress APIs.
- Keep Gutenberg editor and front-end output equivalent. Changing a block's
  `save()` markup invalidates saved blocks.
- Tailwind classes must be found by the `@source` globs in `tailwind.css`.
- JavaScript builds to `assets/dist/js/`, CSS to `assets/dist/theme.css`; keep
  them apart, the JS build empties its output directory.
