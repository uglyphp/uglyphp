<?php

declare(strict_types=1);

use UglyPHP\Contracts\TokenResolver;

it('resolves tokens from published config', function (): void {
    config()->set('uglyphp.tokens', [
        'color' => ['primary' => '#6d4aff'],
    ]);
    $this->app->forgetInstance(TokenResolver::class);

    $tokens = $this->app->make(TokenResolver::class);

    expect($tokens->resolve('color.primary'))->toBe('#6d4aff');
});

it('binds an empty token set by default', function (): void {
    $tokens = $this->app->make(TokenResolver::class);

    expect($tokens->has('anything'))->toBeFalse();
});
