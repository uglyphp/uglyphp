# States

States are pseudo-class and pseudo-element rules attached to a style. Each takes
a closure that receives a nested `Style`. See [Styles](styles) for the
base declarations and [Responsive](responsive) for states inside media
queries.

## Pseudo-classes

Helpers for the common pseudo-classes:

| Helper | Selector |
| --- | --- |
| `hover()` | `:hover` |
| `focus()` | `:focus` |
| `focusVisible()` | `:focus-visible` |
| `active()` | `:active` |
| `disabled()` | `:disabled` |

```php
use UglyPHP\Style;

Style::make()
    ->background('#2563eb')
    ->hover(fn (Style $style) => $style->background('#1d4ed8'))
    ->focusVisible(fn (Style $style) => $style->shadow('0 0 0 3px #93c5fd'));
```

States are emitted in sorted order (by selector), not in the order you call
them, so `:focus-visible` appears before `:hover` below:

```css
.ugly-xxxxxxxxxxxx {
    background: #2563eb;
}

.ugly-xxxxxxxxxxxx:focus-visible {
    box-shadow: 0 0 0 3px #93c5fd;
}

.ugly-xxxxxxxxxxxx:hover {
    background: #1d4ed8;
}
```

## Pseudo-elements

`before()` and `after()` target `::before` and `::after`:

```php
Style::make()->before(
    fn (Style $style) => $style->property('content', '""')->display('block')
);
```

```css
.ugly-xxxxxxxxxxxx::before {
    content: "";
    display: block;
}
```

## Custom states

For anything without a helper, use `state()` with the raw selector:

```php
Style::make()->state(
    ':focus-within',
    fn (Style $style) => $style->shadow('0 0 0 3px rgb(37 99 235 / 25%)')
);
```

```php
Style::make()->state(
    '::placeholder',
    fn (Style $style) => $style->color('#94a3b8')
);
```

### Allowed selectors

The selector must start with one or two colons, then an identifier, with an
optional parenthesized argument:

- Valid: `:hover`, `:focus-visible`, `:nth-child(2n)`, `::before`, `::placeholder`
- Invalid: `.card`, `> span`, `[disabled]`, `:hover .icon`

An invalid selector throws `InvalidArgumentException`
(see [Error handling](errors)).

### Limitation: no nested states inside `state()`

Only the nested style's top-level declarations are captured. Any state you
declare *inside* a `state()` closure is discarded:

```php
// The inner ->hover(...) is ignored — only color is kept for :focus.
Style::make()->state(':focus', fn (Style $style) => $style
    ->color('red')
    ->hover(fn (Style $s) => $s->color('blue')));
```

Nesting a state inside a **media** closure is supported — see
[Responsive](responsive).

## Duplicate declarations in a state

Last value wins, just like base declarations:

```php
Style::make()->hover(fn (Style $style) => $style->color('red')->color('blue'));
// .ugly-…:hover { color: blue; }
```

## Related

- [Styles](styles) — base declarations and helpers
- [Responsive](responsive) — media queries and responsive states
- [How compilation works](compilation) — how states are emitted
