<?php

declare(strict_types=1);

use UglyPHP\Support\CssSelectorValidator;

it('accepts pseudo-class and pseudo-element selectors', function (string $selector): void {
    expect((new CssSelectorValidator)->validate($selector))->toBe($selector);
})->with([':hover', ':focus-visible', '::before', ':nth-child(2n)']);

it('accepts the directional attribute selectors', function (string $selector): void {
    expect((new CssSelectorValidator)->validate($selector))->toBe($selector);
})->with(['[dir=rtl]', '[dir=ltr]']);

it('rejects arbitrary attribute and combinator selectors', function (string $selector): void {
    (new CssSelectorValidator)->validate($selector);
})->with(['[disabled]', '[dir=foo]', '.card', '> span', ':hover .icon'])
    ->throws(InvalidArgumentException::class);
