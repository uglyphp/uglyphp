# Recipes

A recipe is a reusable, parameterized style: a **base** plus named **variant
groups**, resolved to a single `Style`. It is the pattern behind a button with
`tone` and `size` variants, defined once and reused with type-safe selections.

Because a recipe resolves to an ordinary `Style`, its output deduplicates through
the registry hash — the same selection always yields the same class name and one
CSS rule.

## Defining a recipe

```php
use UglyPHP\Recipes\Recipe;
use UglyPHP\Style;

$button = Recipe::make()
    ->base(fn (Style $s) => $s
        ->display('inline-flex')
        ->rounded(8)
        ->paddingX(16)
        ->paddingY(10))
    ->variant('tone', [
        'primary' => fn (Style $s) => $s->background('#6d4aff')->color('#fff'),
        'danger' => fn (Style $s) => $s->background('#dc2626')->color('#fff'),
    ])
    ->variant('size', [
        'sm' => fn (Style $s) => $s->fontSize(14),
        'lg' => fn (Style $s) => $s->fontSize(18),
    ])
    ->defaults(['tone' => 'primary', 'size' => 'sm']);
```

## Resolving a variant

```php
$danger = $button->resolve(['tone' => 'danger', 'size' => 'lg']); // a Style

echo $danger->className();
echo $danger->compile();
```

Unspecified groups fall back to `defaults()`. Selecting an unknown group or option
throws `InvalidArgumentException` — recipes fail loud rather than silently ignore
a typo.

## With tokens

Variant closures can read from a [token set](tokens), keeping values consistent
across recipes:

```php
$button = Recipe::make()
    ->base(fn (Style $s) => $s->rounded($tokens->resolve('radius.md')))
    ->variant('tone', [
        'primary' => fn (Style $s) => $s->background($tokens->resolve('color.primary')),
    ]);
```

## With Blade

Resolve a recipe straight into the `@ugly` directive:

```blade
<button class="@ugly($button->resolve(['tone' => 'danger']))">Delete</button>
```

## Limitation: nested states inside variants

A variant closure may declare states (`->hover(...)`) directly. However, nesting a
state *inside another state* is not preserved by the engine today — see the note
in [States](states). Keep variant states flat.

## Related

- [Tokens](tokens) — values recipes read from
- [Themes](themes) — dark mode and RTL
- [Laravel integration](laravel) — the `@ugly` directive
