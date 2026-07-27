<?php

declare(strict_types=1);

namespace UglyPHP\Registry;

use JsonException;
use UglyPHP\Style;
use UglyPHP\StyleDefinition;

/**
 * Per-request collection of the styles a request actually used.
 *
 * Entries are keyed by the style's content hash, so registering the same style
 * twice collapses to a single entry. The collected definitions are later
 * compiled into one deduplicated stylesheet.
 */
final class StyleRegistry
{
    /** @var array<string, array{className: string, definition: StyleDefinition}> */
    private array $styles = [];

    /**
     * Register a style and return its scoped class name. Identical styles (same
     * hash) are stored once.
     *
     * @throws JsonException
     */
    public function register(Style $style): string
    {
        $className = $style->className();
        $this->add($style->hash(), $className, $style->definition());

        return $className;
    }

    public function add(string $hash, string $className, StyleDefinition $definition): void
    {
        $this->styles[$hash] = [
            'className' => $className,
            'definition' => $definition,
        ];
    }

    /** @return array<string, array{className: string, definition: StyleDefinition}> */
    public function all(): array
    {
        return $this->styles;
    }

    public function has(string $hash): bool
    {
        return isset($this->styles[$hash]);
    }

    public function isEmpty(): bool
    {
        return $this->styles === [];
    }

    public function count(): int
    {
        return count($this->styles);
    }

    public function flush(): void
    {
        $this->styles = [];
    }
}
