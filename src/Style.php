<?php

declare(strict_types=1);

namespace UglyPHP;

use Closure;
use JsonException;
use Stringable;
use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Compilation\CssCompiler;
use UglyPHP\Compilation\StyleHasher;
use UglyPHP\Compilation\StyleNormalizer;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Support\CssPropertyValidator;
use UglyPHP\Support\CssSelectorValidator;
use UglyPHP\Support\CssValueValidator;
use UglyPHP\Support\MediaQueryValidator;

final class Style
{
    /** @var array<string, string> */
    private array $declarations = [];

    /** @var array<string, array<string, string>> */
    private array $states = [];

    /** @var array<string, array{declarations: array<string, string>, states: array<string, array<string, string>>}> */
    private array $media = [];

    private function __construct(
        private readonly CssPropertyValidator $propertyValidator = new CssPropertyValidator,
        private readonly CssValueValidator $valueValidator = new CssValueValidator,
        private readonly CssSelectorValidator $selectorValidator = new CssSelectorValidator,
        private readonly MediaQueryValidator $mediaQueryValidator = new MediaQueryValidator,
        private readonly StyleNormalizer $normalizer = new StyleNormalizer,
        private readonly StyleHasher $hasher = new StyleHasher,
        private readonly ClassNameGenerator $classNameGenerator = new ClassNameGenerator,
        private readonly CssCompiler $compiler = new CssCompiler,
        private readonly ?StyleRegistry $registry = null,
    ) {}

    public static function make(): self
    {
        return new self;
    }

    /**
     * Container-aware constructor used by StyleFactory. Threads a config-built
     * class-name generator (and optionally a registry) through the builder while
     * leaving make() as the pure, framework-free path.
     */
    public static function configured(ClassNameGenerator $classNameGenerator, ?StyleRegistry $registry = null): self
    {
        return new self(
            classNameGenerator: $classNameGenerator,
            registry: $registry,
        );
    }

    public function property(string $property, string|int|float|Stringable $value): self
    {
        $this->declarations[$this->propertyValidator->validate($property)] = $this->valueValidator->validate($value);

        return $this;
    }

    public function variable(string $name, string|int|float|Stringable $value): self
    {
        return $this->property('--'.ltrim($name, '-'), $value);
    }

    public function state(string $selector, Closure $styles): self
    {
        $selector = $this->selectorValidator->validate($selector);
        $nested = self::make();
        $styles($nested);
        $definition = $nested->definition();

        $this->states[$selector] = array_replace($this->states[$selector] ?? [], $definition->declarations);

        return $this;
    }

    public function hover(Closure $styles): self
    {
        return $this->state(':hover', $styles);
    }

    public function focus(Closure $styles): self
    {
        return $this->state(':focus', $styles);
    }

    public function focusVisible(Closure $styles): self
    {
        return $this->state(':focus-visible', $styles);
    }

    public function active(Closure $styles): self
    {
        return $this->state(':active', $styles);
    }

    public function disabled(Closure $styles): self
    {
        return $this->state(':disabled', $styles);
    }

    public function before(Closure $styles): self
    {
        return $this->state('::before', $styles);
    }

    public function after(Closure $styles): self
    {
        return $this->state('::after', $styles);
    }

    public function media(string $query, Closure $styles): self
    {
        $query = $this->mediaQueryValidator->validate($query);
        $nested = self::make();
        $styles($nested);
        $definition = $nested->definition();

        $existing = $this->media[$query] ?? ['declarations' => [], 'states' => []];
        $existing['declarations'] = array_replace($existing['declarations'], $definition->declarations);

        foreach ($definition->states as $selector => $declarations) {
            $existing['states'][$selector] = array_replace($existing['states'][$selector] ?? [], $declarations);
        }

        $this->media[$query] = $existing;

        return $this;
    }

    public function minWidth(string|int $width, Closure $styles): self
    {
        $width = is_int($width) ? $width.'px' : $width;

        return $this->media(sprintf('(min-width: %s)', $width), $styles);
    }

    public function display(string $value): self
    {
        return $this->property('display', $value);
    }

    public function color(string $value): self
    {
        return $this->property('color', $value);
    }

    public function background(string $value): self
    {
        return $this->property('background', $value);
    }

    public function alignItems(string $value): self
    {
        return $this->property('align-items', $value);
    }

    public function justifyContent(string $value): self
    {
        return $this->property('justify-content', $value);
    }

    public function flexDirection(string $value): self
    {
        return $this->property('flex-direction', $value);
    }

    public function fontSize(string|int|float $value): self
    {
        return $this->property('font-size', $this->withPixels($value));
    }

    public function fontWeight(string|int $value): self
    {
        return $this->property('font-weight', $value);
    }

    public function width(string|int|float $value): self
    {
        return $this->property('width', $this->withPixels($value));
    }

    public function height(string|int|float $value): self
    {
        return $this->property('height', $this->withPixels($value));
    }

    public function gap(string|int|float $value): self
    {
        return $this->property('gap', $this->withPixels($value));
    }

    public function padding(string|int|float $value): self
    {
        return $this->property('padding', $this->withPixels($value));
    }

    public function paddingX(string|int|float $value): self
    {
        return $this->property('padding-inline', $this->withPixels($value));
    }

    public function paddingY(string|int|float $value): self
    {
        return $this->property('padding-block', $this->withPixels($value));
    }

    public function margin(string|int|float $value): self
    {
        return $this->property('margin', $this->withPixels($value));
    }

    public function rounded(string|int|float $value): self
    {
        return $this->property('border-radius', $this->withPixels($value));
    }

    public function border(string $value): self
    {
        return $this->property('border', $value);
    }

    public function shadow(string $value): self
    {
        return $this->property('box-shadow', $value);
    }

    public function cursor(string $value): self
    {
        return $this->property('cursor', $value);
    }

    public function opacity(float|int|string $value): self
    {
        return $this->property('opacity', $value);
    }

    public function transition(string $value): self
    {
        return $this->property('transition', $value);
    }

    public function definition(): StyleDefinition
    {
        return $this->normalizer->normalize($this->declarations, $this->states, $this->media);
    }

    /** @throws JsonException */
    public function hash(): string
    {
        return $this->hasher->hash($this->definition());
    }

    /** @throws JsonException */
    public function className(): string
    {
        return $this->classNameGenerator->generate($this->hash());
    }

    /** @throws JsonException */
    public function compile(): string
    {
        return $this->compiler->compile($this->className(), $this->definition());
    }

    /**
     * Record this style in the request registry so its CSS can be collected and
     * emitted once, returning the scoped class name. When no registry is injected
     * (the make() path), this is a no-op that simply returns the class name.
     *
     * @throws JsonException
     */
    public function register(): string
    {
        if ($this->registry === null) {
            return $this->className();
        }

        return $this->registry->register($this);
    }

    private function withPixels(string|int|float $value): string
    {
        return is_string($value) ? $value : $value.'px';
    }
}
