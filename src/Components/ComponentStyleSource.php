<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use UglyPHP\Contracts\StyleSource;
use UglyPHP\StyleFactory;

/**
 * Registers the CSS for every predesigned component and every variant it offers,
 * so `ugly:build` emits the full kit's stylesheet offline.
 *
 * Request-time rendering registers only the components a page actually used; this
 * source instead enumerates each component's variant matrix (the cartesian
 * product of its groups) so a built stylesheet is complete regardless of which
 * pages were rendered. Deduplication is handled by the registry's content hash.
 */
final class ComponentStyleSource implements StyleSource
{
    /** @var list<class-string<UglyComponent>> */
    private array $components;

    /**
     * @param  list<class-string<UglyComponent>>  $components
     */
    public function __construct(array $components)
    {
        $this->components = $components;
    }

    /** @var int Combinations registered on the last collect(), for reporting. */
    public int $lastCount = 0;

    public function register(StyleFactory $factory): void
    {
        $this->lastCount = 0;

        foreach ($this->components as $componentClass) {
            $component = new $componentClass;

            foreach ($this->combinations($component->variantMatrix()) as $selection) {
                $component->registerVariant($factory, $selection);
                $this->lastCount++;
            }
        }
    }

    /**
     * The cartesian product of a variant matrix as a list of selections.
     *
     * @param  array<string, list<string>>  $matrix
     * @return list<array<string, string>>
     */
    private function combinations(array $matrix): array
    {
        $selections = [[]];

        foreach ($matrix as $group => $options) {
            $next = [];

            foreach ($selections as $selection) {
                foreach ($options as $option) {
                    $next[] = $selection + [$group => $option];
                }
            }

            $selections = $next;
        }

        return $selections;
    }
}
