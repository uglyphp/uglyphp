<?php

declare(strict_types=1);

use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\StyleFactory;
use UglyPHP\Support\DesignSystem;
use UglyPHP\Tokens\TokenSet;

/** A concrete design system that exposes the protected primitives for testing. */
final class TestDesign extends DesignSystem
{
    public function containerStyle(): string
    {
        return $this->container()->compile();
    }

    public function gridStyle(): string
    {
        return $this->grid(300, 32)->compile();
    }

    public function stackStyle(): string
    {
        return $this->stack(20)->compile();
    }

    protected function maxWidth(): string
    {
        return '960px'; // override the default
    }
}

function makeDesign(?TokenSet $tokens = null): TestDesign
{
    $factory = new StyleFactory(new ClassNameGenerator, new StyleRegistry);

    return new TestDesign($factory, $tokens);
}

it('builds a container using the overridden max-width', function (): void {
    expect(makeDesign()->containerStyle())
        ->toContain('max-width: 960px;')   // override wins
        ->toContain('margin-inline: auto;')
        ->toContain('padding-inline: 24px;');
});

it('builds a responsive grid', function (): void {
    expect(makeDesign()->gridStyle())
        ->toContain('display: grid;')
        ->toContain('gap: 32px;')
        ->toContain('repeat(auto-fit, minmax(300px, 1fr))');
});

it('builds a vertical stack', function (): void {
    expect(makeDesign()->stackStyle())
        ->toContain('display: flex;')
        ->toContain('flex-direction: column;')
        ->toContain('gap: 20px;');
});

it('resolves tokens when a resolver is provided', function (): void {
    $tokens = TokenSet::make(['color' => ['primary' => '#6d4aff']]);

    expect(makeDesign($tokens)->token('color.primary'))->toBe('#6d4aff');
});

it('throws when resolving a token without a resolver', function (): void {
    expect(fn () => makeDesign()->token('color.primary'))
        ->toThrow(RuntimeException::class, 'No TokenResolver');
});
