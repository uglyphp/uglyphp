<?php

declare(strict_types=1);

namespace UglyPHP;

final readonly class StyleDefinition
{
    /**
     * @param  array<string, string>  $declarations
     * @param  array<string, array<string, string>>  $states
     * @param  array<string, array{declarations: array<string, string>, states: array<string, array<string, string>>}>  $media
     */
    public function __construct(
        public array $declarations,
        public array $states = [],
        public array $media = [],
    ) {}

    /** @return array{declarations: array<string, string>, states: array<string, array<string, string>>, media: array<string, array{declarations: array<string, string>, states: array<string, array<string, string>>}>} */
    public function toArray(): array
    {
        return [
            'declarations' => $this->declarations,
            'states' => $this->states,
            'media' => $this->media,
        ];
    }

    public function isEmpty(): bool
    {
        return $this->declarations === [] && $this->states === [] && $this->media === [];
    }
}
