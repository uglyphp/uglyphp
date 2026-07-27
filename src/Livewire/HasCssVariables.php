<?php

declare(strict_types=1);

namespace UglyPHP\Livewire;

/**
 * Convenience trait for Livewire components that want to drive CSS custom
 * properties from their state.
 *
 * The component defines cssVariableState() returning a name/value map; the trait
 * turns it into an inline style string to bind on the root element:
 *
 *     <div style="{{ $this->cssVariables() }}">…</div>
 *
 * The trait itself has no hard dependency on Livewire — any class may use it —
 * so UglyPHP never requires Livewire to be installed.
 */
trait HasCssVariables
{
    /**
     * The custom properties to expose, keyed by (unprefixed) name.
     *
     * @return array<string, string|int|float|\Stringable>
     */
    protected function cssVariableState(): array
    {
        return [];
    }

    public function cssVariables(): string
    {
        return CssVariables::make($this->cssVariableState())->toStyleString();
    }
}
