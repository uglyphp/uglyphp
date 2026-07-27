<?php

declare(strict_types=1);

use UglyPHP\Exceptions\UnknownToken;
use UglyPHP\Style;
use UglyPHP\Tokens\TokenSet;

it('resolves nested tokens by dotted key', function (): void {
    $tokens = TokenSet::make([
        'color' => ['primary' => '#6d4aff'],
        'radius' => ['md' => '8px'],
    ]);

    expect($tokens->resolve('color.primary'))->toBe('#6d4aff')
        ->and($tokens->resolve('radius.md'))->toBe('8px');
});

it('casts numeric token values to strings', function (): void {
    $tokens = TokenSet::make(['space' => ['4' => 16]]);

    expect($tokens->resolve('space.4'))->toBe('16');
});

it('reports presence only for leaf values', function (): void {
    $tokens = TokenSet::make(['color' => ['primary' => '#6d4aff']]);

    expect($tokens->has('color.primary'))->toBeTrue()
        ->and($tokens->has('color'))->toBeFalse()          // a group, not a leaf
        ->and($tokens->has('color.missing'))->toBeFalse();
});

it('throws on an unknown token', function (): void {
    TokenSet::make([])->resolve('color.primary');
})->throws(UnknownToken::class);

it('produces the same hash as the literal value', function (): void {
    $tokens = TokenSet::make(['color' => ['primary' => '#6d4aff']]);

    $viaToken = Style::make()->background($tokens->resolve('color.primary'));
    $viaLiteral = Style::make()->background('#6d4aff');

    expect($viaToken->hash())->toBe($viaLiteral->hash())
        ->and($viaToken->className())->toBe($viaLiteral->className());
});
