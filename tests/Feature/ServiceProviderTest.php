<?php

declare(strict_types=1);

it('loads the package configuration', function (): void {
    expect(config('uglyphp.class_prefix'))->toBe('ugly-')
        ->and(config('uglyphp.hash_length'))->toBe(12);
});
