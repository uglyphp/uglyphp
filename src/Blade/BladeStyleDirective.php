<?php

declare(strict_types=1);

namespace UglyPHP\Blade;

use InvalidArgumentException;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;

/**
 * Runtime target for the @ugly(...) Blade directive.
 *
 * The directive compiles to a call to handle(): it registers the given style in
 * the request registry (so its CSS is collected once) and returns the scoped
 * class name to echo into the template.
 */
final readonly class BladeStyleDirective
{
    public function __construct(
        private StyleRegistry $registry,
    ) {}

    public function handle(Style $style): string
    {
        return $this->registry->register($style);
    }

    /**
     * Guard for the compiled directive: fail loudly if @ugly received something
     * that is not a Style, instead of emitting a broken class attribute.
     */
    public static function assertStyle(mixed $value): Style
    {
        if (! $value instanceof Style) {
            throw new InvalidArgumentException(
                sprintf('@ugly expects a %s instance, %s given.', Style::class, get_debug_type($value)),
            );
        }

        return $value;
    }
}
