# Components

UglyPHP ships a set of **predesigned components** — Button, Text, Modal, Table,
Input, Card, Badge, and Alert — as `<x-ugly-*>` Blade tags. Each is a typed PHP
class you can **subclass to override its design**: inherit what you want, change
what you don't.

## Using a component

```blade
<x-ugly-button tone="danger" size="lg">Delete</x-ugly-button>

<x-ugly-alert tone="success">Saved.</x-ugly-alert>

<x-ugly-badge tone="warning">Pending</x-ugly-badge>

<x-ugly-card elevation="floating">
    <x-ugly-text variant="h2">Title</x-ugly-text>
    <x-ugly-text>Body copy.</x-ugly-text>
</x-ugly-card>
```

Each component registers its own scoped CSS — collected and deduplicated through
the same content hash as every UglyPHP style — and emits a `<style>` block, so it
works standalone and in a full [build](build).

### The catalog

| Tag | Variants | Renders |
| --- | --- | --- |
| `<x-ugly-button>` | `tone` (primary/secondary/danger/ghost), `size` (sm/md/lg) | `<button>` |
| `<x-ugly-text>` | `variant` (h1/h2/h3/body/caption) | semantic tag |
| `<x-ugly-modal>` | `size` (sm/md/lg) | CSS-only dialog |
| `<x-ugly-table>` | `density` (default/compact/striped) | `<table>` |
| `<x-ugly-input>` | `size` (sm/md/lg), `as` (input/textarea) | `<input>`/`<textarea>` |
| `<x-ugly-card>` | `elevation` (flat/raised/floating) | `<div>` |
| `<x-ugly-badge>` | `tone` (neutral/info/success/warning/danger) | `<span>` |
| `<x-ugly-alert>` | `tone` (info/success/warning/error) | `<div>` |

## Live preview

Every preview below is the **real, compiled output** of the component — the same
HTML and scoped CSS UglyPHP produces. Switch between the Blade you write and the
CSS it generates.

### Button

<ComponentPreview component="button" />

### Badge

<ComponentPreview component="badge" />

### Alert

<ComponentPreview component="alert" />

### Text

<ComponentPreview component="text" />

### Card

<ComponentPreview component="card" />

### Input

<ComponentPreview component="input" />

### Table

<ComponentPreview component="table" />

### Modal

The preview shows the modal's panel. In a page it sits inside a full-screen
overlay that a hidden checkbox toggles.

<ComponentPreview component="modal" />

## The modal is JavaScript-free

`<x-ugly-modal>` opens and closes with pure CSS (a hidden checkbox), so it needs
no Alpine or Livewire:

```blade
<x-ugly-modal id="confirm" title="Delete this?">
    This cannot be undone.
    <x-slot:trigger>Delete…</x-slot:trigger>
</x-ugly-modal>
```

The `trigger` slot becomes the button that opens it; clicking the backdrop closes
it.

## Customizing by inheritance

Every component is a class extending `UglyPHP\Components\UglyComponent`. To change
a design, **subclass it**, call the parent seam to inherit, then override:

```php
namespace App\View\Components;

use UglyPHP\Components\Button;
use UglyPHP\Style;

final class BrandButton extends Button
{
    protected function base(Style $style): void
    {
        parent::base($style);        // inherit Button's base design
        $style->rounded(999);        // override: fully pill-shaped
    }

    protected function variants(): array
    {
        $variants = parent::variants();
        // Replace just the primary tone; the others stay inherited.
        $variants['tone']['primary'] = fn (Style $s) => $s->background('#111827')->color('#fff');

        return $variants;
    }
}
```

The seams you can override:

| Method | Purpose |
| --- | --- |
| `base(Style $style)` | Always-applied styles. Call `parent::base()` to inherit. |
| `variants(): array` | Named variant groups (`group => [option => Closure]`). |
| `defaultVariants(): array` | The option chosen when the tag omits one. |
| `tag(): string` | The HTML element to render. |

### Swapping the tag to your subclass

Point the component's alias at your class in `config/uglyphp.php`:

```php
'components' => [
    'button' => App\View\Components\BrandButton::class,
    // …the rest keep their defaults
],
```

Now every `<x-ugly-button>` in your app renders your design — no template
changes. (You can also rebind in a service provider's `boot()` with
`Blade::component(BrandButton::class, 'ugly-button')`.)

## Getting a component's Style directly

Need the underlying `Style` (for `@ugly`, or to inspect the CSS)? Resolve the
component and call `styleFor()`:

```php
use UglyPHP\Components\Button;
use UglyPHP\StyleFactory;

$style = (new Button)->styleFor(app(StyleFactory::class), ['tone' => 'danger']);
```

## Components in the build

`ugly:build` collects the **entire kit** — every component, every variant
combination — via a bundled `ComponentStyleSource`, so a built stylesheet is
complete regardless of which pages rendered. Deduplication still applies, so
shared declarations are written once. Point a component's alias at a subclass and
the build emits *your* design instead. See [Building a stylesheet](build).

## Related

- [Recipes](recipes) — the base/variant primitive components are built on
- [Tokens](tokens) & [Themes](themes) — values and dark/RTL variants
- [Building a stylesheet](build) — how component CSS is compiled offline
