<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * Typographic text with semantic variants.
 *
 * <x-ugly-text variant="h1">Title</x-ugly-text>
 */
class Text extends UglyComponent
{
    /** @var array<string, string> */
    private const TAGS = [
        'h1' => 'h1',
        'h2' => 'h2',
        'h3' => 'h3',
        'body' => 'p',
        'caption' => 'span',
    ];

    public function __construct(
        ?StyleFactory $factory = null,
        public string $variant = 'body',
    ) {
        parent::__construct($factory, ['variant' => $variant]);
    }

    protected function tag(): string
    {
        return self::TAGS[$this->variant] ?? 'p';
    }

    protected function base(Style $style): void
    {
        $style->color('#0b1220')->margin(0);
    }

    protected function variants(): array
    {
        // Tight, confident display scale; captions read as uppercase eyebrows.
        return [
            'variant' => [
                'h1' => fn (Style $s) => $s->fontSize(44)->fontWeight(800)
                    ->property('letter-spacing', '-0.03em')->property('line-height', '1.05'),
                'h2' => fn (Style $s) => $s->fontSize(32)->fontWeight(800)
                    ->property('letter-spacing', '-0.02em')->property('line-height', '1.1'),
                'h3' => fn (Style $s) => $s->fontSize(23)->fontWeight(700)
                    ->property('letter-spacing', '-0.01em'),
                'body' => fn (Style $s) => $s->fontSize(16)->fontWeight(400)
                    ->property('line-height', '1.65')->color('#2b3440'),
                'caption' => fn (Style $s) => $s->fontSize(12)->fontWeight(700)->color('#6d4aff')
                    ->property('text-transform', 'uppercase')->property('letter-spacing', '0.08em'),
            ],
        ];
    }

    protected function defaultVariants(): array
    {
        return ['variant' => 'body'];
    }
}
