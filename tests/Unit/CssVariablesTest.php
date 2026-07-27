<?php

declare(strict_types=1);

use UglyPHP\Exceptions\InvalidCssValue;
use UglyPHP\Livewire\CssVariables;
use UglyPHP\Livewire\HasCssVariables;

it('renders a name/value map as an inline style string', function (): void {
    $style = CssVariables::make([
        'gap' => '8px',
        'tone' => '#6d4aff',
    ])->toStyleString();

    expect($style)->toBe('--gap: 8px; --tone: #6d4aff');
});

it('prefixes names with -- once, tolerating a leading --', function (): void {
    $style = CssVariables::make(['--gap' => '8px'])->toStyleString();

    expect($style)->toBe('--gap: 8px');
});

it('is stringable', function (): void {
    expect((string) CssVariables::make(['gap' => '8px']))->toBe('--gap: 8px');
});

it('validates values like Style does', function (): void {
    CssVariables::make(['gap' => 'red; color: blue']);
})->throws(InvalidCssValue::class);

it('exposes state through the trait', function (): void {
    $component = new class
    {
        use HasCssVariables;

        /** @return array<string, string> */
        protected function cssVariableState(): array
        {
            return ['gap' => '12px'];
        }
    };

    expect($component->cssVariables())->toBe('--gap: 12px');
});
