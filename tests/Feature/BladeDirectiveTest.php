<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ViewException;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;

it('echoes the scoped class name', function (): void {
    $style = Style::make()->color('red');

    $html = Blade::render('<span class="@ugly($style)">x</span>', ['style' => $style]);

    expect($html)->toContain('class="'.$style->className().'"');
});

it('registers the style in the shared registry', function (): void {
    $registry = $this->app->make(StyleRegistry::class);

    expect($registry->isEmpty())->toBeTrue();

    Blade::render('@ugly($style)', ['style' => Style::make()->color('red')]);

    expect($registry->count())->toBe(1);
});

it('throws when given a non-Style value', function (): void {
    Blade::render('@ugly($notStyle)', ['notStyle' => 'nope']);
})->throws(ViewException::class, '@ugly expects a UglyPHP\Style instance, string given.');
