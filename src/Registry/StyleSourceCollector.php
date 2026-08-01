<?php

declare(strict_types=1);

namespace UglyPHP\Registry;

use Illuminate\Contracts\Container\Container;
use Throwable;
use UglyPHP\Contracts\StyleSource;
use UglyPHP\Exceptions\InvalidStyleSource;
use UglyPHP\StyleFactory;

/**
 * Holds the registered style sources and runs them into the StyleRegistry.
 *
 * A source is either a callable — invoked with the StyleFactory — or a
 * class-string implementing StyleSource, resolved from the container so it may
 * declare its own dependencies. Running collect() executes every source; each is
 * expected to build styles through the factory and ->register() them, so the
 * shared registry ends up holding the deduplicated set the build compiles.
 *
 * This is the seam the build command fills so a full stylesheet can be produced
 * from the CLI without booting a request.
 */
final class StyleSourceCollector
{
    /** @var array<int, callable|string|StyleSource> */
    private array $sources = [];

    public function __construct(
        private readonly Container $container,
        private readonly StyleFactory $factory,
    ) {}

    /**
     * @param  callable|string|StyleSource  $source  a callable, a StyleSource instance, or a StyleSource class-string
     */
    public function add(callable|string|StyleSource $source): void
    {
        $this->sources[] = $source;
    }

    /**
     * @param  array<int, callable|string|StyleSource>  $sources
     */
    public function addMany(array $sources): void
    {
        foreach ($sources as $source) {
            $this->add($source);
        }
    }

    public function isEmpty(): bool
    {
        return $this->sources === [];
    }

    public function count(): int
    {
        return count($this->sources);
    }

    /**
     * Run every registered source, populating the StyleRegistry.
     *
     * @throws InvalidStyleSource when a source is not runnable or throws while building
     */
    public function collect(): void
    {
        foreach ($this->sources as $source) {
            $this->run($source);
        }
    }

    private function run(callable|string|StyleSource $source): void
    {
        $description = $this->describe($source);

        try {
            if ($source instanceof StyleSource) {
                $source->register($this->factory);

                return;
            }

            if (is_string($source)) {
                $resolved = $this->container->make($source);

                if (! $resolved instanceof StyleSource) {
                    throw InvalidStyleSource::forDescription($description);
                }

                $resolved->register($this->factory);

                return;
            }

            $source($this->factory);
        } catch (InvalidStyleSource $e) {
            throw $e;
        } catch (Throwable $e) {
            throw InvalidStyleSource::whileCollecting($description, $e);
        }
    }

    private function describe(callable|string|StyleSource $source): string
    {
        if (is_string($source)) {
            return $source;
        }

        if (is_array($source)) {
            $class = is_object($source[0]) ? $source[0]::class : (string) $source[0];

            return $class.'::'.(string) $source[1];
        }

        return is_object($source) ? $source::class : 'closure';
    }
}
