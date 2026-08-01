<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * A container surface with elevation variants.
 *
 * <x-ugly-card elevation="raised">…</x-ugly-card>
 */
class Card extends UglyComponent
{
    public function __construct(
        ?StyleFactory $factory = null,
        public ?string $elevation = null,
    ) {
        parent::__construct($factory, array_filter([
            'elevation' => $elevation,
        ], fn (?string $value): bool => $value !== null));
    }

    protected function base(Style $style): void
    {
        // Ink-bordered surface; elevation is expressed as a hard offset shadow.
        $style
            ->background('#ffffff')
            ->rounded(14)
            ->padding(24)
            ->color('#0b1220')
            ->border('2px solid #0b1220');
    }

    protected function variants(): array
    {
        return [
            'elevation' => [
                'flat' => fn (Style $s) => $s->property('box-shadow', 'none'),
                'raised' => fn (Style $s) => $s->property('box-shadow', '5px 5px 0 0 #0b1220'),
                'floating' => fn (Style $s) => $s->property('box-shadow', '9px 9px 0 0 #6d4aff'),
            ],
        ];
    }

    protected function defaultVariants(): array
    {
        return ['elevation' => 'raised'];
    }
}
