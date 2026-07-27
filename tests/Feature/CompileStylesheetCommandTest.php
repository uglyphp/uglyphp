<?php

declare(strict_types=1);

use UglyPHP\StyleFactory;

it('warns when no styles are registered', function (): void {
    $this->artisan('ugly:compile')
        ->expectsOutputToContain('nothing to compile')
        ->assertSuccessful();
});

it('writes the compiled stylesheet to the output path', function (): void {
    $factory = $this->app->make(StyleFactory::class);
    $factory->make()->color('red')->register();
    $factory->make()->display('flex')->register();

    $path = sys_get_temp_dir().'/uglyphp-'.uniqid().'/ugly.css';

    $this->artisan('ugly:compile', ['--output' => $path])
        ->expectsOutputToContain('Wrote 2 style(s)')
        ->assertSuccessful();

    expect(file_exists($path))->toBeTrue();

    $css = file_get_contents($path);
    expect($css)
        ->toContain('color: red;')
        ->toContain('display: flex;');

    @unlink($path);
    @rmdir(dirname($path));
});
