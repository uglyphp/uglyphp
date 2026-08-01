# The blueprint

UglyPHP is more than an engine and a component kit — it has an opinionated way to
structure an application so styling stays in typed PHP, views stay logic-free, and
the whole site compiles to one stylesheet. This page is that blueprint.

## Quickstart

```bash
composer require uglyphp/uglyphp
php artisan ugly:install --example
php artisan ugly:build
```

`ugly:install` scaffolds a working starting point:

- `app/Design/AppDesign.php` — your design system, extending UglyPHP's base
- `config/uglyphp.php` — published, ready for your route sources
- with `--example`, a sample controller and logic-free view

Then point the build at your pages and run `ugly:build`.

## The five parts

```
AppDesign (extends DesignSystem)   ← your brand, in typed PHP
        │  produces Style objects
        ▼
Controllers build a view-model      ← data + styles per page
        │  pass to
        ▼
Logic-free Blade views              ← iterate the view-model, @ugly(...)
        │  rendered by
        ▼
RouteStyleSource                    ← collects every page's styles
        │  compiled by
        ▼
ugly:build → one ugly.css           ← the whole site's CSS, deduplicated
```

### 1. The design system

Extend `UglyPHP\Support\DesignSystem`. It provides the layout plumbing —
`container()`, `section()`, `grid()`, `row()`, `stack()`, `center()`, and neutral
type helpers — so you add only your brand:

```php
namespace App\Design;

use UglyPHP\Style;
use UglyPHP\Support\DesignSystem;

final class AppDesign extends DesignSystem
{
    public const BRAND = '#6d4aff';
    public const INK = '#111827';

    public function card(): Style
    {
        return $this->make()
            ->background('#fff')->color(self::INK)
            ->rounded(14)->padding(24)
            ->border('2px solid '.self::INK)
            ->property('box-shadow', '5px 5px 0 0 '.self::INK);
    }
}
```

The base is deliberately **structure-only** — it imposes no palette. Retune a
default by overriding its method:

```php
protected function maxWidth(): string
{
    return '1120px'; // narrower than the 1200px default
}
```

Bind it (or resolve it directly — Laravel autowires the `StyleFactory` it needs):

```php
public function __invoke(AppDesign $design) { /* … */ }
```

### 2. Controllers build a view-model

Each page's controller assembles its **data and its styles** into one array and
hands it to a view. Styling lives in typed PHP, next to the data it decorates:

```php
final class HomeController
{
    public function __invoke(AppDesign $design): View
    {
        return view('home', [
            'services' => [
                ['title' => 'Engineering', 'chip' => $design->chip('#6d4aff')],
                ['title' => 'Platform', 'chip' => $design->chip('#ff5470')],
            ],
            'st' => [
                'section' => $design->section(),
                'grid' => $design->grid(260, 24),
                'card' => $design->card(),
            ],
        ]);
    }
}
```

### 3. Logic-free views

Views contain no `@php` style-building — they iterate the view-model and apply
classes with `@ugly`:

```blade
<section class="@ugly($st['section'])">
    <div class="@ugly($st['grid'])">
        @foreach ($services as $svc)
            <div class="@ugly($st['card'])">
                <span class="@ugly($svc['chip'])"></span>
                <h3>{{ $svc['title'] }}</h3>
            </div>
        @endforeach
    </div>
</section>
```

Shared chrome (nav, footer) can get its styles from a view composer that shares a
pre-built style bag, keeping those partials logic-free too.

### 4. Collect with RouteStyleSource

List the pages that make up your site. `RouteStyleSource` renders them so every
style they use is collected:

```php
// config/uglyphp.php
use UglyPHP\Registry\RouteStyleSource;

'sources' => [
    RouteStyleSource::routes(['home', 'services', 'work', 'about', 'contact']),
],
```

`routes([...])` is the recommended form — you declare exactly which pages
contribute. `RouteStyleSource::all()` sweeps every parameterless GET route
(convenient, heavier). An unknown route name is logged and skipped; a page that
throws is isolated so the rest of the build still succeeds.

### 5. Build one stylesheet

```bash
php artisan ugly:build     # writes public/css/ugly.css
php artisan ugly:watch     # rebuild on change during development
```

Link the output in your layout, and you're done — the whole site's CSS in one
deduplicated file, generated from the styles your pages actually use.

## Why this shape

- **Styles are typed PHP**, so they get autocompletion, refactoring, and type
  checking — and the same value always compiles to the same class.
- **Views are logic-free**, so markup stays readable and designers can work in it.
- **The build runs your real pages**, so what ships is exactly what renders —
  no scanning, no guesswork, exact deduplication.

## A worked example

The blueprint end to end — a multi-page company site styled entirely with
UglyPHP, a `DesignSystem` subclass, `RouteStyleSource`, and logic-free views —
is the pattern these guides are drawn from. Start from `ugly:install --example`
and grow it.

## Related

- [Building a stylesheet](build) — the build commands and Vite plugin
- [Components](components) — the predesigned `<x-ugly-*>` kit
- [Recipes](recipes) — parameterized, variant-based styles
