# Error handling

Invalid input throws immediately, at the point you call the builder — failures
point at the offending call, not at compile time. See [Styles](styles) and
[States](states) for the rules each validator enforces.

## Invalid property name

`UglyPHP\Exceptions\InvalidCssProperty` (extends `InvalidArgumentException`).
Names must match a CSS identifier (or a `--custom` property); anything with
disallowed characters is rejected:

```php
Style::make()->property('color;display', 'block');
// InvalidCssProperty: Invalid CSS property name [color;display].
```

## Unsafe value

`UglyPHP\Exceptions\InvalidCssValue` (extends `InvalidArgumentException`). Values
may not contain null bytes, `;`, `{`, or `}`, which prevents breaking out of a
declaration:

```php
Style::make()->property('color', 'red; display:block');
// InvalidCssValue: CSS values cannot contain null bytes, braces, or
// declaration terminators.
```

## Invalid state selector

`InvalidArgumentException`. The selector must be a pseudo-class or pseudo-element
form:

```php
Style::make()->state('.card', fn ($s) => $s->color('red'));
// InvalidArgumentException: Invalid CSS state selector [.card].
```

## Invalid media query

`InvalidArgumentException`. Empty queries or queries containing `{`, `}`, or `;`
are rejected:

```php
Style::make()->media('', fn ($s) => $s->color('red'));
// InvalidArgumentException: Invalid media query [].
```

## A note on lenience

Values are otherwise unopinionated — an empty string value is accepted, and it is
your responsibility to pass CSS that is valid in context. UglyPHP guards against
injection and structural breakage, not against every semantically invalid value.

## Related

- [Styles](styles) — declarations and validation rules
- [States](states) — selector rules
- [Responsive](responsive) — media query rules
