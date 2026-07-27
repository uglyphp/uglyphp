---
layout: home

hero:
  name: UglyPHP
  text: A PHP-first styling engine for Laravel
  tagline: Write ugly. Ship beautiful.
  image:
    light: /art/uglyphp-mark.png
    dark: /art/uglyphp-mark-dark.png
    alt: UglyPHP
  actions:
    - theme: brand
      text: Get started
      link: /guide/getting-started
    - theme: alt
      text: How it works
      link: /guide/compilation
---

## What is UglyPHP?

UglyPHP lets you define styles in PHP and compiles them into deterministic,
scoped CSS class names. You describe a component's appearance with a fluent
builder, and UglyPHP hands you back a stable class name and the CSS that backs it.

```php
use UglyPHP\Style;

$button = Style::make()
    ->display('inline-flex')
    ->paddingX(16)
    ->paddingY(10)
    ->background('#2563eb')
    ->color('#ffffff')
    ->rounded(8)
    ->hover(fn (Style $style) => $style->background('#1d4ed8'));

$button->className(); // "ugly-09e57530643c"
$button->compile();   // the scoped CSS
```

```css
.ugly-09e57530643c {
    background: #2563eb;
    border-radius: 8px;
    color: #ffffff;
    display: inline-flex;
    padding-block: 10px;
    padding-inline: 16px;
}

.ugly-09e57530643c:hover {
    background: #1d4ed8;
}
```

## What UglyPHP is — and isn't

UglyPHP is a typed, zero-runtime design-system **engine**: it turns a PHP style
definition into a deterministic class name and scoped CSS, collects the styles a
request uses into one deduplicated stylesheet, brings them into your templates
through a Blade directive and component, and layers design tokens, themes, and
recipes on top. It is **not** a prebuilt UI component library or a Tailwind
replacement — it ships no ready-made buttons or cards; you compose your own.

The name is deliberately ironic. UglyPHP is not about writing bad PHP; it's about
staying in PHP while shipping clean, scoped, predictable CSS.

## Development status

UglyPHP is early but real. The engine and design-system layer — fluent styles,
deterministic hashing, scoped class names, states, responsive rules, CSS
compilation, a config-driven class-name generator, a per-request style registry, a
stylesheet compiler (`ugly:compile`), a Blade directive and component, an optional
Livewire helper, and design tokens, themes (dark/RTL), and recipes — are
implemented and tested. The remaining front-end tooling (Vite integration,
build/watch commands, debug mode) is on the [roadmap](/guide/roadmap) and clearly
marked as future work.

## Requirements

- **PHP** `^8.3`
- **Laravel** 12 or 13
- No additional PHP extensions

Ready? Head to [Getting started](/guide/getting-started).
