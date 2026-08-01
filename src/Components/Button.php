<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * A button with tone and size variants.
 *
 * <x-ugly-button tone="danger" size="lg">Delete</x-ugly-button>
 */
class Button extends UglyComponent
{
    public function __construct(
        ?StyleFactory $factory = null,
        public ?string $tone = null,
        public ?string $size = null,
    ) {
        parent::__construct($factory, array_filter([
            'tone' => $tone,
            'size' => $size,
        ], fn (?string $value): bool => $value !== null));
    }

    protected function tag(): string
    {
        return 'button';
    }

    protected function base(Style $style): void
    {
        // Neo-brutalist: ink border + hard offset shadow that "presses" on click.
        $style
            ->display('inline-flex')
            ->alignItems('center')
            ->justifyContent('center')
            ->gap(8)
            ->rounded(10)
            ->border('2px solid #0b1220')
            ->cursor('pointer')
            ->fontWeight(700)
            ->property('letter-spacing', '-0.01em')
            ->property('box-shadow', '3px 3px 0 0 #0b1220')
            ->transition('transform 120ms cubic-bezier(.3,.7,.4,1), box-shadow 120ms cubic-bezier(.3,.7,.4,1), background 120ms ease')
            ->hover(fn (Style $h) => $h
                ->property('transform', 'translate(-1px, -1px)')
                ->property('box-shadow', '4px 4px 0 0 #0b1220'))
            ->active(fn (Style $a) => $a
                ->property('transform', 'translate(3px, 3px)')
                ->property('box-shadow', '0 0 0 0 #0b1220'))
            ->focusVisible(fn (Style $s) => $s->property('outline', '2px solid #6d4aff')->property('outline-offset', '2px'))
            ->disabled(fn (Style $s) => $s
                ->cursor('not-allowed')
                ->opacity(0.55)
                ->property('box-shadow', '3px 3px 0 0 #0b1220')
                ->property('transform', 'none'));
    }

    protected function variants(): array
    {
        return [
            'tone' => [
                'primary' => fn (Style $s) => $s
                    ->background('#6d4aff')->color('#ffffff')
                    ->hover(fn (Style $h) => $h->background('#5b3ef5')),
                'secondary' => fn (Style $s) => $s
                    ->background('#faf7ff')->color('#0b1220')
                    ->hover(fn (Style $h) => $h->background('#f0eaff')),
                'danger' => fn (Style $s) => $s
                    ->background('#ff5470')->color('#ffffff')
                    ->hover(fn (Style $h) => $h->background('#f43a5a')),
                'ghost' => fn (Style $s) => $s
                    ->background('#ffffff')->color('#6d4aff')
                    ->hover(fn (Style $h) => $h->background('#faf7ff')),
            ],
            'size' => [
                'sm' => fn (Style $s) => $s->paddingX(14)->paddingY(7)->fontSize(14),
                'md' => fn (Style $s) => $s->paddingX(18)->paddingY(11)->fontSize(16),
                'lg' => fn (Style $s) => $s->paddingX(24)->paddingY(14)->fontSize(18),
            ],
        ];
    }

    protected function defaultVariants(): array
    {
        return ['tone' => 'primary', 'size' => 'md'];
    }
}
