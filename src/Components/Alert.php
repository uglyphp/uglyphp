<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * A contextual banner.
 *
 * <x-ugly-alert tone="error">Something went wrong.</x-ugly-alert>
 */
class Alert extends UglyComponent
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
        return 'div';
    }

    protected function base(Style $style): void
    {
        // Ink outline with a bold left accent bar and a slight offset shadow.
        $style
            ->display('flex')
            ->gap(12)
            ->paddingX(16)
            ->paddingY(14)
            ->rounded(10)
            ->fontSize(14)
            ->fontWeight(500)
            ->border('2px solid #0b1220')
            ->property('border-left-width', '6px')
            ->property('box-shadow', '3px 3px 0 0 #0b1220');
    }

    protected function variants(): array
    {
        return [
            'tone' => [
                'info' => fn (Style $s) => $s->background('#e7edff')->color('#1b2a6b')->property('border-left-color', '#3b5bff'),
                'success' => fn (Style $s) => $s->background('#d6f7e4')->color('#0b5138')->property('border-left-color', '#12b76a'),
                'warning' => fn (Style $s) => $s->background('#fff0cc')->color('#6b3d02')->property('border-left-color', '#f59e0b'),
                'error' => fn (Style $s) => $s->background('#ffe1e6')->color('#8a1023')->property('border-left-color', '#ff5470'),
            ],
        ];
    }

    protected function defaultVariants(): array
    {
        return ['tone' => 'info'];
    }
}
