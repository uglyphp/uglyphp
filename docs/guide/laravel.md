# Laravel integration

UglyPHP registers a service provider through package auto-discovery. It binds the
engine into the container (so config takes effect), provides a per-request style
registry, ships an `ugly:compile` command, and adds a Blade directive, a Blade
component, and an optional Livewire helper — so you can style and collect a
request's CSS entirely from your templates.

## The service provider

`UglyPHP\UglyPHPServiceProvider` is auto-discovered (declared under
`extra.laravel.providers` in `composer.json`). You do not register it manually.

- `register()` merges `config/uglyphp.php`, binds a config-built
  `ClassNameGenerator`, a singleton `StyleRegistry`, the `StyleFactory`, and the
  `StylesheetCompiler`.
- `boot()` registers the `@ugly` directive, the `<x-ugly-style>` component, the
  package views (publishable under the `uglyphp-views` tag), the `uglyphp-config`
  publish tag, and the `ugly:compile` console command.

## Publishing configuration

```bash
php artisan vendor:publish --tag=uglyphp-config
```

This copies `config/uglyphp.php` into your app:

```php
return [
    'class_prefix' => 'ugly-',
    'hash_length' => 12,
];
```

These values now take effect for styles built through the container (via the
`StyleFactory` or `Ugly` facade below). Changing `class_prefix` or `hash_length`
and clearing the config cache changes the generated class names.

> **Scope.** The direct `Style::make()` path always uses the built-in defaults
> (`ugly-`, `12`) — it is deliberately framework-free and never reads config. To
> pick up published config, resolve styles through the container.

## Two ways to build a Style

**1. Direct — framework-free.** `Style::make()` works anywhere, with no container
and no config. Best for quick use, tests, and non-Laravel code:

```php
use UglyPHP\Style;

$card = Style::make()->background('#ffffff')->rounded(12);
$card->className(); // "ugly-…" (built-in defaults)
$card->compile();   // the scoped CSS
```

**2. Container-aware — config + collection.** Resolve the `StyleFactory` (or use
the `Ugly` facade) to get styles wired with your published config and the
request registry:

```php
use UglyPHP\Facades\Ugly;

$card = Ugly::make()
    ->background('#ffffff')
    ->rounded(12)
    ->padding(24)
    ->shadow('0 1px 3px rgb(0 0 0 / 10%)');

$class = $card->register(); // records the style, returns the class name
```

`register()` adds the style to the per-request registry (deduplicated by content
hash) and returns its class name. Styles built with `Style::make()` have no
registry, so their `register()` is a no-op that just returns the class name.

## Collecting a request's CSS

Once styles are registered, compile them all into one stylesheet:

```php
use UglyPHP\Compilation\StylesheetCompiler;
use UglyPHP\Registry\StyleRegistry;

$css = app(StylesheetCompiler::class)->fromRegistry(app(StyleRegistry::class));
```

Render `$css` once in your layout's `<head>`. Identical styles appear only once —
the registry keys by content hash, so the same style used in 50 places is written
one time.

## The `ugly:compile` command

Write the collected stylesheet to a file:

```bash
php artisan ugly:compile --output=public/build/ugly.css
```

With no `--output` it prints to stdout. This command emits whatever was
registered during its own boot. To build a full application stylesheet from the
CLI — by running your registered style sources — use
[`ugly:build`](build), which is the complete build entry point.

## Blade: the `@ugly` directive

`@ugly($style)` registers a style and echoes its scoped class name in one call:

```blade
<button class="@ugly($buttonStyle)">Save</button>
```

The style is added to the request registry (so its CSS is collected once), and
the class name is printed in place. Passing anything other than a `Style` throws
an exception rather than emitting a broken attribute.

## Blade: the `<x-ugly-style>` component

For a self-contained element that carries its own CSS, use the component. It
registers the style, applies the class, and emits a scoped `<style>` block:

```blade
<x-ugly-style :style="$cardStyle" as="section" id="card">
    {{ $slot }}
</x-ugly-style>
```

- `:style` — the `Style` to apply (required).
- `as` — the element tag (defaults to `div`).
- Any other attributes (like `id` above) are forwarded to the element; an extra
  `class` is merged with the scoped class name.

## Livewire: CSS variables from state

Drive CSS custom properties from a Livewire component's state with the
`HasCssVariables` trait. Livewire is **not** a dependency of UglyPHP — the trait
is plain PHP and only useful if you have Livewire installed.

```php
use Livewire\Component;
use UglyPHP\Livewire\HasCssVariables;

class Meter extends Component
{
    use HasCssVariables;

    public int $percent = 40;

    protected function cssVariableState(): array
    {
        return ['meter-fill' => $this->percent.'%'];
    }
}
```

```blade
<div style="{{ $this->cssVariables() }}">
    <span style="width: var(--meter-fill)"></span>
</div>
```

`cssVariables()` renders `--meter-fill: 40%`. Values are validated exactly like
`Style::variable()`, so injection attempts are rejected. You can also build a
declaration string directly with `UglyPHP\Livewire\CssVariables::make([...])`.

## Building a full stylesheet

To compile your whole application's CSS into one file from the CLI, register
**style sources** and run `ugly:build` — see [Building a stylesheet](build). A
bundled Vite plugin wires the build into your normal front-end pipeline.

> **Long-lived workers (Octane/queues).** The registry is a singleton for the
> lifetime of the process. In Octane or long-running workers it will accumulate
> styles across requests — call `app(StyleRegistry::class)->flush()` per request
> until a built-in reset hook lands.

## Related

- [Getting started](getting-started) — install and first style
- [How compilation works](compilation) — why class names are stable
- [Roadmap](roadmap) — planned Laravel conveniences
