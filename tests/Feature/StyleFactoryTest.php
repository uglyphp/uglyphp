<?php

declare(strict_types=1);

use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;
use UglyPHP\StyleFactory;

it('builds styles wired with the configured generator', function (): void {
    $style = $this->app->make(StyleFactory::class)->make()->color('red');

    expect($style)->toBeInstanceOf(Style::class)
        ->and($style->className())->toStartWith('ugly-');
});

it('shares one registry across the styles it makes', function (): void {
    $factory = $this->app->make(StyleFactory::class);

    expect($factory->registry())->toBe($this->app->make(StyleRegistry::class));
});

it('registers styles it makes into the shared registry', function (): void {
    $factory = $this->app->make(StyleFactory::class);

    $className = $factory->make()->color('red')->register();

    expect($className)->toStartWith('ugly-')
        ->and($factory->registry()->count())->toBe(1);
});
