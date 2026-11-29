# SPEEL PRAHA agent guide

WordPress theme with its GitHub updater embedded. Workflow is described in
`README.md`. Read `STATUS.md` first and update it after a larger change.

- One branch: `main`, linked to LocalWP. Every push to it creates a stage build.
- Do not commit, push or run the release workflow unless the user asks.
- Never edit the theme version; it comes from the git tag.
- Preserve unrelated user changes; no destructive git commands.
- Run `npm run quality` before handing work back.
- Escape output, validate input, prefer WordPress APIs.
- Blocks are dynamic: `theme/speelcz/blocks/<name>/{block.json,render.php}` with
  the editor component in `assets/src/blocks/<name>/`; `save` returns null, or only
  `<InnerBlocks.Content />` for container blocks.
- Keep Gutenberg editor and front-end output equivalent.
- Tailwind classes must be found by the `@source` globs in `tailwind.css`.
- JavaScript builds to `assets/dist/js/`, CSS to `assets/dist/theme.css`; keep
  them apart, the JS build empties its output directory.
