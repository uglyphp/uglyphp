<?php

declare(strict_types=1);

namespace UglyPHP;

use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Registry\StyleRegistry;

/**
 * Container-aware entry point for building styles.
 *
 * Unlike Style::make() — the pure, framework-free path — the factory threads a
 * config-built ClassNameGenerator and the request-scoped StyleRegistry into
 * every style it creates. All container knowledge lives here, keeping Style a
 * plain value-builder.
 */
final readonly class StyleFactory
{
    public function __construct(
        private ClassNameGenerator $classNameGenerator,
        private StyleRegistry $registry,
    ) {}

    public function make(): Style
    {
        return Style::configured($this->classNameGenerator, $this->registry);
    }

    public function registry(): StyleRegistry
    {
        return $this->registry;
    }
}
