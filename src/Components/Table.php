<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * A styled table. The slot receives the <thead>/<tbody> markup.
 *
 * <x-ugly-table density="striped"><tr>…</tr></x-ugly-table>
 */
class Table extends UglyComponent
{
    public function __construct(
        ?StyleFactory $factory = null,
        public ?string $density = null,
    ) {
        parent::__construct($factory, array_filter([
            'density' => $density,
        ], fn (?string $value): bool => $value !== null));
    }

    protected function tag(): string
    {
        return 'table';
    }

    protected function base(Style $style): void
    {
        // Ink-framed table with a violet header band.
        $style
            ->width('100%')
            ->property('border-collapse', 'separate')
            ->property('border-spacing', '0')
            ->color('#0b1220')
            ->fontSize(14)
            ->rounded(12)
            ->border('2px solid #0b1220')
            ->property('overflow', 'hidden')
            ->property('box-shadow', '4px 4px 0 0 #0b1220');
    }

    protected function variants(): array
    {
        return [
            'density' => [
                'default' => fn (Style $s) => $s->property('--ugly-cell-padding', '12px 16px'),
                'compact' => fn (Style $s) => $s->property('--ugly-cell-padding', '6px 10px'),
                'striped' => fn (Style $s) => $s->property('--ugly-cell-padding', '12px 16px'),
            ],
        ];
    }

    protected function defaultVariants(): array
    {
        return ['density' => 'default'];
    }
}
