<?php

declare(strict_types=1);

use UglyPHP\Compilation\StylesheetCompiler;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;

it('compiles an empty registry to an empty string', function (): void {
    $compiler = new StylesheetCompiler;

    expect($compiler->fromRegistry(new StyleRegistry))->toBe('');
});

it('renders each registered style once', function (): void {
    $registry = new StyleRegistry;
    $registry->register(Style::make()->color('red'));
    $registry->register(Style::make()->display('flex'));

    $css = (new StylesheetCompiler)->fromRegistry($registry);

    expect($css)
        ->toContain('color: red;')
        ->toContain('display: flex;');
});

it('emits a shared rule only once for identical styles', function (): void {
    $registry = new StyleRegistry;
    $registry->register(Style::make()->color('red'));
    $registry->register(Style::make()->color('red'));

    $css = (new StylesheetCompiler)->fromRegistry($registry);

    expect(substr_count($css, 'color: red;'))->toBe(1);
});
