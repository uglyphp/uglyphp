<?php

declare(strict_types=1);

use UglyPHP\Contracts\TokenResolver;
use UglyPHP\Style;
use UglyPHP\Tokens\Theme;
use UglyPHP\Tokens\Themed;
use UglyPHP\Tokens\TokenSet;

function sampleTheme(): Theme
{
    return Theme::make(
        'default',
        TokenSet::make(['color' => ['bg' => '#ffffff', 'fg' => '#0b1220']]),
        dark: TokenSet::make(['color' => ['bg' => '#0b1220', 'fg' => '#e8eaf2']]),
        rtl: TokenSet::make(['space' => ['start' => '16px']]),
    );
}

it('resolves base, dark, and rtl token sets', function (): void {
    $theme = sampleTheme();

    expect($theme->resolve('color.bg'))->toBe('#ffffff')
        ->and($theme->dark()?->resolve('color.bg'))->toBe('#0b1220')
        ->and($theme->rtl()?->resolve('space.start'))->toBe('16px');
});

it('emits a dark block via a prefers-color-scheme media query', function (): void {
    $style = Style::make();

    Themed::for(sampleTheme())->apply(
        $style,
        base: fn (Style $s, TokenResolver $t) => $s->background($t->resolve('color.bg')),
        dark: fn (Style $s, TokenResolver $t) => $s->background($t->resolve('color.bg')),
    );

    expect($style->compile())
        ->toContain('@media (prefers-color-scheme: dark)')
        ->toContain('background: #0b1220;');
});

it('emits an rtl block via a [dir=rtl] selector', function (): void {
    $style = Style::make();

    Themed::for(sampleTheme())->apply(
        $style,
        base: fn (Style $s, TokenResolver $t) => $s->background($t->resolve('color.bg')),
        rtl: fn (Style $s, TokenResolver $t) => $s->paddingX($t->resolve('space.start')),
    );

    expect($style->compile())
        ->toContain('[dir=rtl]')
        ->toContain('padding-inline: 16px;');
});

it('skips dark/rtl blocks when the theme has no such tokens', function (): void {
    $lightOnly = Theme::make('light', TokenSet::make(['color' => ['bg' => '#fff']]));
    $style = Style::make();

    Themed::for($lightOnly)->apply(
        $style,
        base: fn (Style $s, TokenResolver $t) => $s->background($t->resolve('color.bg')),
        dark: fn (Style $s, TokenResolver $t) => $s->background('#000'),
    );

    expect($style->compile())
        ->toContain('background: #fff;')
        ->not->toContain('prefers-color-scheme');
});
