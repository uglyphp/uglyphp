<?php

declare(strict_types=1);

namespace UglyPHP\Exceptions;

use InvalidArgumentException;

final class UnknownToken extends InvalidArgumentException
{
    public static function forKey(string $key): self
    {
        return new self(sprintf('Unknown design token [%s].', $key));
    }
}
