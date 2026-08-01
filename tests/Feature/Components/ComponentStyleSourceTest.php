<?php

declare(strict_types=1);

use UglyPHP\Components\Alert;
use UglyPHP\Components\Button;
use UglyPHP\Components\ComponentStyleSource;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Registry\StyleSourceCollector;
use UglyPHP\StyleFactory;

it('registers every variant combination of each component', function (): void {
    $factory = $this->app->make(StyleFactory::class);
    $registry = $this->app->make(StyleRegistry::class);

    // Button: 4 tones x 3 sizes = 12; Alert: 4 tones = 4.
    $source = new ComponentStyleSource([Button::class, Alert::class]);
    $source->register($factory);

    expect($source->lastCount)->toBe(16)
        ->and($registry->count())->toBe(16);
});

it('makes component css available to ugly:build', function (): void {
    config()->set('uglyphp.components', ['button' => Button::class]);
    $this->app->forgetInstance(StyleSourceCollector::class);

    $path = sys_get_temp_dir().'/uglyphp-'.uniqid().'/ugly.css';

    $this->artisan('ugly:build', ['--output' => $path])->assertSuccessful();

    $css = (string) file_get_contents($path);
    expect($css)
        ->toContain('background: #6d4aff;')  // primary
        ->toContain('background: #ff5470;'); // danger

    @unlink($path);
    @rmdir(dirname($path));
});
