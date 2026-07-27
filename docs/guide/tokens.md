# Design tokens

Tokens are named CSS values — colors, spacing, radii — resolved by a dotted key.
A token resolves to its **literal value**, which is baked into the style. Because
the value is literal, a style using a token and the same style written with the
raw value produce the **same class name**.

## Defining a token set

```php
use UglyPHP\Tokens\TokenSet;

$tokens = TokenSet::make([
    'color' => ['primary' => '#6d4aff', 'danger' => '#dc2626'],
    'radius' => ['md' => '8px'],
    'space' => ['4' => 16],
]);
```

## Resolving tokens

```php
$tokens->resolve('color.primary'); // "#6d4aff"
$tokens->resolve('space.4');       // "16"  (numbers are cast to strings)
$tokens->has('color.primary');     // true
$tokens->has('color');             // false — a group, not a leaf value
```

Resolving an undefined key throws `UglyPHP\Exceptions\UnknownToken` — tokens fail
loud rather than emitting a broken value.

## Using tokens in a style

```php
use UglyPHP\Style;

Style::make()
    ->background($tokens->resolve('color.primary'))
    ->rounded($tokens->resolve('radius.md'));
```

```css
.ugly-xxxxxxxxxxxx {
    background: #6d4aff;
    border-radius: 8px;
}
```

This is identical to writing the literals directly — the token layer is a lookup,
not a new kind of declaration. That is what keeps class names deterministic.

## In Laravel

Define tokens in `config/uglyphp.php` and resolve them through the container:

```php
// config/uglyphp.php
'tokens' => [
    'color' => ['primary' => '#6d4aff'],
],
```

```php
use UglyPHP\Contracts\TokenResolver;

$primary = app(TokenResolver::class)->resolve('color.primary');
```

## Tokens are baked, not variables

A resolved token is a literal value, not a `var(--token)` reference. There is no
runtime `:root` variable layer, so tokens cannot be swapped at runtime. Theming
for dark mode and RTL is handled by emitting scoped blocks with alternate literal
values — see [Themes](themes).

## Related

- [Themes](themes) — dark mode and RTL on top of tokens
- [Recipes](recipes) — parameterized styles that read from tokens
- [Styles](styles) — the base builder
