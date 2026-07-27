<?php

declare(strict_types=1);

namespace UglyPHP\Contracts;

use UglyPHP\Exceptions\UnknownToken;

/**
 * A named token set with optional dark-mode and RTL overrides.
 *
 * A theme does not change how a single Style compiles; it supplies the literal
 * values that get emitted into scoped blocks (dark → prefers-color-scheme media
 * query, rtl → [dir=rtl] selector).
 */
interface Theme
{
    public function name(): string;

    public function tokens(): TokenResolver;

    /**
     * Resolve a token in the base set.
     *
     * @throws UnknownToken
     */
    public function resolve(string $key): string;

    public function dark(): ?TokenResolver;

    public function rtl(): ?TokenResolver;
}
