<?php

declare(strict_types=1);

namespace UglyPHP\Recipes;

use Closure;
use InvalidArgumentException;
use UglyPHP\Style;

/**
 * A reusable, parameterized style definition: a base plus named variant groups,
 * resolved to a single Style.
 *
 * Because resolution ends in an ordinary Style, recipe outputs deduplicate
 * automatically through the registry hash — the same selection always produces
 * the same class name and one CSS rule.
 *
 *     $button = Recipe::make()
 *         ->base(fn (Style $s) => $s->display('inline-flex')->rounded(8))
 *         ->variant('tone', [
 *             'primary' => fn (Style $s) => $s->background('#6d4aff')->color('#fff'),
 *             'danger'  => fn (Style $s) => $s->background('#dc2626')->color('#fff'),
 *         ])
 *         ->defaults(['tone' => 'primary']);
 *
 *     $danger = $button->resolve(['tone' => 'danger']);
 */
final class Recipe
{
    /** @var Closure(Style): mixed */
    private Closure $base;

    /** @var array<string, array<string, Closure(Style): mixed>> */
    private array $variants = [];

    /** @var array<string, string> */
    private array $defaults = [];

    public function __construct()
    {
        $this->base = static function (Style $style): void {};
    }

    public static function make(): self
    {
        return new self;
    }

    /**
     * @param  Closure(Style): mixed  $styles
     */
    public function base(Closure $styles): self
    {
        $this->base = $styles;

        return $this;
    }

    /**
     * Define a variant group and its options.
     *
     * @param  array<string, Closure(Style): mixed>  $options
     */
    public function variant(string $group, array $options): self
    {
        $this->variants[$group] = $options;

        return $this;
    }

    /**
     * @param  array<string, string>  $defaults  group => option
     */
    public function defaults(array $defaults): self
    {
        $this->defaults = $defaults;

        return $this;
    }

    /**
     * Compose the base and the selected variant options into a single Style.
     * Selection falls back to defaults for any unspecified group.
     *
     * @param  array<string, string>  $selection  group => chosen option
     */
    public function resolve(array $selection = []): Style
    {
        $style = Style::make();
        ($this->base)($style);

        $chosen = array_merge($this->defaults, $selection);

        foreach ($chosen as $group => $option) {
            if (! isset($this->variants[$group])) {
                throw new InvalidArgumentException(sprintf('Unknown recipe variant group [%s].', $group));
            }

            if (! isset($this->variants[$group][$option])) {
                throw new InvalidArgumentException(
                    sprintf('Unknown option [%s] for recipe variant group [%s].', $option, $group),
                );
            }

            ($this->variants[$group][$option])($style);
        }

        return $style;
    }
}
