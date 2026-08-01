<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * An inline status pill.
 *
 * <x-ugly-badge tone="success">Active</x-ugly-badge>
 */
class Badge extends UglyComponent
{
    public function __construct(
        ?StyleFactory $factory = null,
        public ?string $tone = null,
    ) {
        parent::__construct($factory, array_filter([
            'tone' => $tone,
        ], fn (?string $value): bool => $value !== null));
    }

    protected function tag(): string
    {
        return 'span';
    }

    protected function base(Style $style): void
    {
        // A crisp, uppercase micro-label with a hairline ink border.
        $style
            ->display('inline-flex')
            ->alignItems('center')
            ->gap(6)
            ->paddingX(10)
            ->paddingY(3)
            ->rounded(6)
            ->fontSize(12)
            ->fontWeight(700)
            ->property('text-transform', 'uppercase')
            ->property('letter-spacing', '0.06em')
            ->border('1.5px solid #0b1220');
    }

    protected function variants(): array
    {
        return [
            'tone' => [
                'neutral' => fn (Style $s) => $s->background('#f1f0f4')->color('#0b1220'),
                'info' => fn (Style $s) => $s->background('#dbe4ff')->color('#1e3a8a')->border('1.5px solid #1e3a8a'),
                'success' => fn (Style $s) => $s->background('#c7f5d9')->color('#065f46')->border('1.5px solid #065f46'),
                'warning' => fn (Style $s) => $s->background('#ffe8b3')->color('#7c4a03')->border('1.5px solid #7c4a03'),
                'danger' => fn (Style $s) => $s->background('#ffd7de')->color('#9b1c2e')->border('1.5px solid #9b1c2e'),
            ],
        ];
    }

    protected function defaultVariants(): array
    {
        return ['tone' => 'neutral'];
    }
}
