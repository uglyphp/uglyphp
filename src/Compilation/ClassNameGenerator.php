<?php

declare(strict_types=1);

namespace UglyPHP\Compilation;

final readonly class ClassNameGenerator
{
    public function __construct(
        private string $prefix = 'ugly-',
        private int $hashLength = 12,
    ) {}

    public function generate(string $hash): string
    {
        return $this->prefix.substr($hash, 0, $this->hashLength);
    }
}
