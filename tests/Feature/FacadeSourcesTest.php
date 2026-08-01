<?php

declare(strict_types=1);

use UglyPHP\Facades\Ugly;
use UglyPHP\Registry\StyleSourceCollector;
use UglyPHP\StyleFactory;

it('registers sources through the facade onto the collector', function (): void {
    config()->set('uglyphp.components', []);
    $this->app->forgetInstance(StyleSourceCollector::class);

    Ugly::sources([
        fn (StyleFactory $factory) => $factory->make()->color('red')->register(),
    ]);

    $collector = $this->app->make(StyleSourceCollector::class);

    expect($collector->count())->toBe(1);
});
