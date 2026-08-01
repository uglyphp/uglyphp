<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Components\Button;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\StyleFactory;

it('renders a button with its scoped class and css', function (): void {
    $html = Blade::render('<x-ugly-button tone="danger" size="lg">Delete</x-ugly-button>');

    expect($html)
        ->toContain('<button')
        ->toContain('Delete')
        ->toContain('<style>')
        ->toContain('background: #ff5470;')  // danger tone
        ->toContain('font-size: 18px;');     // lg size
});

it('falls back to default variants', function (): void {
    $html = Blade::render('<x-ugly-button>Save</x-ugly-button>');

    // Default tone=primary, size=md.
    expect($html)
        ->toContain('background: #6d4aff;')
        ->toContain('font-size: 16px;');
});

it('renders a text component as its semantic tag', function (): void {
    $html = Blade::render('<x-ugly-text variant="h1">Title</x-ugly-text>');

    expect($html)->toContain('<h1')->toContain('font-size: 44px;');
});

it('renders a badge, card, and alert', function (): void {
    expect(Blade::render('<x-ugly-badge tone="success">Active</x-ugly-badge>'))
        ->toContain('<span')->toContain('background: #c7f5d9;');

    expect(Blade::render('<x-ugly-card>Body</x-ugly-card>'))
        ->toContain('border-radius: 14px;');

    expect(Blade::render('<x-ugly-alert tone="error">Oops</x-ugly-alert>'))
        ->toContain('color: #8a1023;');
});

it('renders an input as a self-closing element', function (): void {
    $html = Blade::render('<x-ugly-input size="lg" name="email" />');

    expect($html)->toContain('<input')->toContain('name="email"');
});

it('renders a modal with a css-only toggle', function (): void {
    $html = Blade::render('<x-ugly-modal id="confirm" title="Delete?">Body</x-ugly-modal>');

    expect($html)
        ->toContain('id="confirm-toggle"')
        ->toContain('#confirm-toggle:checked ~ #confirm-overlay')
        ->toContain('Delete?');
});

it('registers a rendered component style in the shared registry', function (): void {
    $registry = $this->app->make(StyleRegistry::class);

    Blade::render('<x-ugly-button>Save</x-ugly-button>');

    expect($registry->count())->toBeGreaterThan(0);
});

it('honors the configured class prefix', function (): void {
    config()->set('uglyphp.class_prefix', 'brand-');
    $this->app->forgetInstance(ClassNameGenerator::class);
    $this->app->forgetInstance(StyleFactory::class);

    $component = new Button;
    $factory = $this->app->make(StyleFactory::class);

    expect($component->registerVariant($factory, ['tone' => 'primary', 'size' => 'md']))
        ->toStartWith('brand-');
});
