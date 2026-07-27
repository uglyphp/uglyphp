# Responsive styles

UglyPHP wraps declarations — and their states — in `@media` blocks. See
[Styles](styles) for base declarations and [States](states) for
pseudo-classes.

## Media queries

`media()` takes a query condition and a closure:

```php
use UglyPHP\Style;

Style::make()
    ->display('block')
    ->media('(min-width: 768px)', fn (Style $style) => $style->display('flex'));
```

```css
.ugly-xxxxxxxxxxxx {
    display: block;
}

@media (min-width: 768px) {
    .ugly-xxxxxxxxxxxx {
        display: flex;
    }
}
```

The query is trimmed and rejected if it is empty or contains `{`, `}`, or `;`.
Anything else is used verbatim, so feature and preference queries work too:

```php
Style::make()->media(
    '(prefers-reduced-motion: reduce)',
    fn (Style $style) => $style->transition('none')
);

Style::make()->media(
    '(prefers-color-scheme: dark)',
    fn (Style $style) => $style->background('#0f172a')->color('#e2e8f0')
);
```

## Min-width shorthand

`minWidth()` builds a `(min-width: …)` query. An `int` is treated as pixels; a
`string` is used as given:

```php
Style::make()->minWidth(768, fn (Style $style) => $style->paddingX(24));
// @media (min-width: 768px) { ... }

Style::make()->minWidth('48rem', fn (Style $style) => $style->paddingX(24));
// @media (min-width: 48rem) { ... }
```

## States inside media queries

Unlike `state()`, states declared inside a media closure **are** preserved:

```php
Style::make()
    ->display('block')
    ->minWidth(768, fn (Style $style) => $style
        ->display('flex')
        ->hover(fn (Style $s) => $s->opacity(0.8)));
```

```css
.ugly-xxxxxxxxxxxx {
    display: block;
}

@media (min-width: 768px) {
    .ugly-xxxxxxxxxxxx {
        display: flex;
    }

    .ugly-xxxxxxxxxxxx:hover {
        opacity: 0.8;
    }
}
```

## Merging repeated queries

Calling `media()` twice with the same query merges the declarations (last value
wins per property) rather than emitting two blocks.

## Related

- [Styles](styles) — base declarations
- [States](states) — pseudo-classes and pseudo-elements
- [How compilation works](compilation) — how media blocks are rendered
