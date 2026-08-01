<?php

declare(strict_types=1);

namespace UglyPHP\Support;

use UglyPHP\Contracts\TokenResolver;
use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * An optional base for an application's design-system class.
 *
 * It carries the layout and typographic *plumbing* every site needs — containers,
 * grids, stacks, rows, spacing, and neutral type helpers — so a project's own
 * class starts with structure in place and adds only its brand: colors, shadows,
 * component surfaces, personality.
 *
 *     final class AppDesign extends DesignSystem
 *     {
 *         public const BRAND = '#6d4aff';
 *
 *         public function button(): Style
 *         {
 *             return $this->make()->background(self::BRAND)->rounded(10)->paddingX(18);
 *         }
 *     }
 *
 * Every primitive is overridable, so a subclass can retune a default (a wider
 * container via maxWidth(), a different base font size) by overriding the method
 * — the same inherit-and-override model the components use. This base is
 * deliberately unopinionated about color: brand decisions stay in the subclass,
 * where they belong.
 */
abstract class DesignSystem
{
    public function __construct(
        protected readonly StyleFactory $factory,
        protected readonly ?TokenResolver $tokens = null,
    ) {}

    /** A fresh, container-built Style. */
    protected function make(): Style
    {
        return $this->factory->make();
    }

    /** A fresh Style for one-off styling in views/controllers. */
    public function raw(): Style
    {
        return $this->factory->make();
    }

    /**
     * Resolve a design token by dotted key (e.g. "color.primary"). Requires a
     * TokenResolver to have been injected.
     */
    public function token(string $key): string
    {
        if ($this->tokens === null) {
            throw new \RuntimeException('No TokenResolver was provided to this DesignSystem; cannot resolve tokens.');
        }

        return $this->tokens->resolve($key);
    }

    // ── Layout primitives ──────────────────────────────────────────────────

    /** A centered content container. Override maxWidth() to retune. */
    public function container(): Style
    {
        return $this->make()
            ->width('100%')
            ->property('max-width', $this->maxWidth())
            ->property('margin-inline', 'auto')
            ->paddingX($this->gutter());
    }

    /** A vertical page section with consistent rhythm. */
    public function section(string $background = 'transparent'): Style
    {
        return $this->make()
            ->background($background)
            ->paddingY($this->sectionSpacing())
            ->property('position', 'relative');
    }

    /** A responsive auto-fit grid. */
    public function grid(int $min = 280, int $gap = 24): Style
    {
        return $this->make()
            ->display('grid')
            ->gap($gap)
            ->property('grid-template-columns', sprintf('repeat(auto-fit, minmax(%dpx, 1fr))', $min));
    }

    /** A horizontal flex row that wraps. */
    public function row(int $gap = 16, string $align = 'center', string $justify = 'flex-start'): Style
    {
        return $this->make()
            ->display('flex')
            ->flexDirection('row')
            ->property('flex-wrap', 'wrap')
            ->alignItems($align)
            ->justifyContent($justify)
            ->gap($gap);
    }

    /** A vertical flex stack. */
    public function stack(int $gap = 16): Style
    {
        return $this->make()
            ->display('flex')
            ->flexDirection('column')
            ->gap($gap);
    }

    /** A flex box centered on both axes. */
    public function center(): Style
    {
        return $this->make()
            ->display('flex')
            ->alignItems('center')
            ->justifyContent('center');
    }

    // ── Typography (neutral defaults; override in the subclass) ─────────────

    public function heading(int $size = 32): Style
    {
        return $this->make()
            ->fontSize($size)
            ->fontWeight(700)
            ->property('line-height', '1.15')
            ->margin(0);
    }

    public function body(string $color = 'inherit'): Style
    {
        return $this->make()
            ->color($color)
            ->fontSize(16)
            ->property('line-height', '1.6')
            ->margin(0);
    }

    public function lead(): Style
    {
        return $this->make()
            ->fontSize(19)
            ->property('line-height', '1.6')
            ->property('max-width', '52ch')
            ->margin(0);
    }

    public function eyebrow(): Style
    {
        return $this->make()
            ->display('inline-flex')
            ->alignItems('center')
            ->gap(8)
            ->fontSize(13)
            ->fontWeight(700)
            ->property('text-transform', 'uppercase')
            ->property('letter-spacing', '0.12em')
            ->margin(0);
    }

    // ── Tunable defaults (override to reshape the whole system) ─────────────

    protected function maxWidth(): string
    {
        return '1200px';
    }

    protected function gutter(): int
    {
        return 24;
    }

    protected function sectionSpacing(): int
    {
        return 96;
    }
}
