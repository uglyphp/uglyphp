<?php

declare(strict_types=1);

namespace UglyPHP;

use Illuminate\Contracts\Container\Container;
use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Registry\StyleSourceCollector;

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
        private ?Container $container = null,
    ) {}

    public function make(): Style
    {
        return Style::configured($this->classNameGenerator, $this->registry);
    }

    public function registry(): StyleRegistry
    {
        return $this->registry;
    }

    /**
     * Register style sources for the build to collect. Accepts callables and
     * StyleSource class-strings. Resolved through the container-bound collector,
     * so this is a no-op on the framework-free path where no container is present.
     *
     * @param  array<int, callable|string>  $sources
     */
    public function sources(array $sources): void
    {
        $this->container?->make(StyleSourceCollector::class)->addMany($sources);
    }
}
