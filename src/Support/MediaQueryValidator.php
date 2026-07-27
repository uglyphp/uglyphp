<?php

declare(strict_types=1);

namespace UglyPHP\Support;

use InvalidArgumentException;

final class MediaQueryValidator
{
    public function validate(string $query): string
    {
        $query = trim($query);

        if ($query === '' || str_contains($query, '{') || str_contains($query, '}') || str_contains($query, ';')) {
            throw new InvalidArgumentException(sprintf('Invalid media query [%s].', $query));
        }

        return $query;
    }
}
