<?php

declare(strict_types=1);

namespace UglyPHP\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;

/**
 * Renders an element styled by a UglyPHP Style, self-contained with its scoped
 * CSS.
 *
 * Usage: <x-ugly-style :style="$style" as="button">Save</x-ugly-style>
 *
 * The style is registered in the request registry (so a global stylesheet can
 * collect it too), and the component also emits an inline <style> block so it
 * works even before an app-wide stylesheet is wired.
 */
final class StyleComponent extends Component
{
    public string $className;

    public string $css;

    public function __construct(
        Style $style,
        public string $as = 'div',
        StyleRegistry $registry = new StyleRegistry,
    ) {
        $this->className = $registry->register($style);
        $this->css = $style->compile();
    }

    public function render(): View
    {
        // Namespaced package view registered via loadViewsFrom('…', 'uglyphp').
        /** @phpstan-ignore argument.type */
        return view('uglyphp::components.style');
    }
}
