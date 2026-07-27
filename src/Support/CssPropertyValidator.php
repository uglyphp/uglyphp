<?php

declare(strict_types=1);

namespace UglyPHP\Support;

use UglyPHP\Exceptions\InvalidCssProperty;

final class CssPropertyValidator
{
    private const PATTERN = '/^(?:--[a-zA-Z0-9_-]+|[a-zA-Z][a-zA-Z0-9-]*)$/';

    public function validate(string $property): string
    {
        $property = trim($property);

        if ($property === '' || preg_match(self::PATTERN, $property) !== 1) {
            throw InvalidCssProperty::forName($property);
        }

        return strtolower($property);
    }
}
