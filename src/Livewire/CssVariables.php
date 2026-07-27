<?php

declare(strict_types=1);

namespace UglyPHP\Livewire;

use Stringable;
use UglyPHP\Support\CssPropertyValidator;
use UglyPHP\Support\CssValueValidator;

/**
 * Builds an inline `style` attribute of CSS custom properties from a name/value
 * map, using the same `--` prefixing and validation as Style::variable().
 *
 * This class has no Livewire coupling — it is the primitive the HasCssVariables
 * trait exposes to Livewire components, and is fully usable (and testable) on
 * its own.
 */
final class CssVariables implements Stringable
{
    /** @var array<string, string> */
    private array $variables = [];

    public function __construct(
        private readonly CssPropertyValidator $propertyValidator = new CssPropertyValidator,
        private readonly CssValueValidator $valueValidator = new CssValueValidator,
    ) {}

    /**
     * @param  array<string, string|int|float|Stringable>  $variables
     */
    public static function make(array $variables = []): self
    {
        $instance = new self;

        foreach ($variables as $name => $value) {
            $instance->set($name, $value);
        }

        return $instance;
    }

    public function set(string $name, string|int|float|Stringable $value): self
    {
        $property = $this->propertyValidator->validate('--'.ltrim($name, '-'));
        $this->variables[$property] = $this->valueValidator->validate($value);

        return $this;
    }

    /**
     * Render the collected variables as an inline declaration list, e.g.
     * `--gap: 8px; --tone: #6d4aff`.
     */
    public function toStyleString(): string
    {
        $declarations = [];

        foreach ($this->variables as $property => $value) {
            $declarations[] = sprintf('%s: %s', $property, $value);
        }

        return implode('; ', $declarations);
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return $this->variables;
    }

    public function __toString(): string
    {
        return $this->toStyleString();
    }
}
