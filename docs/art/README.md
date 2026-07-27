# Brand assets

This directory documents UglyPHP's brand artwork.

Assets used by the docs website live under `docs/public/art/`, since VitePress
serves the `public` directory at the site root.

## Current assets

| File | Purpose |
| --- | --- |
| `docs/public/art/uglyphp-logo.png` | Full stacked logo: mark above the `uglyphp` wordmark. Used by the repository `README.md` and social/OG previews. |
| `docs/public/art/uglyphp-mark.png` | Standalone mark (no wordmark). Used by the docs site header, favicon, and home hero (light theme). |
| `docs/public/art/uglyphp-logo-dark.png` | Full stacked logo for dark backgrounds (navy ink recolored to a light tone; purple preserved). |
| `docs/public/art/uglyphp-mark-dark.png` | Standalone mark for dark backgrounds. Used by the docs site header and home hero when the dark theme is active. |

All four are transparent-background PNGs trimmed to the artwork, derived from the
source brand renders in the repository root.

Palette: purple accent `#6D4AFF`, ink `#0B1220` (light theme) / `#E8EAF2` (dark
theme). The accent is reflected in the site theme at
`docs/.vitepress/theme/custom.css`, and VitePress swaps the light/dark logo
automatically based on the active theme.

## Guidelines

- Keep assets as transparent-background **PNG** trimmed to the artwork.
- Light/dark variants should be legible on their target backgrounds; do not rely
  on a single asset for both.
- Match the brand personality: minimal, modern, elegant, developer-first.
- When you add a variant, point `docs/.vitepress/config.mts` (`logo`, favicon)
  and `docs/index.md` (`hero.image`) at it, and update the README `<img>`.
