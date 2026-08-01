<?php

declare(strict_types=1);

namespace UglyPHP\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Recipes\Recipe;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * Base class for UglyPHP's predesigned components.
 *
 * A component declares its design by overriding a few small seams — base(),
 * variants(), defaultVariants(), tag() — which the base class turns into a Recipe,
 * resolves against the selected variants, registers, and renders as an element
 * carrying its own scoped CSS.
 *
 * Customization is ordinary class inheritance: subclass a component, call the
 * parent seam to inherit its design, then mutate the Style to override it.
 *
 *     final class BrandButton extends Button
 *     {
 *         protected function base(Style $style): void
 *         {
 *             parent::base($style);              // inherit
 *             $style->rounded(999)->background('#111827'); // override
 *         }
 *     }
 *
 * Rebind the tag to the subclass (in a service provider's boot(), or via the
 * `uglyphp.components` config map) and every <x-ugly-button> renders the new
 * design.
 */
abstract class UglyComponent extends Component
{
    /** @var array<string, string> */
    protected array $selection;

    public string $className;

    public string $css;

    public string $element;

    /**
     * @param  array<string, string>  $variants  group => option overrides from the tag
     */
    public function __construct(?StyleFactory $factory = null, array $variants = [])
    {
        $factory ??= new StyleFactory(new ClassNameGenerator, new StyleRegistry);

        $this->selection = $variants;
        $this->element = $this->tag();

        $style = $this->buildStyle($factory);

        $this->className = $style->register();
        $this->css = $style->compile();
    }

    /**
     * The always-applied styles. Override and call parent::base($style) to inherit.
     */
    protected function base(Style $style): void
    {
        // No base styles by default.
    }

    /**
     * Named variant groups: group => [option => Closure(Style)].
     *
     * @return array<string, array<string, Closure(Style): mixed>>
     */
    protected function variants(): array
    {
        return [];
    }

    /**
     * The option chosen for each group when the tag does not specify one.
     *
     * @return array<string, string>
     */
    protected function defaultVariants(): array
    {
        return [];
    }

    /**
     * The HTML element this component renders as.
     */
    protected function tag(): string
    {
        return 'div';
    }

    /**
     * The view this component renders. Structural components override this to a
     * dedicated template; the default emits <style> + a single element.
     */
    protected function viewName(): string
    {
        return 'uglyphp::components.element';
    }

    /**
     * Build the component's Style through the container factory, so its class name
     * honors the published class_prefix / hash_length.
     */
    protected function buildStyle(StyleFactory $factory): Style
    {
        $recipe = Recipe::make()
            ->base(fn (Style $style) => $this->base($style))
            ->defaults($this->defaultVariants());

        foreach ($this->variants() as $group => $options) {
            $recipe->variant($group, $options);
        }

        $definition = $recipe->resolve($this->selection)->definition();

        // Re-apply the resolved declarations onto a container-built Style so the
        // configured class-name generator (not the framework-free default) is used.
        $style = $factory->make();

        foreach ($definition->declarations as $property => $value) {
            $style->property($property, $value);
        }

        foreach ($definition->states as $selector => $declarations) {
            $style->state($selector, function (Style $nested) use ($declarations): void {
                foreach ($declarations as $property => $value) {
                    $nested->property($property, $value);
                }
            });
        }

        foreach ($definition->media as $query => $mediaDefinition) {
            $style->media($query, function (Style $nested) use ($mediaDefinition): void {
                foreach ($mediaDefinition['declarations'] as $property => $value) {
                    $nested->property($property, $value);
                }

                foreach ($mediaDefinition['states'] as $selector => $declarations) {
                    $nested->state($selector, function (Style $inner) use ($declarations): void {
                        foreach ($declarations as $property => $value) {
                            $inner->property($property, $value);
                        }
                    });
                }
            });
        }

        return $style;
    }

    public function render(): View
    {
        /** @phpstan-ignore argument.type */
        return view($this->viewName());
    }

    /**
     * Every variant group and its option names, for build-time enumeration.
     *
     * @return array<string, list<string>>
     */
    public function variantMatrix(): array
    {
        $matrix = [];

        foreach ($this->variants() as $group => $options) {
            $matrix[$group] = array_keys($options);
        }

        return $matrix;
    }

    /**
     * The resolved Style for a given variant selection, built through the
     * container factory. Useful for testing a component's design or feeding it to
     * the @ugly directive directly.
     *
     * @param  array<string, string>  $selection
     */
    public function styleFor(StyleFactory $factory, array $selection = []): Style
    {
        $this->selection = $selection;

        return $this->buildStyle($factory);
    }

    /**
     * Resolve and register one variant selection through the container factory,
     * so the build collects the component's CSS. Returns the scoped class name.
     *
     * @param  array<string, string>  $selection
     */
    public function registerVariant(StyleFactory $factory, array $selection): string
    {
        return $this->styleFor($factory, $selection)->register();
    }
}
