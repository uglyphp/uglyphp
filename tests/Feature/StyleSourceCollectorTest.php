<?php

declare(strict_types=1);

use UglyPHP\Exceptions\InvalidStyleSource;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Registry\StyleSourceCollector;
use UglyPHP\StyleFactory;
use UglyPHP\Tests\Fixtures\ButtonStyleSource;

beforeEach(function (): void {
    // Isolate the collector from the default component kit.
    config()->set('uglyphp.components', []);
    $this->app->forgetInstance(StyleSourceCollector::class);
});

it('collects callable sources into the registry', function (): void {
    $collector = $this->app->make(StyleSourceCollector::class);
    $collector->add(fn (StyleFactory $factory) => $factory->make()->color('red')->register());

    $collector->collect();

    $registry = $this->app->make(StyleRegistry::class);
    expect($registry->count())->toBe(1);
});

it('collects class-string sources resolved from the container', function (): void {
    $collector = $this->app->make(StyleSourceCollector::class);
    $collector->add(ButtonStyleSource::class);

    $collector->collect();

    expect($this->app->make(StyleRegistry::class)->count())->toBe(1);
});

it('deduplicates identical styles across sources', function (): void {
    $collector = $this->app->make(StyleSourceCollector::class);
    $collector->add(fn (StyleFactory $factory) => $factory->make()->color('red')->register());
    $collector->add(fn (StyleFactory $factory) => $factory->make()->color('red')->register());

    $collector->collect();

    expect($this->app->make(StyleRegistry::class)->count())->toBe(1);
});

it('throws naming a class-string that is not a StyleSource', function (): void {
    $collector = $this->app->make(StyleSourceCollector::class);
    $collector->add(stdClass::class);

    expect(fn () => $collector->collect())
        ->toThrow(InvalidStyleSource::class, 'stdClass');
});

it('throws naming a source that fails while building', function (): void {
    $collector = $this->app->make(StyleSourceCollector::class);
    $collector->add(function (): void {
        throw new RuntimeException('boom');
    });

    expect(fn () => $collector->collect())
        ->toThrow(InvalidStyleSource::class, 'boom');
});
