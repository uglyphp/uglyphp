<?php

declare(strict_types=1);

namespace UglyPHP\Tokens;

use Closure;
use UglyPHP\Contracts\Theme;
use UglyPHP\Contracts\TokenResolver;
use UglyPHP\Style;

/**
 * Applies theme-aware declarations to a Style.
 *
 * Because tokens are literal values, dark mode and RTL are emitted as scoped
 * blocks that re-declare the affected properties with the alternate theme's
 * values:
 *  - dark(...) → @media (prefers-color-scheme: dark) { … }
 *  - rtl(...)  → [dir=rtl] { … }
 *
 * Each closure receives the relevant TokenResolver so declarations read their
 * values from the matching set:
 *
 *     Themed::for($theme)->apply($style,
 *         base: fn (Style $s, TokenResolver $t) => $s->background($t->resolve('color.bg')),
 *         dark: fn (Style $s, TokenResolver $t) => $s->background($t->resolve('color.bg')),
 *     );
 */
final readonly class Themed
{
    private function __construct(
        private Theme $theme,
    ) {}

    public static function for(Theme $theme): self
    {
        return new self($theme);
    }

    /**
     * Apply base declarations (always) plus optional dark/RTL scoped blocks.
     *
     * @param  Closure(Style, TokenResolver): mixed  $base
     * @param  (Closure(Style, TokenResolver): mixed)|null  $dark
     * @param  (Closure(Style, TokenResolver): mixed)|null  $rtl
     */
    public function apply(Style $style, Closure $base, ?Closure $dark = null, ?Closure $rtl = null): Style
    {
        $base($style, $this->theme->tokens());

        $darkTokens = $this->theme->dark();
        if ($dark !== null && $darkTokens !== null) {
            $style->media(
                '(prefers-color-scheme: dark)',
                static fn (Style $nested) => $dark($nested, $darkTokens),
            );
        }

        $rtlTokens = $this->theme->rtl();
        if ($rtl !== null && $rtlTokens !== null) {
            $style->state(
                '[dir=rtl]',
                static fn (Style $nested) => $rtl($nested, $rtlTokens),
            );
        }

        return $style;
    }
}
