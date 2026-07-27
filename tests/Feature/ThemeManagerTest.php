<?php

declare(strict_types=1);

use UglyPHP\Tokens\ThemeManager;

it('builds the active theme from config', function (): void {
    config()->set('uglyphp.default_theme', 'brand');
    config()->set('uglyphp.themes', [
        'brand' => [
            'tokens' => ['color' => ['bg' => '#ffffff']],
            'dark' => ['color' => ['bg' => '#0b1220']],
        ],
    ]);
    $this->app->forgetInstance(ThemeManager::class);

    $manager = $this->app->make(ThemeManager::class);

    expect($manager->active()->name())->toBe('brand')
        ->and($manager->active()->resolve('color.bg'))->toBe('#ffffff')
        ->and($manager->active()->dark()?->resolve('color.bg'))->toBe('#0b1220');
});

it('falls back to an empty theme when the default is undefined', function (): void {
    $manager = $this->app->make(ThemeManager::class);

    expect($manager->active()->name())->toBe('default')
        ->and($manager->has('nope'))->toBeFalse();
});

it('can switch the active theme', function (): void {
    config()->set('uglyphp.themes', [
        'a' => ['tokens' => ['x' => '1']],
        'b' => ['tokens' => ['x' => '2']],
    ]);
    config()->set('uglyphp.default_theme', 'a');
    $this->app->forgetInstance(ThemeManager::class);

    $manager = $this->app->make(ThemeManager::class);
    expect($manager->active()->resolve('x'))->toBe('1');

    $manager->use('b');
    expect($manager->active()->resolve('x'))->toBe('2');
});
