<?php

declare(strict_types=1);

use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Registry\StyleSourceCollector;
use UglyPHP\StyleFactory;

it('applies the configured class prefix', function (): void {
    config()->set('uglyphp.class_prefix', 'x-');
    $this->app->forgetInstance(ClassNameGenerator::class);
    $this->app->forgetInstance(StyleFactory::class);

    $className = $this->app->make(StyleFactory::class)->make()->color('red')->className();

    expect($className)->toStartWith('x-');
});

it('applies the configured hash length', function (): void {
    config()->set('uglyphp.class_prefix', 'ugly-');
    config()->set('uglyphp.hash_length', 6);
    $this->app->forgetInstance(ClassNameGenerator::class);
    $this->app->forgetInstance(StyleFactory::class);

    $className = $this->app->make(StyleFactory::class)->make()->color('red')->className();

    // 'ugly-' prefix (5) + 6 hex characters.
    expect($className)->toStartWith('ugly-')
        ->and(strlen($className))->toBe(11);
});

it('loads the build output default', function (): void {
    expect(config('uglyphp.build.output'))->toBe('resources/css/ugly.css');
});

it('seeds the collector from the sources config', function (): void {
    config()->set('uglyphp.components', []);
    config()->set('uglyphp.sources', [
        fn ($factory) => $factory->make()->color('red')->register(),
    ]);
    $this->app->forgetInstance(StyleSourceCollector::class);

    $collector = $this->app->make(StyleSourceCollector::class);

    expect($collector->count())->toBe(1);
});
