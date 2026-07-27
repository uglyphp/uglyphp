# Styles

This page covers declaring properties, the fluent helpers, automatic units, and
CSS variables. For pseudo-classes and pseudo-elements see [States](states);
for media queries see [Responsive](responsive).

## Creating a style

```php
use UglyPHP\Style;

$style = Style::make();
```

`Style::make()` returns a fresh, chainable builder. Every method returns the
same instance.

## Generic properties

`property()` sets any CSS property:

```php
Style::make()->property('letter-spacing', '0.05em');
```

Property names are trimmed, validated against a CSS-identifier pattern, and
**lowercased**. Values are trimmed and rejected if they contain a null byte,
`;`, `{`, or `}`. See [Error handling](errors).

## Fluent property helpers

Each helper wraps `property()` for a specific CSS property:

| Helper | CSS property | Auto `px`? |
| --- | --- | --- |
| `display($value)` | `display` | no |
| `color($value)` | `color` | no |
| `background($value)` | `background` | no |
| `alignItems($value)` | `align-items` | no |
| `justifyContent($value)` | `justify-content` | no |
| `flexDirection($value)` | `flex-direction` | no |
| `fontSize($value)` | `font-size` | yes |
| `fontWeight($value)` | `font-weight` | no |
| `width($value)` | `width` | yes |
| `height($value)` | `height` | yes |
| `gap($value)` | `gap` | yes |
| `padding($value)` | `padding` | yes |
| `paddingX($value)` | `padding-inline` | yes |
| `paddingY($value)` | `padding-block` | yes |
| `margin($value)` | `margin` | yes |
| `rounded($value)` | `border-radius` | yes |
| `border($value)` | `border` | no |
| `shadow($value)` | `box-shadow` | no |
| `cursor($value)` | `cursor` | no |
| `opacity($value)` | `opacity` | no |
| `transition($value)` | `transition` | no |

Anything without a dedicated helper is available through `property()`.

## Numeric values and automatic units

Helpers marked "auto `px`" append `px` to `int`/`float` values. A `string` is
used exactly as given:

```php
Style::make()->width(320);    // width: 320px;
Style::make()->width('50%');  // width: 50%;
Style::make()->gap(1.5);      // gap: 1.5px;   (use '1.5rem' for rem)
```

## Unitless properties

`fontWeight` and `opacity` never add a unit:

```php
Style::make()->fontWeight(700)->opacity(0.5);
```

```css
.ugly-xxxxxxxxxxxx {
    font-weight: 700;
    opacity: 0.5;
}
```

## CSS variables

`variable()` declares a custom property and adds the `--` prefix for you:

```php
Style::make()
    ->variable('brand-color', '#2563eb')
    ->background('var(--brand-color)');
```

```css
.ugly-xxxxxxxxxxxx {
    --brand-color: #2563eb;
    background: var(--brand-color);
}
```

> **Limitation.** Names are lowercased, so `variable('brandColor', …)` becomes
> `--brandcolor`. Use kebab-case.

## Duplicate properties

The last value for a property wins — declarations are stored by key:

```php
Style::make()->color('red')->color('blue'); // color: blue;
```

## Related

- [States](states) — hover, focus, pseudo-elements, custom states
- [Responsive](responsive) — media queries
- [How compilation works](compilation) — how the CSS is produced
