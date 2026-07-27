# How compilation works

UglyPHP turns a style definition into a deterministic class name and CSS through
a small, fixed pipeline.

```
Style definition
  → normalization        (sort declarations, states, media by key)
  → stable serialization (json_encode of the normalized array)
  → hashing              (SHA-256 of the JSON)
  → scoped class name    (prefix + first 12 hex chars)
  → CSS compilation      (emit scoped rules and media blocks)
```

## 1. Definition

As you call the builder, `Style` collects three keyed arrays: base
`declarations`, `states` (keyed by selector), and `media` (keyed by query, each
holding its own declarations and states). Calling `definition()` runs
normalization and returns an immutable `UglyPHP\StyleDefinition`.

## 2. Normalization

`StyleNormalizer` sorts every level by key using string comparison:
base declarations, the state map and each state's declarations, the media map and
each media block's declarations and nested states. Two builders that differ only
in call order produce identical definitions.

## 3. Serialization and hashing

`StyleHasher` serializes the normalized definition with `json_encode` (using
`JSON_THROW_ON_ERROR`, `JSON_UNESCAPED_SLASHES`, and `JSON_UNESCAPED_UNICODE`)
and hashes the JSON with SHA-256. `hash()` returns the full 64-character digest.

## 4. Class name

`ClassNameGenerator` prefixes `ugly-` and takes the first 12 hex characters of
the hash. `className()` returns the result, e.g. `ugly-09e57530643c`.

> The prefix (`ugly-`) and length (`12`) are hardcoded defaults today. The
> published `config/uglyphp.php` documents the same values but is not yet read by
> the generator. See the [roadmap](roadmap).

## 5. CSS compilation

`CssCompiler` renders, in order:

1. the base rule (`.CLASS { … }`) if there are base declarations,
2. one rule per state (`.CLASS:hover { … }`, `.CLASS::before { … }`),
3. one `@media` block per query, containing the indented base and state rules.

Blocks are separated by blank lines and the output ends with a trailing newline.
An empty style compiles to an empty string.

## Why equivalent styles share a class name

The class name is derived only from the normalized definition. Normalization is
deterministic and the hash is content-based, so any two styles that describe the
same result serialize to identical JSON, hash to the same value, and collapse
onto the same class name. This is what lets identical components across your app
reuse a single class.

```php
use UglyPHP\Style;

$a = Style::make()->color('white')->background('black');
$b = Style::make()->background('black')->color('white');

$a->hash() === $b->hash();           // true
$a->className() === $b->className();  // true
```

## Related

- [Architecture](architecture) — the classes involved
- [Styles](styles) / [States](states) / [Responsive](responsive)
  — what feeds the pipeline
