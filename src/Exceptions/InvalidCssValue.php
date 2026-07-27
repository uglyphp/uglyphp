<?php

declare(strict_types=1);

namespace UglyPHP\Exceptions;

use InvalidArgumentException;

final class InvalidCssValue extends InvalidArgumentException
{
    public static function forValue(string $value): self
    {
        return new self('CSS values cannot contain null bytes, braces, or declaration terminators.');
    }
}
