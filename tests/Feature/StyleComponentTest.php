<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;

it('renders the element with the scoped class and its css', function (): void {
    $style = Style::make()->color('red');

    $html = Blade::render(
        '<x-ugly-style :style="$style" as="button">Save</x-ugly-style>',
        ['style' => $style],
    );

    expect($html)
        ->toContain('<button')
        ->toContain('class="'.$style->className().'"')
        ->toContain('Save')
        ->toContain('<style>')
        ->toContain('color: red;');
});

it('defaults to a div element', function (): void {
    $html = Blade::render(
        '<x-ugly-style :style="$style">hi</x-ugly-style>',
        ['style' => Style::make()->display('flex')],
    );

    expect($html)->toContain('<div')->toContain('hi');
});

it('registers the style in the shared registry', function (): void {
    $registry = $this->app->make(StyleRegistry::class);

    Blade::render(
        '<x-ugly-style :style="$style">hi</x-ugly-style>',
        ['style' => Style::make()->color('blue')],
    );

    expect($registry->count())->toBe(1);
});
