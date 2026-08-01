<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use UglyPHP\Registry\RouteStyleSource;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;
use UglyPHP\StyleFactory;

beforeEach(function (): void {
    config()->set('uglyphp.components', []); // isolate from the component kit
});

it('collects styles by rendering the named routes', function (): void {
    Route::get('/red', fn () => Style::make()->color('red')->compile())->name('red');
    Route::get('/blue', fn () => Style::make()->display('flex')->compile())->name('blue');

    // Register through the container factory so styles land in the shared registry.
    Route::get('/reg', function () {
        app(StyleFactory::class)->make()->color('green')->register();

        return 'ok';
    })->name('reg');

    $factory = $this->app->make(StyleFactory::class);
    RouteStyleSource::routes(['reg'])->register($factory);

    expect($this->app->make(StyleRegistry::class)->count())->toBe(1);
});

it('skips unknown route names without failing', function (): void {
    $factory = $this->app->make(StyleFactory::class);

    // Should not throw even though 'nope' does not exist.
    RouteStyleSource::routes(['nope'])->register($factory);

    expect($this->app->make(StyleRegistry::class)->count())->toBe(0);
});

it('isolates a route that throws while rendering', function (): void {
    Route::get('/good', function () {
        app(StyleFactory::class)->make()->color('red')->register();

        return 'ok';
    })->name('good');

    Route::get('/bad', function (): never {
        throw new RuntimeException('boom');
    })->name('bad');

    $factory = $this->app->make(StyleFactory::class);

    // The bad route is caught; the good route still registers its style.
    RouteStyleSource::routes(['bad', 'good'])->register($factory);

    expect($this->app->make(StyleRegistry::class)->count())->toBe(1);
});
