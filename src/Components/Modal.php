<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * A CSS-only modal dialog. No JavaScript: a hidden checkbox drives visibility,
 * so it works anywhere with no front-end dependency.
 *
 * <x-ugly-modal id="confirm" title="Delete?">
 *     Are you sure?
 *     <x-slot:trigger>Open</x-slot:trigger>
 * </x-ugly-modal>
 *
 * The style built here is the modal panel; the overlay and toggle are structural
 * and live in the view.
 */
class Modal extends UglyComponent
{
    public function __construct(
        ?StyleFactory $factory = null,
        public string $id = 'ugly-modal',
        public ?string $title = null,
        public ?string $size = null,
    ) {
        parent::__construct($factory, array_filter([
            'size' => $size,
        ], fn (?string $value): bool => $value !== null));
    }

    protected function viewName(): string
    {
        return 'uglyphp::components.modal';
    }

    protected function base(Style $style): void
    {
        // Chiseled panel: ink border + hard offset shadow, matching the kit.
        $style
            ->background('#ffffff')
            ->color('#0b1220')
            ->rounded(16)
            ->padding(28)
            ->border('2px solid #0b1220')
            ->property('box-shadow', '10px 10px 0 0 #6d4aff')
            ->width('100%');
    }

    protected function variants(): array
    {
        return [
            'size' => [
                'sm' => fn (Style $s) => $s->property('max-width', '360px'),
                'md' => fn (Style $s) => $s->property('max-width', '520px'),
                'lg' => fn (Style $s) => $s->property('max-width', '760px'),
            ],
        ];
    }

    protected function defaultVariants(): array
    {
        return ['size' => 'md'];
    }
}
