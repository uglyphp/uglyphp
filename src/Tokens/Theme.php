<?php

declare(strict_types=1);

namespace UglyPHP\Tokens;

use UglyPHP\Contracts\Theme as ThemeContract;
use UglyPHP\Contracts\TokenResolver;

/**
 * A concrete theme: a base token set plus optional dark and RTL override sets.
 */
final readonly class Theme implements ThemeContract
{
    public function __construct(
        private string $name,
        private TokenSet $tokens,
        private ?TokenSet $dark = null,
        private ?TokenSet $rtl = null,
    ) {}

    public static function make(string $name, TokenSet $tokens, ?TokenSet $dark = null, ?TokenSet $rtl = null): self
    {
        return new self($name, $tokens, $dark, $rtl);
    }

    /**
     * Build a theme from a config array shaped as:
     * ['tokens' => [...], 'dark' => [...], 'rtl' => [...]].
     *
     * @param  array<string, mixed>  $config
     */
    public static function fromConfig(string $name, array $config): self
    {
        /** @var array<string, mixed> $tokens */
        $tokens = $config['tokens'] ?? [];
        /** @var array<string, mixed>|null $dark */
        $dark = $config['dark'] ?? null;
        /** @var array<string, mixed>|null $rtl */
        $rtl = $config['rtl'] ?? null;

        return new self(
            $name,
            TokenSet::make($tokens),
            $dark !== null ? TokenSet::make($dark) : null,
            $rtl !== null ? TokenSet::make($rtl) : null,
        );
    }

    public function name(): string
    {
        return $this->name;
    }

    public function tokens(): TokenResolver
    {
        return $this->tokens;
    }

    public function resolve(string $key): string
    {
        return $this->tokens->resolve($key);
    }

    public function dark(): ?TokenResolver
    {
        return $this->dark;
    }

    public function rtl(): ?TokenResolver
    {
        return $this->rtl;
    }
}
