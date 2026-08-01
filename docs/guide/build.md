# Building a stylesheet

UglyPHP compiles a whole application's CSS into **one deduplicated file** from
the command line: write styles alongside your components, run one build, ship one
stylesheet.

## How the build finds your styles

UglyPHP styles are **typed PHP** — `->paddingX(16)`, closures, recipes — so the
build does not read your files as text. Instead it **runs** your style code and
collects exactly what it compiles to. Dynamic values work without special
handling, and deduplication is exact because every style is keyed by its content
hash.

You tell UglyPHP which code produces your styles by registering **style
sources**.

## Registering sources

The simplest source for a whole site is `RouteStyleSource`, which renders your
pages so every style they use is collected — no per-feature source classes to
write:

```php
use UglyPHP\Registry\RouteStyleSource;

'sources' => [
    RouteStyleSource::routes(['home', 'services', 'about', 'contact']),
],
```

See [The blueprint](blueprint) for the full page-based workflow. For finer
control, a source is also either a **callable** that receives the `StyleFactory`,
or a **class-string** implementing `UglyPHP\Contracts\StyleSource`. List them in
`config/uglyphp.php`:

```php
'sources' => [
    App\Styles\ButtonStyles::class,
    fn ($factory) => $factory->make()->color('#111827')->register(),
],
```

A class source declares the styles a feature uses:

```php
namespace App\Styles;

use UglyPHP\Contracts\StyleSource;
use UglyPHP\StyleFactory;

final class ButtonStyles implements StyleSource
{
    public function register(StyleFactory $factory): void
    {
        $factory->make()->background('#6d4aff')->color('#fff')->rounded(8)->register();
        $factory->make()->background('#dc2626')->color('#fff')->rounded(8)->register();
    }
}
```

Class sources are resolved from the container, so they may type-hint their own
dependencies. You can also register sources at runtime from a service provider:

```php
use UglyPHP\Facades\Ugly;

Ugly::sources([App\Styles\ButtonStyles::class]);
```

## The `ugly:build` command

```bash
php artisan ugly:build
```

This flushes the registry, runs every registered source, and writes the
deduplicated result to the path in `config('uglyphp.build.output')`
(`resources/css/ugly.css` by default). Override it per run:

```bash
php artisan ugly:build --output=public/build/ugly.css
```

It reports what it wrote:

```
Wrote 2 style(s) (184 bytes) to /app/resources/css/ugly.css
```

> `ugly:build` is the full "collect from sources, then compile" entry point.
> The older [`ugly:compile`](laravel#the-ugly-compile-command) compiles only what
> is already in the registry (e.g. after a request) and does not run sources.

## Watching for changes

During development, rebuild automatically as you edit:

```bash
php artisan ugly:watch
```

It fingerprints the paths in `config('uglyphp.build.watch')` (`app` and
`resources` by default) and rebuilds when any of them change. Tune the poll
interval with `--interval` and stop with `Ctrl-C`. No external file-watcher is
required.

## Vite integration

The bundled Vite plugin runs `ugly:build` when the dev server starts and after
relevant file changes, so the compiled stylesheet flows through your normal
asset pipeline:

```js
// vite.config.js
import { defineConfig } from 'vite';
import ugly from 'uglyphp';

export default defineConfig({
  plugins: [ugly()],
});
```

Options:

| Option | Default | Purpose |
| --- | --- | --- |
| `php` | `"php"` | PHP binary to invoke |
| `artisan` | `["artisan"]` | Artisan entry arguments |
| `output` | *(config)* | Passed through as `--output` |
| `watch` | `/\.(php\|blade\.php)$/` | Files whose changes trigger a rebuild |

Import the compiled `ugly.css` from your app entry (or reference it in your
layout); Vite bundles and hot-reloads it as part of your normal front-end build.

## Configuration reference

```php
'build' => [
    'output' => 'resources/css/ugly.css', // where ugly:build writes
    'watch' => ['app', 'resources'],      // what ugly:watch fingerprints
],
```

Paths are relative to the application base path (absolute paths are used
as-is).

## Related

- [Laravel integration](laravel) — the registry, `@ugly`, and `ugly:compile`
- [How compilation works](compilation) — why class names are stable
- [Recipes](recipes) — parameterized styles that a single source can expand
