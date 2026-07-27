<?php

declare(strict_types=1);

use UglyPHP\Recipes\Recipe;
use UglyPHP\Style;

function buttonRecipe(): Recipe
{
    return Recipe::make()
        ->base(fn (Style $s) => $s->display('inline-flex')->rounded(8))
        ->variant('tone', [
            'primary' => fn (Style $s) => $s->background('#6d4aff')->color('#fff'),
            'danger' => fn (Style $s) => $s->background('#dc2626')->color('#fff'),
        ])
        ->variant('size', [
            'sm' => fn (Style $s) => $s->fontSize(14),
            'lg' => fn (Style $s) => $s->fontSize(18),
        ])
        ->defaults(['tone' => 'primary', 'size' => 'sm']);
}

it('composes the base with the default variants', function (): void {
    $css = buttonRecipe()->resolve()->compile();

    expect($css)
        ->toContain('display: inline-flex;')
        ->toContain('background: #6d4aff;')  // default tone
        ->toContain('font-size: 14px;');     // default size
});

it('applies the selected variant options', function (): void {
    $css = buttonRecipe()->resolve(['tone' => 'danger', 'size' => 'lg'])->compile();

    expect($css)
        ->toContain('background: #dc2626;')
        ->toContain('font-size: 18px;')
        ->not->toContain('#6d4aff');
});

it('resolves to the same hash for the same selection', function (): void {
    $recipe = buttonRecipe();

    expect($recipe->resolve(['tone' => 'danger'])->hash())
        ->toBe($recipe->resolve(['tone' => 'danger'])->hash());
});

it('throws on an unknown variant group', function (): void {
    buttonRecipe()->resolve(['nope' => 'x']);
})->throws(InvalidArgumentException::class, 'Unknown recipe variant group [nope].');

it('throws on an unknown variant option', function (): void {
    buttonRecipe()->resolve(['tone' => 'ghost']);
})->throws(InvalidArgumentException::class, 'Unknown option [ghost] for recipe variant group [tone].');
