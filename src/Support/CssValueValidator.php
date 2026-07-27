<?php

declare(strict_types=1);

namespace UglyPHP\Support;

use Stringable;
use UglyPHP\Exceptions\InvalidCssValue;

final class CssValueValidator
{
    public function validate(string|int|float|Stringable $value): string
    {
        $value = trim((string) $value);

        if (str_contains($value, "\0") || str_contains($value, ';') || str_contains($value, '{') || str_contains($value, '}')) {
            throw InvalidCssValue::forValue($value);
        }

        return $value;
    }
}
