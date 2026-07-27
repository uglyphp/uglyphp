<?php

declare(strict_types=1);

namespace UglyPHP\Contracts;

use UglyPHP\Exceptions\UnknownToken;

/**
 * Resolves a design-token key (e.g. "color.primary") to its literal CSS value.
 *
 * Tokens resolve to plain values so that a style using a token hashes identically
 * to the same style written with the literal — keeping class names deterministic.
 */
interface TokenResolver
{
    /**
     * Resolve a dotted token key to its literal value.
     *
     * @throws UnknownToken when the key is not defined
     */
    public function resolve(string $key): string;

    public function has(string $key): bool;
}
