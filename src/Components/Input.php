<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * A text input (or textarea) with focus and invalid states.
 *
 * <x-ugly-input size="lg" />
 * <x-ugly-input as="textarea" />
 */
class Input extends UglyComponent
{
    public function __construct(
        ?StyleFactory $factory = null,
        public string $as = 'input',
        public ?string $size = null,
    ) {
        parent::__construct($factory, array_filter([
            'size' => $size,
        ], fn (?string $value): bool => $value !== null));
    }

    protected function tag(): string
    {
        return $this->as;
    }

    protected function viewName(): string
    {
        return 'uglyphp::components.input';
    }

    protected function base(Style $style): void
    {
        // Ink border with a violet focus ring; deliberate, chunky field.
        $style
            ->display('block')
            ->width('100%')
            ->rounded(10)
            ->border('2px solid #0b1220')
            ->color('#0b1220')
            ->background('#ffffff')
            ->fontWeight(500)
            ->transition('box-shadow 120ms ease, border-color 120ms ease')
            ->focus(fn (Style $s) => $s
                ->border('2px solid #6d4aff')
                ->property('outline', 'none')
                ->property('box-shadow', '0 0 0 4px rgba(109, 74, 255, 0.22)'))
            ->disabled(fn (Style $s) => $s->background('#f1f0f4')->cursor('not-allowed')->opacity(0.7))
            ->state(':invalid', fn (Style $s) => $s
                ->border('2px solid #ff5470')
                ->property('box-shadow', '0 0 0 4px rgba(255, 84, 112, 0.2)'));
    }

    protected function variants(): array
    {
        return [
            'size' => [
                'sm' => fn (Style $s) => $s->paddingX(10)->paddingY(6)->fontSize(14),
                'md' => fn (Style $s) => $s->paddingX(12)->paddingY(8)->fontSize(16),
                'lg' => fn (Style $s) => $s->paddingX(14)->paddingY(10)->fontSize(18),
            ],
        ];
    }

    protected function defaultVariants(): array
    {
        return ['size' => 'md'];
    }
}
