<?php

declare(strict_types=1);

namespace UglyPHP\Exceptions;

use InvalidArgumentException;
use Throwable;
use UglyPHP\Contracts\StyleSource;

final class InvalidStyleSource extends InvalidArgumentException
{
    public static function forDescription(string $description): self
    {
        return new self(sprintf(
            'Style source [%s] must be a callable or a class-string implementing %s.',
            $description,
            StyleSource::class,
        ));
    }

    public static function whileCollecting(string $description, Throwable $previous): self
    {
        return new self(
            sprintf('Style source [%s] threw while building styles: %s', $description, $previous->getMessage()),
            0,
            $previous,
        );
    }
}
