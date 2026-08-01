# Getting started

UglyPHP is a PHP-first styling engine for Laravel. You describe styles with a
fluent PHP builder and get back a deterministic, scoped CSS class name plus the
CSS that backs it.

> This page is the fastest path from install to your first compiled style. For
> the full API surface, browse the guide in the sidebar.

## Install

```bash
composer require uglyphp/uglyphp
```

The service provider is auto-discovered — no manual registration needed.

**Requirements:** PHP `^8.3` and Laravel 12 or 13. No extra PHP extensions.

## Publish the config (optional)

```bash
php artisan vendor:publish --tag=uglyphp-config
```

This copies `config/uglyphp.php` into your app.

> `class_prefix` and `hash_length` take effect for styles built through the
> container (the `Ugly` facade / `StyleFactory`). The direct `Style::make()` path
> is framework-free and always uses the defaults (`ugly-`, `12`). See
> [Laravel integration](laravel).

## Your first style

```php
use UglyPHP\Style;

$badge = Style::make()
    ->display('inline-flex')
    ->paddingX(8)
    ->paddingY(2)
    ->background('#e2e8f0')
    ->rounded(9999);

echo $badge->className(); // e.g. "ugly-…"
echo $badge->compile();
```

`compile()` returns:

```css
.ugly-xxxxxxxxxxxx {
    background: #e2e8f0;
    border-radius: 9999px;
    display: inline-flex;
    padding-block: 2px;
    padding-inline: 8px;
}
```

Numeric values on dimensional helpers (`paddingX`, `rounded`, …) become pixels
automatically. Pass a string when you want a different unit.

## Applying it in Blade

In a Laravel app, the `@ugly` directive registers the style and prints its class
name in one step:

```blade
<span class="@ugly($badge)">New</span>
```

Or render a self-contained element with its scoped CSS via the component:

```blade
<x-ugly-style :style="$badge" as="span">New</x-ugly-style>
```

Outside Laravel — or when you want to render it yourself — pass the class name
and CSS to the view directly:

```blade
<style>{!! $badge->compile() !!}</style>
<span class="{{ $badge->className() }}">New</span>
```

See [Laravel integration](laravel) for the directive, component, Livewire helper,
and collecting a whole request's CSS into one stylesheet.

## Predesigned components

UglyPHP ships components you can drop straight into a template:

```blade
<x-ugly-button tone="primary" size="lg">Save</x-ugly-button>
<x-ugly-alert tone="success">Saved.</x-ugly-alert>
<x-ugly-badge tone="warning">Pending</x-ugly-badge>
```

Each is a class you can subclass to change its design — inherit what you want,
override the rest:

```php
use UglyPHP\Components\Button;
use UglyPHP\Style;

final class BrandButton extends Button
{
    protected function base(Style $style): void
    {
        parent::base($style);   // inherit the shipped design
        $style->rounded(999);   // override
    }
}
```

Point the component's alias at your class in `config/uglyphp.php` and every
`<x-ugly-button>` renders your design. See [Components](components).

## Building one stylesheet

For production, compile every style your application uses into a single file.
Register your style sources in `config/uglyphp.php`:

```php
'sources' => [
    App\Styles\ButtonStyles::class,
    fn ($factory) => $factory->make()->color('#111827')->register(),
],
```

Then run the build:

```bash
php artisan ugly:build          # writes resources/css/ugly.css
php artisan ugly:watch          # rebuild on change during development
```

A bundled Vite plugin wires the build into your front-end pipeline. See
[Building a stylesheet](build).

## Where to next

- [Styles](styles) — every property helper, units, variables
- [States](states) — hover, focus, pseudo-elements, custom states
- [Responsive](responsive) — media queries and breakpoints
- [Components](components) — the predesigned component kit
- [Building a stylesheet](build) — `ugly:build`, `ugly:watch`, and Vite
- [How compilation works](compilation) — how hashing and CSS output work
- [Architecture](architecture) — the classes behind the engine
- [Roadmap](roadmap) — what is planned but not yet built
