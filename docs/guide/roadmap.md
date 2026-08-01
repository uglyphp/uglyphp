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
- **A CLI build** — register style sources and run `ugly:build` to compile a full
  application stylesheet from the command line, `ugly:watch` to rebuild on change,
  and a bundled Vite plugin to wire it into the front-end build
  ([Building a stylesheet](build))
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
- **A component kit** — predesigned `<x-ugly-*>` components (Button, Text, Modal,
  Table, Input, Card, Badge, Alert) that you customize by subclassing and
  overriding, collected into the build automatically ([Components](components))
- **An application blueprint** — a `DesignSystem` base class, a `RouteStyleSource`
  that builds a whole site from its pages, and an `ugly:install` scaffold, so a new
  app starts from a working, opinionated structure ([The blueprint](blueprint))

## The vision

UglyPHP is a **typed design-system engine for Laravel, Blade, and Livewire**. The
engine — fluent styles, deterministic class names, scoped CSS, a collecting
registry, Blade and Livewire integration, a tokens/themes/recipes design-system
layer, a predesigned component kit, and a command-line build with a Vite plugin —
is all implemented. The remaining work sharpens the developer experience.

None of the items in the phase below exist yet.

## Phase 1 — Developer experience

Make the workflow easier to debug and reason about.

### Debug mode

An opt-in mode that surfaces which styles were registered, the CSS each produced,
and any duplicates collapsed — to make the compile step observable.

## Under consideration

Directions we may explore but have not committed to. These are ideas, not plans.

- A commercial layer on top of the open-source core (an expanded component
  library, visual theme editor, or Figma sync). The core engine and its features
  above — including the open-source [component kit](components) — are and will
  remain the open-source project.

## Related

- [Architecture](architecture) — where these pieces would attach
