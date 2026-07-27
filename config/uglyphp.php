<?php

declare(strict_types=1);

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
];
