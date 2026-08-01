<?php

declare(strict_types=1);

use UglyPHP\Components\Button;
use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * A developer's customized button: inherits Button's design, overrides the radius
 * and the primary tone. This is the whole point of the kit — subclass, call
 * parent to inherit, then override what you want.
 */
final class BrandButton extends Button
{
    protected function base(Style $style): void
    {
        parent::base($style);          // inherit everything Button defines
        $style->rounded(999);          // override: fully pill-shaped
    }

    protected function variants(): array
    {
        $variants = parent::variants();
        $variants['tone']['primary'] = fn (Style $s) => $s->background('#111827')->color('#ffffff');

        return $variants;
    }
}

it('inherits the base design and applies the override', function (): void {
    $factory = $this->app->make(StyleFactory::class);

    $css = (new BrandButton)
        ->styleFor($factory, ['tone' => 'primary', 'size' => 'md'])
        ->compile();

    expect($css)
        ->toContain('border-radius: 999px;')   // overridden in base()
        ->toContain('background: #111827;')     // overridden primary tone
        ->toContain('display: inline-flex;')    // inherited from parent::base()
        ->toContain('font-weight: 700;');       // inherited from parent::base()
});

it('keeps sibling variants inherited from the parent', function (): void {
    $factory = $this->app->make(StyleFactory::class);

    // The danger tone was not overridden — it still comes from Button.
    $css = (new BrandButton)
        ->styleFor($factory, ['tone' => 'danger', 'size' => 'md'])
        ->compile();

    expect($css)->toContain('background: #ff5470;');
});

it('overrides a component tag through the config map', function (): void {
    // The documented primary override path: point the alias at your subclass.
    config()->set('uglyphp.components.button', BrandButton::class);

    expect(config('uglyphp.components.button'))->toBe(BrandButton::class);
});
