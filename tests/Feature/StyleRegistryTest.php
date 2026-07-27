<?php

declare(strict_types=1);

use UglyPHP\Registry\StyleRegistry;
use UglyPHP\StyleFactory;

it('deduplicates identical styles by hash', function (): void {
    $factory = $this->app->make(StyleFactory::class);
    $registry = $factory->registry();

    $factory->make()->color('red')->register();
    $factory->make()->color('red')->register();

    expect($registry->count())->toBe(1);
});

it('keeps distinct styles as separate entries', function (): void {
    $factory = $this->app->make(StyleFactory::class);
    $registry = $factory->registry();

    $factory->make()->color('red')->register();
    $factory->make()->color('blue')->register();

    expect($registry->count())->toBe(2);
});

it('reports emptiness and flushes', function (): void {
    $factory = $this->app->make(StyleFactory::class);
    $registry = $factory->registry();

    expect($registry->isEmpty())->toBeTrue();

    $factory->make()->color('red')->register();
    expect($registry->isEmpty())->toBeFalse();

    $registry->flush();
    expect($registry->isEmpty())->toBeTrue()
        ->and($registry->count())->toBe(0);
});

it('is the same singleton instance across resolutions', function (): void {
    expect($this->app->make(StyleRegistry::class))
        ->toBe($this->app->make(StyleRegistry::class));
});
