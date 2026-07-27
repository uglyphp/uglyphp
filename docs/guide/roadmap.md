# Roadmap

This page describes where UglyPHP is headed. Apart from the "Available today"
list below, everything here is **planned** and **not yet implemented** — it is
the vision, not what the package does today. For current behavior, start at
[Getting started](getting-started).

## Available today

The implemented engine already provides:

- Fluent style declarations and property helpers ([Styles](styles))
- Pseudo-class, pseudo-element, and custom states ([States](states))
- Responsive and custom media queries ([Responsive](responsive))
- CSS custom properties
- Deterministic, content-based class names ([How compilation works](compilation))
- Input validation with clear exceptions
- **Config-driven class names** — `class_prefix` and `hash_length` from
  `config/uglyphp.php` now take effect when styles are built through the
  container ([Laravel integration](laravel))
- **A style registry** — a per-request collector that records every style used
  and deduplicates identical styles by content hash
- **A stylesheet compiler** — gathers the collected styles into one CSS document,
  with an `ugly:compile` Artisan command to write it to a file
- **A Blade directive** — `@ugly($style)` registers a style and echoes its class name
- **A Blade component** — `<x-ugly-style>` renders an element with its scoped CSS
- **A Livewire helper** — the optional `HasCssVariables` trait drives CSS custom
  properties from component state (Livewire is not required)
- **Design tokens** — a `TokenSet` resolves dotted keys to literal values
  ([Tokens](tokens))
- **Themes** — dark-mode and RTL variants emitted as scoped blocks
  ([Themes](themes))
- **Recipes** — a fluent builder for parameterized, variant-based styles
  ([Recipes](recipes))

## The vision

UglyPHP is now a **typed design-system engine for Laravel, Blade, and
Livewire** — not just "CSS written in PHP." The engine (fluent styles,
deterministic class names, scoped CSS, a collecting registry, Blade/Livewire
integration, and a tokens/themes/recipes design-system layer) is all implemented.
The remaining work is front-end tooling to make the workflow fast.

None of the items in the phase below exist yet.

## Phase 1 — Tooling and developer experience

Make the workflow fast to build with and easy to debug.

### Vite integration and build commands

Artisan `build`/`watch` commands and a Vite plugin that emit the collected
stylesheet as part of the normal front-end build.

### Debug mode

An opt-in mode that surfaces which styles were registered, the CSS each produced,
and any duplicates collapsed — to make the compile step observable.

## Under consideration

Directions we may explore but have not committed to. These are ideas, not plans.

- A commercial layer on top of the open-source core (a component library, visual
  theme editor, or Figma sync). The core engine and its features above are and
  will remain the open-source project.

## Related

- [Architecture](architecture) — where these pieces would attach
