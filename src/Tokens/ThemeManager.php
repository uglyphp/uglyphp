<?php

declare(strict_types=1);

namespace UglyPHP\Tokens;

use UglyPHP\Contracts\Theme as ThemeContract;

/**
 * Holds the registered themes and tracks which one is active for the request.
 */
final class ThemeManager
{
    /** @var array<string, ThemeContract> */
    private array $themes;

    private string $active;

    /**
     * @param  array<string, ThemeContract>  $themes
     */
    public function __construct(array $themes = [], string $active = 'default')
    {
        $this->themes = $themes;
        $this->active = $active;
    }

    /**
     * Build a manager from the `themes` config array and a default theme name.
     *
     * @param  array<string, array<string, mixed>>  $config
     */
    public static function fromConfig(array $config, string $default = 'default'): self
    {
        $themes = [];

        foreach ($config as $name => $definition) {
            $themes[$name] = Theme::fromConfig($name, $definition);
        }

        return new self($themes, $default);
    }

    public function active(): ThemeContract
    {
        return $this->themes[$this->active] ?? Theme::make($this->active, TokenSet::make());
    }

    public function use(string $name): void
    {
        $this->active = $name;
    }

    public function has(string $name): bool
    {
        return isset($this->themes[$name]);
    }

    /** @return array<string, ThemeContract> */
    public function all(): array
    {
        return $this->themes;
    }
}
