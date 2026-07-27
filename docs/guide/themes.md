# Themes

A theme is a token set with optional **dark-mode** and **RTL** overrides. Since
tokens resolve to literal values ([Tokens](tokens)), a theme does not swap runtime
variables — instead, dark and RTL are emitted as **scoped blocks** that
re-declare the affected properties with the alternate theme's literal values.

- Dark → `@media (prefers-color-scheme: dark) { … }`
- RTL → `[dir=rtl] { … }`

## Defining a theme

```php
use UglyPHP\Tokens\Theme;
use UglyPHP\Tokens\TokenSet;

$theme = Theme::make(
    'default',
    TokenSet::make(['color' => ['bg' => '#ffffff', 'fg' => '#0b1220']]),
    dark: TokenSet::make(['color' => ['bg' => '#0b1220', 'fg' => '#e8eaf2']]),
    rtl: TokenSet::make(['space' => ['start' => '16px']]),
);
```

## Applying a theme to a style

`Themed` applies a base declaration (always) plus optional dark/RTL blocks. Each
closure receives the matching `TokenResolver`, so declarations read from the
correct set:

```php
use UglyPHP\Contracts\TokenResolver;
use UglyPHP\Style;
use UglyPHP\Tokens\Themed;

$style = Style::make();

Themed::for($theme)->apply(
    $style,
    base: fn (Style $s, TokenResolver $t) => $s
        ->background($t->resolve('color.bg'))
        ->color($t->resolve('color.fg')),
    dark: fn (Style $s, TokenResolver $t) => $s
        ->background($t->resolve('color.bg'))
        ->color($t->resolve('color.fg')),
    rtl: fn (Style $s, TokenResolver $t) => $s
        ->paddingX($t->resolve('space.start')),
);
```

```css
.ugly-xxxxxxxxxxxx {
    background: #ffffff;
    color: #0b1220;
}

.ugly-xxxxxxxxxxxx[dir=rtl] {
    padding-inline: 16px;
}

@media (prefers-color-scheme: dark) {
    .ugly-xxxxxxxxxxxx {
        background: #0b1220;
        color: #e8eaf2;
    }
}
```

If the theme has no `dark`/`rtl` token set, those blocks are skipped even when you
pass the closures.

## In Laravel

Define themes in config and resolve the active one through `ThemeManager`:

```php
// config/uglyphp.php
'themes' => [
    'brand' => [
        'tokens' => ['color' => ['bg' => '#ffffff']],
        'dark' => ['color' => ['bg' => '#0b1220']],
        'rtl' => [],
    ],
],
'default_theme' => 'brand',
```

```php
use UglyPHP\Tokens\ThemeManager;

$theme = app(ThemeManager::class)->active();
app(ThemeManager::class)->use('brand'); // switch the active theme for the request
```

## Related

- [Tokens](tokens) — the values a theme is built from
- [Recipes](recipes) — parameterized styles
- [Responsive](responsive) — how media queries compile
