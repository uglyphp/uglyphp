<?php

declare(strict_types=1);

use UglyPHP\Compilation\ClassNameGenerator;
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
