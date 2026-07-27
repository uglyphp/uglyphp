<?php

declare(strict_types=1);

use UglyPHP\Exceptions\InvalidCssProperty;
use UglyPHP\Exceptions\InvalidCssValue;
use UglyPHP\Style;

it('compiles basic declarations', function (): void {
    $style = Style::make()->display('flex')->color('#fff');

    expect($style->compile())
        ->toContain('.ugly-')
        ->toContain('color: #fff;')
        ->toContain('display: flex;');
});

it('produces stable hashes regardless of insertion order', function (): void {
    $first = Style::make()->color('white')->background('black');
    $second = Style::make()->background('black')->color('white');

    expect($first->hash())->toBe($second->hash())
        ->and($first->className())->toBe($second->className());
});

it('uses the final value for duplicate properties', function (): void {
    $style = Style::make()->color('red')->color('blue');

    expect($style->compile())
        ->toContain('color: blue;')
        ->not->toContain('color: red;');
});

it('rejects invalid property names', function (): void {
    Style::make()->property('color;display', 'block');
})->throws(InvalidCssProperty::class);

it('rejects declaration injection values', function (): void {
    Style::make()->property('color', 'red; display:block');
})->throws(InvalidCssValue::class);

it('compiles an empty style to an empty string', function (): void {
    expect(Style::make()->compile())->toBe('');
});

it('adds pixels to numeric dimensional values', function (): void {
    $style = Style::make()->padding(16)->width(320)->opacity(0.5);

    expect($style->compile())
        ->toContain('padding: 16px;')
        ->toContain('width: 320px;')
        ->toContain('opacity: 0.5;');
});

it('compiles pseudo states', function (): void {
    $style = Style::make()
        ->background('blue')
        ->hover(fn (Style $style) => $style->background('navy'));

    expect($style->compile())
        ->toContain(':hover')
        ->toContain('background: navy;');
});

it('compiles responsive styles and responsive states', function (): void {
    $style = Style::make()
        ->display('block')
        ->minWidth(768, fn (Style $style) => $style
            ->display('flex')
            ->hover(fn (Style $style) => $style->opacity(0.8)));

    expect($style->compile())
        ->toContain('@media (min-width: 768px)')
        ->toContain('display: flex;')
        ->toContain(':hover')
        ->toContain('opacity: 0.8;');
});

it('supports css custom properties', function (): void {
    $style = Style::make()->variable('brand-color', '#2563eb');

    expect($style->compile())->toContain('--brand-color: #2563eb;');
});

it('uses the default prefix without a booted container', function (): void {
    // Guards the backward-compat contract: make() must work with no app/config.
    expect(Style::make()->color('red')->className())->toStartWith('ugly-');
});

it('registers as a no-op returning the class name when unconfigured', function (): void {
    $style = Style::make()->color('red');

    expect($style->register())->toBe($style->className());
});
