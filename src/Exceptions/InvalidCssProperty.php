<?php

declare(strict_types=1);

namespace UglyPHP\Exceptions;

use InvalidArgumentException;

final class InvalidCssProperty extends InvalidArgumentException
{
    public static function forName(string $property): self
    {
        return new self(sprintf('Invalid CSS property name [%s].', $property));
    }
}
