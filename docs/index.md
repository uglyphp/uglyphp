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

Or reach for a predesigned component and customize it by subclassing:

```blade
<x-ugly-button tone="danger" size="lg">Delete</x-ugly-button>
```

```php
use UglyPHP\Components\Button;
use UglyPHP\Style;

final class BrandButton extends Button
{
    protected function base(Style $style): void
    {
        parent::base($style);   // inherit the shipped design
        $style->rounded(999);   // override what you want
    }
}
```

Then compile every style your application uses into one file:

```bash
php artisan ugly:build
```

## What UglyPHP is

UglyPHP is a typed, zero-runtime design-system **engine** for Laravel. It turns a
PHP style definition into a deterministic class name and scoped CSS, collects the
styles you use into one deduplicated stylesheet, and brings them into your
templates through a Blade directive and component. On top of the engine it adds a
full design-system layer — design tokens, themes (dark mode and RTL), and recipes
— and a set of predesigned components you customize by inheritance.

The name is deliberately ironic. UglyPHP is not about writing bad PHP; it's about
staying in PHP while shipping clean, scoped, predictable CSS.

## What you get

- **Fluent, typed styles** — describe appearance in PHP with full type safety and
  editor autocompletion ([Styles](/guide/styles)).
- **Deterministic, scoped class names** — the same style always produces the same
  content-hashed class and one CSS rule ([How compilation works](/guide/compilation)).
- **States and responsive rules** — hover, focus, pseudo-elements, and media
  queries ([States](/guide/states), [Responsive](/guide/responsive)).
- **A design-system layer** — tokens, themes, and recipes keep values and variants
  consistent ([Tokens](/guide/tokens), [Themes](/guide/themes), [Recipes](/guide/recipes)).
- **Predesigned components** — `<x-ugly-button>`, `<x-ugly-modal>`, and more, each
  a class you subclass to override its design ([Components](/guide/components)).
- **A command-line build** — register style sources and compile your whole
  application's CSS into one file, with `ugly:build`, `ugly:watch`, and a Vite
  plugin ([Building a stylesheet](/guide/build)).
- **Laravel-native integration** — a Blade directive, a component, and an optional
  Livewire helper ([Laravel integration](/guide/laravel)).

## Requirements

- **PHP** `^8.3`
- **Laravel** 12 or 13
- No additional PHP extensions

Ready? Head to [Getting started](/guide/getting-started).
