<?php

declare(strict_types=1);
use UglyPHP\Components\Alert;
use UglyPHP\Components\Badge;
use UglyPHP\Components\Button;
use UglyPHP\Components\Card;
use UglyPHP\Components\Input;
use UglyPHP\Components\Modal;
use UglyPHP\Components\Table;
use UglyPHP\Components\Text;

return [
    'class_prefix' => 'ugly-',
    'hash_length' => 12,

    /*
     * Design tokens — a nested map of literal CSS values, resolved by dotted key
     * (e.g. token('color.primary')). Values are baked into styles, so a token and
     * its literal value produce identical class names.
     */
    'tokens' => [
        // 'color' => ['primary' => '#6d4aff'],
        // 'radius' => ['md' => '8px'],
    ],

    /*
     * Themes — named token overrides for dark mode and RTL. Each theme may define
     * 'tokens' (its base set), and optional 'dark' / 'rtl' override sets.
     */
    'themes' => [
        // 'default' => [
        //     'tokens' => ['color' => ['bg' => '#ffffff']],
        //     'dark' => ['color' => ['bg' => '#0b1220']],
        //     'rtl' => [],
        // ],
    ],

    'default_theme' => 'default',

    /*
     * Style sources — the styles an application uses, declared so the build can
     * collect them without booting a request. Each entry is either a class-string
     * implementing UglyPHP\Contracts\StyleSource, or a callable that receives the
     * StyleFactory and registers styles on it. `ugly:build` runs every source and
     * compiles the deduplicated result to one file.
     */
    'sources' => [
        // App\Styles\ButtonStyles::class,
        // fn ($factory) => $factory->make()->color('#111827')->register(),
    ],

    /*
     * Build settings — where `ugly:build` writes the compiled stylesheet and which
     * paths `ugly:watch` fingerprints for changes. Paths are relative to the
     * application base path.
     */
    'build' => [
        'output' => 'resources/css/ugly.css',
        'watch' => ['app', 'resources'],
    ],

    /*
     * Predesigned components — the <x-ugly-*> Blade tags and the classes behind
     * them. Override a component's design by pointing its alias at your own
     * subclass (e.g. 'button' => App\View\Components\BrandButton::class); your
     * class inherits the shipped design and overrides what it needs.
     */
    'components' => [
        'button' => Button::class,
        'text' => Text::class,
        'modal' => Modal::class,
        'table' => Table::class,
        'input' => Input::class,
        'card' => Card::class,
        'badge' => Badge::class,
        'alert' => Alert::class,
    ],
];
