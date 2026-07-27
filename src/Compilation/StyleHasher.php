<?php

declare(strict_types=1);

namespace UglyPHP\Compilation;

use JsonException;
use UglyPHP\StyleDefinition;

final class StyleHasher
{
    /** @throws JsonException */
    public function hash(StyleDefinition $definition): string
    {
        return hash('sha256', json_encode(
            $definition->toArray(),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
        ));
    }
}
