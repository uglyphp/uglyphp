# Architecture

UglyPHP is a small set of focused classes. `Style` is the only class you call
directly; the rest are internal collaborators driven by the compilation
pipeline described in [How compilation works](compilation).

## Classes

| Class | Responsibility |
| --- | --- |
| `UglyPHP\Style` | Fluent builder and public entry point. Collects declarations, states, and media; exposes `definition()`, `hash()`, `className()`, `compile()`. |
| `UglyPHP\StyleDefinition` | Immutable value object holding normalized `declarations`, `states`, and `media`. Provides `toArray()` and `isEmpty()`. |
| `UglyPHP\Compilation\StyleNormalizer` | Sorts every level of a definition by key so output is deterministic. |
| `UglyPHP\Compilation\StyleHasher` | Serializes a definition to JSON and hashes it with SHA-256. |
| `UglyPHP\Compilation\ClassNameGenerator` | Builds the scoped class name (`prefix` + first `hashLength` hex chars). |
| `UglyPHP\Compilation\CssCompiler` | Renders a definition into scoped CSS, including `@media` blocks. |
| `UglyPHP\Support\CssPropertyValidator` | Validates and lowercases property names. |
| `UglyPHP\Support\CssValueValidator` | Rejects values containing null bytes, `;`, `{`, or `}`. |
| `UglyPHP\Support\CssSelectorValidator` | Validates pseudo-class/element state selectors. |
| `UglyPHP\Support\MediaQueryValidator` | Validates media query conditions. |
| `UglyPHP\Exceptions\InvalidCssProperty` | Thrown for an invalid property name. |
| `UglyPHP\Exceptions\InvalidCssValue` | Thrown for an unsafe value. |
| `UglyPHP\UglyPHPServiceProvider` | Merges and publishes config; binds the engine into the container; registers the directive, components, and commands. |

### Collection and build

| Class | Responsibility |
| --- | --- |
| `UglyPHP\StyleFactory` | Container-aware entry point. Builds styles wired with config and the request registry; registers style sources. |
| `UglyPHP\Registry\StyleRegistry` | Per-request collection of used styles, keyed by content hash so identical styles collapse to one entry. |
| `UglyPHP\Compilation\StylesheetCompiler` | Aggregates the registry into one stylesheet; writes it to a file. |
| `UglyPHP\Registry\StyleSourceCollector` | Runs the registered style sources into the registry so a full build can be produced offline. |
| `UglyPHP\Contracts\StyleSource` | A class that builds and registers styles for the build to collect. |
| `UglyPHP\Console\BuildStylesheetCommand` | `ugly:build` — runs the sources and compiles them to one file. |
| `UglyPHP\Console\WatchStylesheetCommand` | `ugly:watch` — rebuilds when watched paths change. |
| `UglyPHP\Console\CompileStylesheetCommand` | `ugly:compile` — compiles whatever is already in the registry. |

### Components

| Class | Responsibility |
| --- | --- |
| `UglyPHP\Components\UglyComponent` | Base class for predesigned components. Turns `base()`/`variants()` seams into a resolved, registered `Style`; the inherit-and-override surface. |
| `UglyPHP\Components\Button` … `Alert` | The shipped components, each overriding the base seams. |
| `UglyPHP\Components\ComponentStyleSource` | Enumerates every component and variant so the build collects the whole kit. |

### Laravel integration

| Class | Responsibility |
| --- | --- |
| `UglyPHP\Facades\Ugly` | Facade over `StyleFactory` (`make()`, `registry()`, `sources()`). |
| `UglyPHP\Blade\BladeStyleDirective` | Runtime target for `@ugly(...)`. |
| `UglyPHP\View\Components\StyleComponent` | The `<x-ugly-style>` component. |
| `UglyPHP\Livewire\HasCssVariables` | Optional trait driving CSS custom properties from component state. |

### Design system

| Class | Responsibility |
| --- | --- |
| `UglyPHP\Tokens\TokenSet` | Resolves dotted token keys to literal values. |
| `UglyPHP\Tokens\ThemeManager` / `Theme` | Registered themes and their dark/RTL token sets. |
| `UglyPHP\Recipes\Recipe` | Base-plus-variants builder that resolves to a `Style`. |

## How they fit together

```
Style (builder)
  ├─ CssPropertyValidator / CssValueValidator   (on each property())
  ├─ CssSelectorValidator                        (on each state())
  ├─ MediaQueryValidator                         (on each media())
  ├─ StyleNormalizer  → StyleDefinition          (definition())
  ├─ StyleHasher                                 (hash())
  ├─ ClassNameGenerator                          (className())
  └─ CssCompiler                                 (compile())
```

`Style` instantiates its collaborators with default constructor arguments, so
there is no container wiring required for the engine itself.

## Design notes

- **Immutability of the definition.** `StyleDefinition` is a `readonly` value
  object. Once normalized it does not change, which is what makes hashing and
  compilation reproducible.
- **Validation happens at call time.** Invalid input throws where you set it, not
  at compile time — failures point at the offending builder call.
- **`ClassNameGenerator` is configurable by construction.** Its `prefix` and
  `hashLength` are constructor parameters. The pure `Style::make()` path builds it
  with the defaults (`ugly-`, `12`), while styles built through the container
  (`StyleFactory` / `Style::configured()`) receive a generator wired from
  `class_prefix` and `hash_length` in `config/uglyphp.php` — see
  [Laravel integration](laravel).

## Related

- [How compilation works](compilation) — the pipeline in detail
- [Roadmap](roadmap) — planned additions
