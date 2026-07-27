<?php

declare(strict_types=1);

namespace UglyPHP\Tokens;

use Illuminate\Support\Arr;
use UglyPHP\Contracts\TokenResolver;
use UglyPHP\Exceptions\UnknownToken;

/**
 * A flat or nested map of design tokens, resolved by dotted key to a literal
 * value.
 *
 * Values are cast to strings on resolution, so numeric tokens (spacing, sizes)
 * are usable directly in Style helpers. Because resolution produces the literal
 * value, token(x) and its literal value hash identically.
 */
final readonly class TokenSet implements TokenResolver
{
    /**
     * @param  array<string, mixed>  $tokens
     */
    private function __construct(
        private array $tokens,
    ) {}

    /**
     * @param  array<string, mixed>  $tokens
     */
    public static function make(array $tokens = []): self
    {
        return new self($tokens);
    }

    public function resolve(string $key): string
    {
        if (! $this->has($key)) {
            throw UnknownToken::forKey($key);
        }

        /** @var string|int|float $value */
        $value = Arr::get($this->tokens, $key);

        return (string) $value;
    }

    public function has(string $key): bool
    {
        $value = Arr::get($this->tokens, $key);

        return $value !== null && ! is_array($value);
    }
}
