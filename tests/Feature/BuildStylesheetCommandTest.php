<?php

declare(strict_types=1);

use UglyPHP\Registry\StyleSourceCollector;
use UglyPHP\StyleFactory;
use UglyPHP\Tests\Fixtures\ButtonStyleSource;

beforeEach(function (): void {
    // Isolate these from the default component kit; component collection is
    // covered in ComponentStyleSourceTest.
    config()->set('uglyphp.components', []);
    $this->app->forgetInstance(StyleSourceCollector::class);
});

it('warns when no sources are registered', function (): void {
    $this->artisan('ugly:build')
        ->expectsOutputToContain('No style sources are registered')
        ->assertSuccessful();
});

it('builds the stylesheet from configured sources', function (): void {
    config()->set('uglyphp.sources', [
        ButtonStyleSource::class,
        fn (StyleFactory $factory) => $factory->make()->display('flex')->register(),
    ]);
    $this->app->forgetInstance(StyleSourceCollector::class);

    $path = sys_get_temp_dir().'/uglyphp-'.uniqid().'/ugly.css';

    $this->artisan('ugly:build', ['--output' => $path])
        ->expectsOutputToContain('Wrote 2 style(s)')
        ->assertSuccessful();

    expect(file_exists($path))->toBeTrue();

    $css = file_get_contents($path);
    expect($css)
        ->toContain('background: #6d4aff;')
        ->toContain('display: flex;');

    @unlink($path);
    @rmdir(dirname($path));
});

it('emits each shared rule only once', function (): void {
    config()->set('uglyphp.sources', [
        fn (StyleFactory $factory) => $factory->make()->color('red')->register(),
        fn (StyleFactory $factory) => $factory->make()->color('red')->register(),
    ]);
    $this->app->forgetInstance(StyleSourceCollector::class);

    $path = sys_get_temp_dir().'/uglyphp-'.uniqid().'/ugly.css';

    $this->artisan('ugly:build', ['--output' => $path])
        ->expectsOutputToContain('Wrote 1 style(s)')
        ->assertSuccessful();

    $css = (string) file_get_contents($path);
    expect(substr_count($css, 'color: red;'))->toBe(1);

    @unlink($path);
    @rmdir(dirname($path));
});
